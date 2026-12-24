<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use App\Services\MediaLibrary;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Media Library → delete unused files (folder + database). Uses only files the test creates. */
class MediaDeleteTest extends TestCase
{
    use DatabaseTransactions;

    private array $cleanup = [];
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();
        $this->token = 'deltest' . bin2hex(random_bytes(4));
    }

    protected function tearDown(): void
    {
        foreach ($this->cleanup as $f) if (is_file($f)) @unlink($f);
        parent::tearDown();
    }

    private function admin(): User
    {
        return User::where('user_type', 'Admin')->first() ?? $this->markTestSkipped('No admin user in database.');
    }

    /** A new file in upload/media (through the library), registered as unused. */
    private function newFile(string $name): Media
    {
        $m = app(MediaLibrary::class)->store(UploadedFile::fake()->image("{$this->token}-{$name}.jpg", 50, 50));
        $this->cleanup[] = public_path($m->path);
        $optimized = public_path('optimized/' . $m->path . '.webp');
        @mkdir(dirname($optimized), 0755, true);
        file_put_contents($optimized, 'x');
        $this->cleanup[] = $optimized;
        return $m;
    }

    public function test_deletes_an_unused_file_from_folder_and_database()
    {
        $m = $this->newFile('one');
        $this->assertFileExists(public_path($m->path));

        $this->actingAs($this->admin())->post('/admin/media/delete', ['ids' => [$m->id]])
            ->assertRedirect()->assertSessionHas('success', fn ($msg) => str_contains($msg, 'Deleted 1 unused'));

        $this->assertFileDoesNotExist(public_path($m->path), 'file removed from the folder');
        $this->assertFileDoesNotExist(public_path('optimized/' . $m->path . '.webp'), 'optimized copy removed');
        $this->assertNull(Media::find($m->id), 'row removed from the database');
    }

    public function test_a_used_file_is_never_deleted_even_if_marked_unused_earlier()
    {
        $m = $this->newFile('used');
        DB::table('cms_settings')->insert(['name' => 'Banner ' . $m->filename, 'status' => 'test', 'created_at' => now()]);
        $m->update(['used' => false]); // stale "unused" from an older check

        $this->actingAs($this->admin())->post('/admin/media/delete', ['ids' => [$m->id]])
            ->assertSessionHas('success', fn ($msg) => str_contains($msg, 'Deleted 0') && str_contains($msg, '1 skipped'));

        $this->assertFileExists(public_path($m->path));
        $this->assertTrue((bool) $m->fresh()->used);
    }

    public function test_delete_all_unused_only_touches_the_filtered_files()
    {
        $a = $this->newFile('a');
        $b = $this->newFile('b');
        $total = Media::count();

        $this->actingAs($this->admin())->post('/admin/media/delete', ['all_unused' => 1, 'q' => $this->token])
            ->assertSessionHas('success', fn ($msg) => str_contains($msg, 'Deleted 2 unused'));

        $this->assertFileDoesNotExist(public_path($a->path));
        $this->assertFileDoesNotExist(public_path($b->path));
        $this->assertSame($total - 2, Media::count(), 'nothing else deleted');
    }

    public function test_nothing_selected_is_refused()
    {
        $this->actingAs($this->admin())->post('/admin/media/delete', [])->assertSessionHasErrors('ids');
    }
}
