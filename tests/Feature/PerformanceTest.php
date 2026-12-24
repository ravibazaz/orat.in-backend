<?php

namespace Tests\Feature;

use App\Support\ImageOptimizer;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Image optimizer, on-demand optimized images and the batch card-price endpoint. */
class PerformanceTest extends TestCase
{
    use DatabaseTransactions;

    private string $root;

    protected function setUp(): void
    {
        parent::setUp();
        $this->root = sys_get_temp_dir() . '/orat-img-test-' . uniqid();
        mkdir($this->root . '/public/uploads', 0777, true);
        mkdir($this->root . '/public/upload/banner', 0777, true);
    }

    protected function tearDown(): void
    {
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($this->root, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($it as $f) {
            $f->isDir() ? rmdir($f->getPathname()) : unlink($f->getPathname());
        }
        rmdir($this->root);
        parent::tearDown();
    }

    /** A noisy (hard to compress) image so WebP output is meaningfully smaller than the source. */
    private function makeImage(string $relative, int $w, int $h, string $type = 'jpg', bool $alpha = false): string
    {
        $img = imagecreatetruecolor($w, $h);
        if ($alpha) {
            imagealphablending($img, false);
            imagesavealpha($img, true);
            imagefill($img, 0, 0, imagecolorallocatealpha($img, 0, 0, 0, 127));
        }
        mt_srand(42);
        for ($i = 0; $i < 4000; $i++) {
            imagefilledellipse($img, mt_rand(0, $w), mt_rand(0, $h), mt_rand(5, 60), mt_rand(5, 60),
                $alpha ? imagecolorallocatealpha($img, mt_rand(0, 255), mt_rand(0, 255), mt_rand(0, 255), 40) : imagecolorallocate($img, mt_rand(0, 255), mt_rand(0, 255), mt_rand(0, 255)));
        }
        // a red bar at the top so orientation can be checked
        imagefilledrectangle($img, 0, 0, $w - 1, (int) ($h * 0.1), imagecolorallocate($img, 255, 0, 0));
        $path = $this->root . '/public/' . $relative;
        $type === 'png' ? imagepng($img, $path) : imagejpeg($img, $path, 95);
        imagedestroy($img);
        return $path;
    }

    public function test_large_product_photo_is_resized_to_webp()
    {
        $this->makeImage('uploads/big.jpg', 2400, 3600);
        $opt = new ImageOptimizer($this->root);

        $this->assertSame('webp', $opt->optimize('uploads/big.jpg'));
        [$w, $h, $type] = getimagesize($opt->webpPath('uploads/big.jpg'));
        $this->assertSame([1200, 1800, IMAGETYPE_WEBP], [$w, $h, $type]);
        $this->assertLessThan(filesize($opt->sourcePath('uploads/big.jpg')), filesize($opt->webpPath('uploads/big.jpg')));
        $this->assertTrue($opt->isDone('uploads/big.jpg'));
    }

    public function test_banners_keep_more_width()
    {
        $this->makeImage('upload/banner/wide.jpg', 3000, 1000);
        $opt = new ImageOptimizer($this->root);
        $opt->optimize('upload/banner/wide.jpg');
        $this->assertSame(2000, getimagesize($opt->webpPath('upload/banner/wide.jpg'))[0]);
    }

    public function test_png_transparency_is_kept()
    {
        $this->makeImage('uploads/logo.png', 800, 800, 'png', true);
        $opt = new ImageOptimizer($this->root);
        $this->assertSame('webp', $opt->optimize('uploads/logo.png'));
        $out = imagecreatefromwebp($opt->webpPath('uploads/logo.png'));
        $corner = imagecolorsforindex($out, imagecolorat($out, 799, 799));
        $this->assertGreaterThan(0, $corner['alpha'], 'transparent area stayed transparent');
    }

    public function test_image_keeps_original_when_webp_would_not_be_smaller()
    {
        // Small, already heavily compressed noise: a WebP at quality 80 comes out larger
        $img = imagecreatetruecolor(64, 64);
        for ($x = 0; $x < 64; $x++) {
            for ($y = 0; $y < 64; $y++) {
                imagesetpixel($img, $x, $y, imagecolorallocate($img, mt_rand(0, 255), mt_rand(0, 255), mt_rand(0, 255)));
            }
        }
        imagejpeg($img, $this->root . '/public/uploads/tiny.jpg', 5);
        $opt = new ImageOptimizer($this->root);
        $this->assertSame('original', $opt->optimize('uploads/tiny.jpg'));
        $this->assertFileExists($opt->skipMarkerPath('uploads/tiny.jpg'));
        $this->assertTrue($opt->isDone('uploads/tiny.jpg'));
    }

    public function test_exif_orientation_reader_without_ext_exif()
    {
        // Minimal JPEG with an EXIF APP1 segment: Orientation = 6 (rotate 90 deg clockwise)
        $tiff = "MM\x00\x2A\x00\x00\x00\x08" . "\x00\x01" . "\x01\x12\x00\x03\x00\x00\x00\x01\x00\x06\x00\x00" . "\x00\x00\x00\x00";
        $app1 = "Exif\x00\x00" . $tiff;
        $jpeg = "\xFF\xD8" . "\xFF\xE1" . pack('n', strlen($app1) + 2) . $app1 . "\xFF\xD9";
        file_put_contents($this->root . '/public/uploads/rot.jpg', $jpeg);

        $opt = new ImageOptimizer($this->root);
        $this->assertSame(6, $opt->readOrientationFromJpeg($this->root . '/public/uploads/rot.jpg'));
        $this->assertSame(1, $opt->readOrientationFromJpeg($this->makeImage('uploads/plain.jpg', 50, 50)));

        // The built-in reader agrees with ext/exif on real rotated photos (when there are any)
        if (function_exists('exif_read_data')) {
            $checked = 0;
            foreach (glob(public_path('uploads/*.{jpg,JPG,jpeg}'), GLOB_BRACE) as $photo) {
                $exif = (int) (@exif_read_data($photo)['Orientation'] ?? 1);
                if ($exif !== 1) {
                    $this->assertSame($exif, $opt->readOrientationFromJpeg($photo), basename($photo));
                    if (++$checked >= 5) {
                        break;
                    }
                }
            }
        }
    }

    public function test_only_upload_images_are_accepted()
    {
        $this->assertSame('uploads/a.jpg', ImageOptimizer::normalize('/public/uploads/a.jpg'));
        $this->assertSame('upload/banner/b c.PNG', ImageOptimizer::normalize('public/upload/banner/b%20c.PNG'));
        $this->assertSame('uploads/c.webp', ImageOptimizer::normalize('public/uploads/c.webp'));
        foreach (['public/uploads/../../.env', 'public/uploads/x.php', 'public/assets/a.jpg', 'storage/a.jpg', 'public/uploads/a.jpg.php'] as $bad) {
            $this->assertNull(ImageOptimizer::normalize($bad), $bad);
        }
    }

    public function test_route_creates_and_serves_webp_on_first_view()
    {
        $name = '__perf_test_' . uniqid() . '.jpg';
        $src = public_path('uploads/' . $name);
        $img = imagecreatetruecolor(1600, 2400);
        for ($i = 0; $i < 3000; $i++) {
            imagefilledellipse($img, mt_rand(0, 1600), mt_rand(0, 2400), 40, 40, imagecolorallocate($img, mt_rand(0, 255), mt_rand(0, 255), mt_rand(0, 255)));
        }
        imagejpeg($img, $src, 95);
        $opt = new ImageOptimizer(base_path());

        try {
            $webp = $this->get('/public/uploads/' . $name, ['Accept' => 'image/webp,*/*']);
            $webp->assertOk()->assertHeader('Content-Type', 'image/webp')->assertHeader('Vary', 'Accept');
            $this->assertStringContainsString('max-age=2592000', $webp->headers->get('Cache-Control'));
            $this->assertNull($webp->headers->get('Set-Cookie'), 'image responses must not set cookies');
            $this->assertFileExists($opt->webpPath('uploads/' . $name));

            $old = $this->get('/public/uploads/' . $name, ['Accept' => 'image/jpeg']);
            $old->assertOk()->assertHeader('Content-Type', 'image/jpeg');

            $this->get('/public/uploads/' . $name . '.php')->assertNotFound();
        } finally {
            @unlink($src);
            @unlink($opt->webpPath('uploads/' . $name));
            @unlink($opt->skipMarkerPath('uploads/' . $name));
        }
    }

    public function test_batch_card_prices_match_single_product()
    {
        $ids = DB::table('products')->join('product_variants', 'product_variants.product_id', '=', 'products.id')
            ->where('prod_status', 'Published')->distinct()->orderByDesc('products.id')->limit(8)->pluck('products.id')->all();
        if (count($ids) < 2) {
            $this->markTestSkipped('No published products with variants in the database.');
        }

        $batch = $this->postJson('/api/web/product_card_prices', ['ids' => array_merge($ids, [999999999])])->assertOk()->json('data');
        $this->assertArrayNotHasKey('999999999', $batch, 'unknown ids are omitted');

        $keep = fn ($vs) => array_map(fn ($v) => [$v['varid'], $v['size'], (string) $v['price'], (string) $v['saleprice'], (string) $v['discount_type'], (string) $v['discount_amount']], $vs ?? []);
        foreach ($ids as $id) {
            $single = $this->getJson("/api/web/single-product/$id")->assertOk()->json('productvariants');
            $this->assertSame($keep($single), $keep($batch[$id]['productvariants']), "product $id");
        }
    }

    public function test_batch_card_prices_limits_input()
    {
        $this->postJson('/api/web/product_card_prices', ['ids' => []])->assertOk()->assertJson(['success' => true]);
        $this->postJson('/api/web/product_card_prices', ['ids' => 'abc,../x'])->assertOk();
        $many = range(1, 500);
        $this->postJson('/api/web/product_card_prices', ['ids' => $many])->assertOk(); // capped at 100 internally
    }
}
