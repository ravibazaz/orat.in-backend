<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Services\MediaLibrary;
use App\Support\MediaUrl;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Media on S3 (MEDIA_DISK=s3), tested against a fake bucket – never the real one. */
class MediaS3Test extends TestCase
{
    use DatabaseTransactions;

    private const BUCKET_URL = 'https://s3.ap-south-1.amazonaws.com/test-bucket';
    private array $cleanup = [];

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('s3');
        config(['media.disk' => 's3', 'media.url' => self::BUCKET_URL]);
        MediaUrl::flush();
    }

    protected function tearDown(): void
    {
        foreach ($this->cleanup as $f) if (is_file($f)) @unlink($f);
        MediaUrl::flush();
        parent::tearDown();
    }

    /** A fresh photo on the server, as an admin form would save it. */
    private function serverPhoto(int $w = 1600, int $h = 2400): string
    {
        $file = UploadedFile::fake()->image('s3test-' . uniqid() . '.jpg', $w, $h);
        $rel = 'upload/media/' . $file->hashName();
        @mkdir(public_path('upload/media'), 0755, true);
        copy($file->getRealPath(), public_path($rel));
        $this->cleanup[] = public_path($rel);
        $this->cleanup[] = public_path('optimized/' . $rel . '.webp');
        $this->cleanup[] = public_path('optimized/' . $rel . '.none');
        return $rel;
    }

    public function test_urls_point_to_the_bucket_and_prefer_the_optimized_webp()
    {
        $this->assertSame(self::BUCKET_URL . '/uploads/a%20b.jpg', media_url('/public/uploads/a b.jpg'));
        $this->assertSame(self::BUCKET_URL . '/upload/banner/x.jpg', media_url('upload/banner/x.jpg'));

        Media::create(['path' => 'uploads/withwebp.jpg', 'storage' => 's3', 'webp' => true, 'folder' => 'uploads', 'filename' => 'withwebp.jpg']);
        MediaUrl::flush();
        $this->assertSame(self::BUCKET_URL . '/optimized/uploads/withwebp.jpg.webp', media_url('uploads/withwebp.jpg'));
        $this->assertSame(self::BUCKET_URL . '/uploads/withwebp.jpg', MediaUrl::original('uploads/withwebp.jpg'));

        // S3 is case-sensitive: the database says ".jpg", the file is ".JPG"
        Media::create(['path' => 'uploads/CASE1.JPG', 'storage' => 's3', 'webp' => false, 'folder' => 'uploads', 'filename' => 'CASE1.JPG']);
        MediaUrl::flush();
        $this->assertSame(self::BUCKET_URL . '/uploads/CASE1.JPG', media_url('uploads/case1.jpg'));

        // not moved yet (still on the server) → served from the server, so nothing breaks mid-move
        Media::create(['path' => 'uploads/notyet.jpg', 'storage' => 'local', 'webp' => false, 'folder' => 'uploads', 'filename' => 'notyet.jpg']);
        MediaUrl::flush();
        $this->assertSame(url('/public/uploads/notyet.jpg'), media_url('uploads/notyet.jpg'));

        config(['media.disk' => 'local']);
        $this->assertSame(url('/public/uploads/x.jpg'), media_url('uploads/x.jpg'), 'local mode unchanged');
    }

    public function test_offload_uploads_original_and_webp_checks_them_then_removes_server_copies()
    {
        $rel = $this->serverPhoto();
        $bytes = filesize(public_path($rel));

        $r = app(MediaLibrary::class)->offload(null, true, null, [$rel]);

        $this->assertSame(1, $r['moved']);
        $this->assertSame(0, $r['failed']);
        Storage::disk('s3')->assertExists($rel);
        $this->assertSame($bytes, Storage::disk('s3')->size($rel), 'original uploaded complete');
        Storage::disk('s3')->assertExists('optimized/' . $rel . '.webp');
        $this->assertFileDoesNotExist(public_path($rel), 'server copy removed');
        $this->assertFileDoesNotExist(public_path('optimized/' . $rel . '.webp'));

        $m = Media::where('path', $rel)->first();
        $this->assertSame('s3', $m->storage);
        $this->assertTrue((bool) $m->webp);
        MediaUrl::flush();
        $this->assertSame(self::BUCKET_URL . '/optimized/' . $rel . '.webp', media_url($rel));

        // the library keeps it although it's no longer on the server
        app(MediaLibrary::class)->sync();
        $this->assertNotNull(Media::where('path', $rel)->first());
    }

    public function test_keep_local_then_prune_only_after_s3_copy_is_confirmed()
    {
        $rel = $this->serverPhoto(300, 300);
        app(MediaLibrary::class)->offload(null, false, null, [$rel]);
        $this->assertFileExists(public_path($rel), '--keep-local keeps the server copy');

        $other = $this->serverPhoto(300, 300);
        app(MediaLibrary::class)->offload(null, false, null, [$other]);
        Storage::disk('s3')->put($other, 'broken'); // S3 copy differs → must not delete the server copy

        $r = app(MediaLibrary::class)->pruneLocalCopies(null, [$rel, $other]);
        $this->assertFileDoesNotExist(public_path($rel));
        $this->assertFileExists(public_path($other), 'kept: S3 copy not confirmed');
        $this->assertSame(1, $r['kept']);
    }

    public function test_old_server_links_redirect_to_the_bucket()
    {
        Media::create(['path' => 'uploads/moved-' . uniqid() . '.jpg', 'storage' => 's3', 'webp' => false, 'folder' => 'uploads', 'filename' => 'x.jpg']);
        $this->get('/public/uploads/gone-photo.jpg')->assertRedirect(self::BUCKET_URL . '/uploads/gone-photo.jpg');
        $this->get('/public/upload/pdf/1790000000invoice.pdf')->assertRedirect(self::BUCKET_URL . '/upload/pdf/1790000000invoice.pdf');
        $this->get('/public/uploads/..%2F..%2F.env.jpg')->assertNotFound();
    }

    public function test_pick_from_library_works_for_files_that_are_only_in_s3_and_delete_removes_them()
    {
        $rel = $this->serverPhoto(200, 200);
        app(MediaLibrary::class)->offload(null, true, null, [$rel]);
        $this->assertFileDoesNotExist(public_path($rel));

        $tmp = app(MediaLibrary::class)->copyToTemp($rel);
        $this->assertNotNull($tmp, 'downloaded from S3 for "Choose from library"');
        $this->assertSame(Storage::disk('s3')->size($rel), filesize($tmp));
        @unlink($tmp);
        $this->assertNull(app(MediaLibrary::class)->copyToTemp('../.env'));

        $m = Media::where('path', $rel)->first();
        $m->update(['used' => false]);
        $lib = \Mockery::mock(MediaLibrary::class, [public_path()])->makePartial();
        $lib->shouldReceive('scanUsage')->andReturn([0, 1]); // keep the test file "unused"
        $r = $lib->deleteUnused([$m->id]);
        $this->assertSame(1, $r['deleted']);
        Storage::disk('s3')->assertMissing($rel);
        Storage::disk('s3')->assertMissing('optimized/' . $rel . '.webp');
    }

    public function test_import_fills_the_media_list_from_the_bucket()
    {
        // a server whose upload folders are empty: the files only exist in the bucket
        $s3 = Storage::disk('s3');
        $s3->put('uploads/imp-' . ($a = uniqid()) . '.jpg', str_repeat('x', 120));
        $s3->put('optimized/uploads/imp-' . $a . '.jpg.webp', str_repeat('w', 40));
        $s3->put('upload/banner/imp-' . ($b = uniqid()) . '.png', str_repeat('y', 80));
        $s3->put('optimized/upload/banner/imp-' . $b . '.png.none', ''); // "WebP not smaller" marker: no copy
        $s3->put('notes/readme.txt', 'not media');

        $r = app(MediaLibrary::class)->importFromS3();

        $this->assertSame(2, $r['added'] + $r['updated']);
        $this->assertSame(1, $r['webp']);
        $jpg = Media::where('path', "uploads/imp-$a.jpg")->first();
        $this->assertSame(['s3', true, 120, 'uploads', 'image/jpeg'], [$jpg->storage, (bool) $jpg->webp, (int) $jpg->size, $jpg->folder, $jpg->mime]);
        $this->assertFalse((bool) Media::where('path', "upload/banner/imp-$b.png")->value('webp'));
        $this->assertSame(self::BUCKET_URL . "/optimized/uploads/imp-$a.jpg.webp", media_url("uploads/imp-$a.jpg"));

        // running it again changes nothing but keeps alt text
        $jpg->update(['alt' => 'Kept']);
        $again = app(MediaLibrary::class)->importFromS3();
        $this->assertSame([0, 2], [$again['added'], $again['updated']]);
        $this->assertSame('Kept', $jpg->fresh()->alt);
    }
}
