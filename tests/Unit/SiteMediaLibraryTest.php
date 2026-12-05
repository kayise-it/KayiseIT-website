<?php

namespace Tests\Unit;

use App\Support\SiteMediaLibrary;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SiteMediaLibraryTest extends TestCase
{
    public function test_accepts_an_image_that_already_exists_on_the_site(): void
    {
        $relative = 'images/carousel/_media-library-test.gif';
        $full = public_path($relative);
        $directory = dirname($full);
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        file_put_contents($full, base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'));

        try {
            $this->assertSame('/'.$relative, app(SiteMediaLibrary::class)->accept($relative));
            $this->assertSame('/'.$relative, app(SiteMediaLibrary::class)->accept('/'.$relative));
            $this->assertNull(app(SiteMediaLibrary::class)->accept(''));
        } finally {
            @unlink($full);
        }
    }

    public function test_rejects_a_path_outside_site_images(): void
    {
        $this->expectException(ValidationException::class);

        app(SiteMediaLibrary::class)->accept('../.env');
    }

    public function test_rejects_a_missing_image(): void
    {
        $this->expectException(ValidationException::class);

        app(SiteMediaLibrary::class)->accept('images/gallery/does-not-exist.jpg');
    }
}
