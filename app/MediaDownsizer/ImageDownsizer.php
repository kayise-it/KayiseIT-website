<?php

namespace App\MediaDownsizer;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use Intervention\Image\ImageManager;
use Symfony\Component\Process\Process;
use Throwable;

/**
 * Reduces any uploaded image to a web-safe file. Port of the rules in the
 * Python "imageReduceFileSize" tool: resize down to a max width (never
 * upscale), apply EXIF orientation, strip metadata, re-encode.
 *
 * Only the reduced file is written. If an image cannot be processed an
 * ImageDownsizeException is thrown and nothing is stored.
 */
class ImageDownsizer
{
    private const CONVERT_EXTENSIONS = [
        'heic', 'heif',
        'dng', 'cr2', 'cr3', 'nef', 'arw', 'raf', 'orf', 'rw2', 'pef', 'srw',
    ];

    private const MIME_BY_FORMAT = [
        'webp' => 'image/webp',
        'jpg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
    ];

    /** @var array<string, mixed> */
    private array $config;

    /** @param array<string, mixed>|null $config */
    public function __construct(?array $config = null)
    {
        $this->config = $config ?? (array) config('image_downsizer', []);
    }

    /**
     * Merge a profile and explicit options over the config defaults.
     *
     * @param array<string, mixed> $options
     * @return array<string, mixed>
     */
    public function resolveOptions(array $options = []): array
    {
        $profile = (string) ($options['profile'] ?? 'default');
        $profiles = (array) ($this->config['profiles'] ?? []);
        $fromProfile = (array) ($profiles[$profile] ?? []);

        $merged = array_merge(
            [
                'max_width' => $this->config['max_width'] ?? 1600,
                'max_height' => $this->config['max_height'] ?? null,
                'quality' => $this->config['quality'] ?? 82,
                'format' => $this->config['format'] ?? 'auto',
            ],
            $fromProfile,
            array_filter(
                $options,
                fn ($value, $key) => $key !== 'profile' && $value !== null,
                ARRAY_FILTER_USE_BOTH
            )
        );

        $merged['quality_explicit'] = array_key_exists('quality', $fromProfile)
            || (array_key_exists('quality', $options) && $options['quality'] !== null);
        $merged['max_width'] = $merged['max_width'] === null ? null : max(16, min((int) $merged['max_width'], 16384));
        $merged['max_height'] = $merged['max_height'] === null ? null : max(16, min((int) $merged['max_height'], 16384));
        $merged['quality'] = max(1, min((int) $merged['quality'], 100));
        $merged['format'] = $this->normaliseFormat((string) $merged['format']);
        $merged['overwrite'] = (bool) ($merged['overwrite'] ?? false);

        return $merged;
    }

    /**
     * Reduce an uploaded file and write the result into $destinationDir.
     *
     * @param array<string, mixed> $options
     */
    public function processUpload(UploadedFile $file, string $destinationDir, array $options = []): ImageDownsizeResult
    {
        if (! $file->isValid()) {
            throw new ImageDownsizeException('The image upload did not finish. Try again.');
        }

        $path = $file->getRealPath();
        if (! $path) {
            throw new ImageDownsizeException('The uploaded image could not be read.');
        }

        return $this->process($path, $file->getClientOriginalName(), $destinationDir, $options);
    }

    /**
     * @param array<string, mixed> $options profile, max_width, max_height, quality,
     *                                      format (auto|keep|webp|jpg|png), filename, overwrite,
     *                                      animated_gif (keep|flatten)
     */
    public function process(string $sourcePath, string $originalName, string $destinationDir, array $options = []): ImageDownsizeResult
    {
        $opts = $this->resolveOptions($options);

        if (! is_file($sourcePath) || ! is_readable($sourcePath)) {
            throw new ImageDownsizeException('The image file could not be read.');
        }

        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $originalBytes = (int) filesize($sourcePath);

        if ($extension === 'svg' || $this->looksLikeSvg($sourcePath, $extension)) {
            return $this->passthrough($sourcePath, $originalName, $destinationDir, 'svg', $originalBytes, $opts);
        }

        $allowed = (array) ($this->config['extensions'] ?? []);
        if (! in_array($extension, $allowed, true)) {
            throw new ImageDownsizeException('Unsupported image type'.($extension !== '' ? " (.$extension)" : '').'. Use JPG, PNG, WebP, GIF or HEIC.');
        }

        $needsConversion = in_array($extension, self::CONVERT_EXTENSIONS, true);
        if ($extension === 'gif' && ($opts['animated_gif'] ?? 'keep') !== 'flatten' && $this->isAnimatedGif($sourcePath)) {
            return $this->passthrough($sourcePath, $originalName, $destinationDir, 'gif', $originalBytes, $opts);
        }

        $temp = null;
        try {
            $readPath = $sourcePath;
            if ($needsConversion) {
                $temp = $this->convertWithImageMagick($sourcePath, $extension);
                $readPath = $temp;
            }

            $info = @getimagesize($readPath);
            if ($info === false) {
                throw new ImageDownsizeException('That file is not a valid image.');
            }

            [$width, $height] = $info;
            if ($width < 1 || $height < 1 || ($width * $height) > (int) ($this->config['max_pixels'] ?? 120_000_000)) {
                throw new ImageDownsizeException('That image is too large to process. Use a smaller one.');
            }

            $format = $this->resolveFormat($opts['format'], $extension);
            $quality = $opts['quality'];
            if ($needsConversion && ! $opts['quality_explicit']) {
                $quality = (int) ($this->config['heic_quality'] ?? 95);
            }

            try {
                $image = $this->manager()->read($readPath);

                $resized = false;
                $maxWidth = $opts['max_width'];
                $maxHeight = $opts['max_height'];
                if (($maxWidth !== null && $width > $maxWidth) || ($maxHeight !== null && $height > $maxHeight)) {
                    $image->scaleDown($maxWidth, $maxHeight);
                    $resized = true;
                }

                $encoded = match ($format) {
                    'webp' => $image->toWebp($quality),
                    'png' => $image->toPng(),
                    default => $image->toJpeg($quality, progressive: true),
                };
                $body = (string) $encoded;
                $newWidth = $image->width();
                $newHeight = $image->height();
            } catch (ImageDownsizeException $e) {
                throw $e;
            } catch (Throwable $e) {
                report($e);
                throw new ImageDownsizeException('The image could not be processed. Try a JPG, PNG or WebP file.', 0, $e);
            }

            if ($body === '') {
                throw new ImageDownsizeException('The image could not be processed.');
            }

            $target = $this->targetPath($destinationDir, $originalName, $format, $opts);
            $this->ensureDirectory(dirname($target));
            if (file_put_contents($target, $body, LOCK_EX) === false) {
                throw new ImageDownsizeException('The reduced image could not be saved.');
            }
            @chmod($target, 0644);

            return new ImageDownsizeResult(
                path: $target,
                filename: basename($target),
                format: $format,
                mime: self::MIME_BY_FORMAT[$format],
                originalBytes: $originalBytes,
                newBytes: strlen($body),
                originalWidth: $width,
                originalHeight: $height,
                newWidth: $newWidth,
                newHeight: $newHeight,
                resized: $resized,
            );
        } finally {
            if ($temp && is_file($temp)) {
                @unlink($temp);
            }
        }
    }

    public function supportsWebp(): bool
    {
        return function_exists('imagewebp') || extension_loaded('imagick');
    }

    private function manager(): ImageManager
    {
        $driver = extension_loaded('imagick') ? new ImagickDriver() : new GdDriver();

        return new ImageManager($driver, autoOrientation: true, strip: true);
    }

    private function normaliseFormat(string $format): string
    {
        return match (strtolower(trim($format))) {
            'webp' => 'webp',
            'jpg', 'jpeg' => 'jpg',
            'png' => 'png',
            'keep', 'original' => 'keep',
            default => 'auto',
        };
    }

    private function resolveFormat(string $requested, string $sourceExtension): string
    {
        if ($requested === 'auto') {
            return $this->supportsWebp() ? 'webp' : 'jpg';
        }

        if ($requested === 'keep') {
            return match ($sourceExtension) {
                'png' => 'png',
                'webp' => $this->supportsWebp() ? 'webp' : 'jpg',
                default => 'jpg',
            };
        }

        if ($requested === 'webp' && ! $this->supportsWebp()) {
            return 'jpg';
        }

        return $requested;
    }

    /** @param array<string, mixed> $opts */
    private function targetPath(string $directory, string $originalName, string $format, array $opts): string
    {
        $base = (string) ($opts['filename'] ?? pathinfo($originalName, PATHINFO_FILENAME));
        $base = $this->safeBaseName($base);
        $directory = rtrim($directory, '/\\');
        $path = $directory.'/'.$base.'.'.$format;

        if (! $opts['overwrite']) {
            while (file_exists($path)) {
                $path = $directory.'/'.$base.'-'.Str::lower(Str::random(5)).'.'.$format;
            }
        }

        return $path;
    }

    private function safeBaseName(string $name): string
    {
        $name = pathinfo(str_replace('\\', '/', $name), PATHINFO_FILENAME);
        $name = preg_replace('/[^A-Za-z0-9_-]+/', '_', $name) ?? '';
        $name = trim($name, '_-');

        return $name !== '' ? substr($name, 0, 120) : 'image';
    }

    /** @param array<string, mixed> $opts */
    private function passthrough(string $sourcePath, string $originalName, string $destinationDir, string $format, int $bytes, array $opts): ImageDownsizeResult
    {
        $target = $this->targetPath($destinationDir, $originalName, $format, $opts);
        $this->ensureDirectory(dirname($target));
        if (! copy($sourcePath, $target)) {
            throw new ImageDownsizeException('The image could not be saved.');
        }
        @chmod($target, 0644);

        $size = $format === 'svg' ? false : @getimagesize($target);

        return new ImageDownsizeResult(
            path: $target,
            filename: basename($target),
            format: $format,
            mime: self::MIME_BY_FORMAT[$format] ?? 'application/octet-stream',
            originalBytes: $bytes,
            newBytes: $bytes,
            originalWidth: $size[0] ?? null,
            originalHeight: $size[1] ?? null,
            newWidth: $size[0] ?? null,
            newHeight: $size[1] ?? null,
            resized: false,
            unchanged: true,
        );
    }

    private function ensureDirectory(string $directory): void
    {
        if (! is_dir($directory) && ! @mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new ImageDownsizeException('The upload folder could not be created.');
        }
    }

    private function looksLikeSvg(string $path, string $extension): bool
    {
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp', 'tif', 'tiff'], true)) {
            return false;
        }

        $head = (string) @file_get_contents($path, false, null, 0, 512);

        return stripos($head, '<svg') !== false;
    }

    private function isAnimatedGif(string $path): bool
    {
        $handle = @fopen($path, 'rb');
        if (! $handle) {
            return false;
        }

        $frames = 0;
        $chunk = '';
        while (! feof($handle) && $frames < 2) {
            $chunk = substr($chunk, -4).fread($handle, 102400);
            $frames += preg_match_all('#\x00\x21\xF9\x04.{4}\x00[\x2C\x21]#s', $chunk);
        }
        fclose($handle);

        return $frames > 1;
    }

    private function convertWithImageMagick(string $source, string $extension): string
    {
        $binary = $this->imageMagickBinary();
        if (! $binary) {
            throw new ImageDownsizeException(
                strtoupper($extension).' photos need ImageMagick on the server. Export the photo as JPG or PNG and upload that instead.'
            );
        }

        $temp = sys_get_temp_dir().'/'.uniqid('dsz_', true).'.jpg';
        $process = new Process([$binary, $source.'[0]', '-auto-orient', '-quality', '95', $temp]);
        $process->setTimeout(90);

        try {
            $process->run();
        } catch (Throwable $e) {
            report($e);
        }

        if (! $process->isSuccessful() || ! is_file($temp) || filesize($temp) < 1) {
            if (is_file($temp)) {
                @unlink($temp);
            }
            \Log::warning('Image conversion failed', ['ext' => $extension, 'error' => trim($process->getErrorOutput())]);

            throw new ImageDownsizeException(
                'That '.strtoupper($extension).' file could not be converted. Export it as JPG or PNG and try again.'
            );
        }

        return $temp;
    }

    private function imageMagickBinary(): ?string
    {
        $candidates = array_filter([
            $this->config['imagemagick_binary'] ?? null,
            '/opt/homebrew/bin/magick',
            '/usr/local/bin/magick',
            '/usr/bin/magick',
            '/usr/local/bin/convert',
            '/usr/bin/convert',
        ]);

        foreach ($candidates as $candidate) {
            if (is_string($candidate) && is_file($candidate) && is_executable($candidate)) {
                return $candidate;
            }
        }

        return null;
    }
}
