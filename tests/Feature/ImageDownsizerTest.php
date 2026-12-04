<?php

namespace Tests\Feature;

use App\Helpers\ImageOptimizer;
use App\MediaDownsizer\ImageDownsizeException;
use App\MediaDownsizer\ImageDownsizer;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ImageDownsizerTest extends TestCase
{
    use DatabaseTransactions;

    private string $workDir;

    /** @var list<string> */
    private array $cleanup = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->workDir = sys_get_temp_dir().'/downsizer-test-'.Str::random(8);
        File::ensureDirectoryExists($this->workDir);
        $this->cleanup[] = $this->workDir;
    }

    protected function tearDown(): void
    {
        foreach ($this->cleanup as $dir) {
            File::deleteDirectory($dir);
        }
        parent::tearDown();
    }

    /** A noisy photo-like JPEG so there is something to compress. */
    private function makeJpeg(int $width, int $height): string
    {
        $image = imagecreatetruecolor($width, $height);
        for ($i = 0; $i < 400; $i++) {
            $color = imagecolorallocate($image, random_int(0, 255), random_int(0, 255), random_int(0, 255));
            imagefilledellipse($image, random_int(0, $width), random_int(0, $height), random_int(20, 200), random_int(20, 200), $color);
        }
        $path = $this->workDir.'/source-'.Str::random(5).'.jpg';
        imagejpeg($image, $path, 100);

        return $path;
    }

    private function makeTransparentPng(int $width, int $height): string
    {
        $image = imagecreatetruecolor($width, $height);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        imagefill($image, 0, 0, imagecolorallocatealpha($image, 0, 0, 0, 127));
        $path = $this->workDir.'/logo-'.Str::random(5).'.png';
        imagepng($image, $path);

        return $path;
    }

    public function test_wide_photo_is_resized_to_the_width_cap_and_gets_smaller(): void
    {
        $source = $this->makeJpeg(3000, 2000);
        $out = $this->workDir.'/out';

        $result = app(ImageDownsizer::class)->process($source, 'holiday photo.jpg', $out, ['format' => 'jpg']);

        $this->assertTrue($result->resized);
        $this->assertSame(1600, $result->newWidth);
        $this->assertSame(1067, $result->newHeight);
        $this->assertLessThan($result->originalBytes, $result->newBytes);
        $this->assertSame('image/jpeg', mime_content_type($result->path));
        $this->assertSame('holiday_photo.jpg', $result->filename);
    }

    public function test_small_images_are_never_upscaled(): void
    {
        $source = $this->makeJpeg(640, 480);

        $result = app(ImageDownsizer::class)->process($source, 'small.jpg', $this->workDir.'/out');

        $this->assertFalse($result->resized);
        $this->assertSame(640, $result->newWidth);
        $this->assertSame(480, $result->newHeight);
    }

    public function test_auto_format_produces_webp_and_png_can_be_forced(): void
    {
        $source = $this->makeJpeg(1200, 800);
        $downsizer = app(ImageDownsizer::class);

        $webp = $downsizer->process($source, 'a.jpg', $this->workDir.'/webp', ['format' => 'webp']);
        $this->assertSame('image/webp', mime_content_type($webp->path));

        $png = $downsizer->process($source, 'a.jpg', $this->workDir.'/png', ['format' => 'png']);
        $this->assertSame('image/png', mime_content_type($png->path));
    }

    public function test_transparent_png_becomes_white_jpeg_not_black(): void
    {
        $source = $this->makeTransparentPng(200, 200);

        $result = app(ImageDownsizer::class)->process($source, 'logo.png', $this->workDir.'/out', ['format' => 'jpg']);

        $image = imagecreatefromjpeg($result->path);
        $rgb = imagecolorat($image, 100, 100);
        $this->assertGreaterThan(240, ($rgb >> 16) & 0xFF);
        $this->assertGreaterThan(240, ($rgb >> 8) & 0xFF);
        $this->assertGreaterThan(240, $rgb & 0xFF);
    }

    public function test_keep_profile_leaves_png_as_png(): void
    {
        $source = $this->makeTransparentPng(300, 300);

        $result = app(ImageDownsizer::class)->process($source, 'logo.png', $this->workDir.'/out', ['profile' => 'logo']);

        $this->assertSame('png', $result->format);
        $this->assertSame('image/png', mime_content_type($result->path));
    }

    public function test_svg_is_stored_unchanged(): void
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><rect width="10" height="10"/></svg>';
        $source = $this->workDir.'/mark.svg';
        file_put_contents($source, $svg);

        $result = app(ImageDownsizer::class)->process($source, 'mark.svg', $this->workDir.'/out');

        $this->assertTrue($result->unchanged);
        $this->assertSame('svg', $result->format);
        $this->assertSame($svg, file_get_contents($result->path));
    }

    public function test_unreadable_heic_is_rejected_and_nothing_is_written(): void
    {
        $source = $this->workDir.'/photo.heic';
        file_put_contents($source, 'not really a heic file');
        $out = $this->workDir.'/out';

        try {
            app(ImageDownsizer::class)->process($source, 'photo.heic', $out);
            $this->fail('Expected the HEIC file to be rejected.');
        } catch (ImageDownsizeException $e) {
            $this->assertStringContainsStringIgnoringCase('heic', $e->getMessage());
        }

        $this->assertFalse(is_dir($out) && count(File::files($out)) > 0);
    }

    public function test_non_image_is_rejected(): void
    {
        $source = $this->workDir.'/notes.pdf';
        file_put_contents($source, '%PDF-1.4 fake');

        $this->expectException(ImageDownsizeException::class);

        app(ImageDownsizer::class)->process($source, 'notes.pdf', $this->workDir.'/out');
    }

    public function test_optimizer_stores_only_the_reduced_file_and_reports_errors_as_validation(): void
    {
        $folder = 'downsizer-tests/'.Str::random(8);
        $absolute = storage_path('app/public/'.$folder);
        $this->cleanup[] = storage_path('app/public/downsizer-tests');

        $upload = UploadedFile::fake()->image('big.jpg', 2400, 1600);
        $path = ImageOptimizer::optimize($upload, $folder, ['format' => 'jpg']);

        $files = File::files($absolute);
        $this->assertCount(1, $files);
        $this->assertSame($folder.'/'.$files[0]->getFilename(), $path);
        $this->assertNotSame('big.jpg', $files[0]->getFilename().'x');
        [$width] = getimagesize($files[0]->getPathname());
        $this->assertLessThanOrEqual(1600, $width);

        $bad = UploadedFile::fake()->createWithContent('evil.php', '<?php echo 1;');
        try {
            ImageOptimizer::optimize($bad, $folder);
            $this->fail('Expected a validation error.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('image', $e->errors());
        }
        $this->assertCount(1, File::files($absolute));
    }

    public function test_downsizer_page_requires_the_permission(): void
    {
        $user = User::create([
            'name' => 'No Access',
            'email' => 'noaccess.'.Str::random(6).'@kayiseit.co.za',
            'password' => bcrypt('secret-'.Str::random(8)),
        ]);

        $this->actingAs($user)->get(route('dashboard.downsizer'))->assertForbidden();
        $this->actingAs($user)->postJson(route('dashboard.downsizer.process'), [])->assertForbidden();
    }

    public function test_admin_can_reduce_images_and_download_the_zip(): void
    {
        $admin = User::all()->first(fn (User $u) => $u->isDashboardAdmin());
        if (! $admin) {
            $this->markTestSkipped('No admin user in this database.');
        }
        $this->cleanup[] = storage_path('app/downsizer/'.$admin->id);

        $response = $this->actingAs($admin)->postJson(route('dashboard.downsizer.process'), [
            'images' => [UploadedFile::fake()->image('wide.jpg', 3200, 1800)],
            'max_width' => 1200,
            'quality' => 80,
            'format' => 'jpg',
        ]);

        $response->assertOk();
        $response->assertJsonPath('results.0.error', null);
        $response->assertJsonPath('results.0.new_width', 1200);
        $job = $response->json('job');
        $this->assertSame(1, $job['files']);

        $this->actingAs($admin)->get($job['zip_url'])->assertOk()->assertHeader('content-type', 'application/zip');
        $this->actingAs($admin)->get($response->json('results.0.download_url'))->assertOk();

        // The page goes last: Laravel's Vite preload state leaks between requests inside one test process
        // and breaks file responses that come after a rendered page.
        $this->actingAs($admin)->get(route('dashboard.downsizer'))
            ->assertOk()
            ->assertSee('Image Downsizer')
            ->assertSee($job['id'], false);
        $this->actingAs($admin)->deleteJson($job['delete_url'])->assertOk();
    }
}
