<?php

namespace Tests\Feature;

use App\Http\Middleware\UseLibraryMedia;
use App\Models\admin\Banner;
use App\Models\Media;
use App\Models\User;
use App\Services\MediaLibrary;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/** Admin → Media Library: all files in one place, used/unused, alt text, upload, pick on any upload field. */
class MediaLibraryTest extends TestCase
{
    use DatabaseTransactions;

    private array $cleanup = [];

    protected function tearDown(): void
    {
        foreach ($this->cleanup as $f) if (is_file($f)) @unlink($f);
        parent::tearDown();
    }

    private function admin(): User
    {
        return User::where('user_type', 'Admin')->first() ?? $this->markTestSkipped('No admin user in database.');
    }

    public function test_library_lists_all_upload_folders_with_usage()
    {
        $this->actingAs($this->admin())->get('/admin/media')->assertOk()->assertSee('Media Library')->assertSee('Unused');

        // every file still in the upload folders is listed (files moved to S3 are listed too, without a server copy)
        $listed = Media::pluck('path')->flip();
        foreach (['upload', 'uploads'] as $root) {
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(public_path($root), \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $f) {
                if (!$f->isFile() || !in_array(strtolower($f->getExtension()), MediaLibrary::EXTENSIONS, true) || $f->getFilename()[0] === '.') continue;
                $rel = str_replace('\\', '/', substr($f->getPathname(), strlen(public_path()) + 1));
                $this->assertTrue(isset($listed[$rel]), "$rel is listed");
            }
        }
        $this->assertGreaterThan(0, Media::count());

        // a published product's thumbnail and the live banner are "used"
        $thumb = \DB::table('products')->where('prod_status', 'Published')->value('product_thumbail');
        $this->assertTrue((bool) Media::whereRaw('LOWER(filename) = ?', [strtolower($thumb)])->value('used'));
        $banner = Banner::whereNull('deleted_at')->where('status', 'active')->value('banner_image');
        $this->assertTrue((bool) Media::where('filename', $banner)->value('used'));

        $this->actingAs($this->admin())->get('/admin/media?usage=unused')->assertOk()->assertDontSee('bg-label-success">Used');
    }

    public function test_picker_json_and_alt_text_reach_the_website()
    {
        $res = $this->actingAs($this->admin())->getJson('/admin/media/picker?type=image')->assertOk()->json();
        $this->assertNotEmpty($res['data']);
        $this->assertTrue(collect($res['data'])->every(fn ($m) => $m['is_image']));

        $media = Media::where('mime', 'like', 'image/%')->first();
        $this->actingAs($this->admin())->postJson("/admin/media/{$media->id}/alt", ['alt' => 'Red silk kurta set, front view'])->assertOk();
        $this->assertSame('Red silk kurta set, front view', $media->fresh()->alt);

        $alts = $this->getJson('/api/web/media-alts')->assertOk()->json('data');
        $this->assertSame('Red silk kurta set, front view', $alts[mb_strtolower($media->filename)] ?? null);
    }

    public function test_upload_into_the_library()
    {
        $file = UploadedFile::fake()->image('New Banner Shot.jpg', 400, 300);
        $res = $this->actingAs($this->admin())->postJson('/admin/media/upload', ['files' => [$file], 'alt' => 'Festive banner'])->assertOk()->json('data.0');
        $this->cleanup[] = public_path($res['path']);

        $this->assertStringStartsWith('upload/media/', $res['path']);
        $this->assertFileExists(public_path($res['path']));
        $m = Media::where('path', $res['path'])->first();
        $this->assertSame('Festive banner', $m->alt);
        $this->assertSame(400, (int) $m->width);

        $this->actingAs($this->admin())->postJson('/admin/media/upload', ['files' => [UploadedFile::fake()->create('evil.php', 1)]])->assertStatus(422);
    }

    public function test_banner_form_can_use_an_existing_library_image()
    {
        // a banner-sized image in the library (the real banners now live in S3, not on this disk)
        $fake = UploadedFile::fake()->image('library-banner.jpg', 1290, 600);
        $path = 'upload/banner/libtest-' . uniqid() . '.jpg';
        copy($fake->getRealPath(), public_path($path));
        $this->cleanup[] = public_path($path);
        app(MediaLibrary::class)->sync();
        $existing = (object) ['banner_image' => basename($path)];
        $before = md5_file(public_path($path));

        $this->actingAs($this->admin())->post('/admin/banner/add_banner', [
            'banner_id' => '', 'title' => 'From library', 'url' => '/', 'status' => 'inactive',
            'media_pick_field' => ['document'], 'media_pick_path' => [$path],
        ])->assertRedirect('admin/banner/list');

        $new = Banner::where('title', 'From library')->latest('id')->first();
        $this->assertNotNull($new, 'banner created from a library image (no upload)');
        $this->cleanup[] = public_path('upload/banner/' . $new->banner_image);
        $this->assertNotSame($existing->banner_image, $new->banner_image, 'saved as its own copy');
        $this->assertSame($before, md5_file(public_path('upload/banner/' . $new->banner_image)), 'same picture');
        $this->assertFileExists(public_path($path), 'original stays in the library');
    }

    public function test_picks_fill_single_multiple_and_indexed_fields_and_refuse_unsafe_paths()
    {
        $img = Media::where('mime', 'image/jpeg')->value('path');
        $request = Request::create('/admin/x', 'POST', [
            'media_pick_field' => ['cover', 'images[]', 'images[]', 'gallery[2]', 'document', 'document2'],
            'media_pick_path' => [$img, $img, $img, $img, '../.env', 'uploads/../../.env'],
        ]);
        $seen = null;
        (new UseLibraryMedia())->handle($request, function ($r) use (&$seen) { $seen = $r; return response('ok'); });

        $this->assertInstanceOf(UploadedFile::class, $seen->file('cover'));
        $this->assertCount(2, $seen->file('images'));
        $this->assertArrayHasKey(2, $seen->file('gallery'));
        $this->assertNull($seen->file('document'), '../.env refused');
        $this->assertNull($seen->file('document2'), 'path escaping the upload folder refused');
    }
}
