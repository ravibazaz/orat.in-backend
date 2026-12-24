<?php

namespace Tests\Feature\Security;

use App\Http\Middleware\ValidateUploadedFiles;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/** Security fix #2: only images, PDF and CSV can be uploaded; scripts are rejected. */
class UploadValidationTest extends TestCase
{
    protected function passes(UploadedFile $file): bool
    {
        $request = Request::create('/upload', 'POST', [], [], ['file' => $file]);
        return (new ValidateUploadedFiles)->handle($request, fn () => response('passed'))->getContent() === 'passed';
    }

    /** A real temp file, so the MIME type is detected from its contents (as in production). */
    protected function realFile(string $name, string $contents): UploadedFile
    {
        $tmp = tempnam(sys_get_temp_dir(), 'upl');
        file_put_contents($tmp, $contents);
        return new UploadedFile($tmp, $name, null, null, true);
    }

    public function test_scripts_and_dangerous_names_are_rejected()
    {
        foreach (['shell.php', 'shell.phtml', 'shell.php5', 'shell.phar', 'shell.php.jpg', '.htaccess', 'x.svg', 'x.html', 'x.js'] as $name) {
            $this->assertFalse($this->passes($this->realFile($name, '<?php echo 1;')), "accepted $name");
        }
    }

    public function test_php_code_disguised_as_image_is_rejected()
    {
        $this->assertFalse($this->passes($this->realFile('photo.jpg', '<?php system($_GET["c"]);')));
    }

    public function test_real_images_pdf_and_csv_are_accepted()
    {
        $this->assertTrue($this->passes(UploadedFile::fake()->image('a.jpg')));
        $this->assertTrue($this->passes(UploadedFile::fake()->image('b.png')));
        $this->assertTrue($this->passes(UploadedFile::fake()->image('c.webp')));
        $this->assertTrue($this->passes(UploadedFile::fake()->image('d.gif')));
        $this->assertTrue($this->passes($this->realFile('e.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF")));
        $this->assertTrue($this->passes($this->realFile('f.csv', "sku,qty\nA1,2\n")));
    }

    public function test_upload_folders_block_script_execution()
    {
        foreach (['public/upload/.htaccess', 'public/uploads/.htaccess'] as $file) {
            $this->assertFileExists(base_path($file));
            $this->assertStringContainsString('RemoveHandler .php', file_get_contents(base_path($file)));
        }
    }
}
