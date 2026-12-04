<?php

namespace App\Services\Social;

use App\MediaDownsizer\ImageDownsizeException;
use App\MediaDownsizer\ImageDownsizer;
use Illuminate\Http\UploadedFile;
use RuntimeException;

class MediaFiles
{
    public const MAX_IMAGES = 10;

    /** @return list<string> */
    public static function paths(?string $stored): array
    {
        if ($stored === null || $stored === '') {
            return [];
        }

        if (str_starts_with($stored, '[')) {
            $decoded = json_decode($stored, true);
            if (! is_array($decoded)) {
                return [];
            }

            return array_values(array_filter($decoded, fn ($path) => is_string($path) && $path !== ''));
        }

        return [$stored];
    }

    /** @param list<string> $paths */
    public static function encode(array $paths): ?string
    {
        $paths = array_values(array_filter($paths, fn ($path) => is_string($path) && $path !== ''));
        if ($paths === []) {
            return null;
        }

        return count($paths) === 1 ? $paths[0] : json_encode($paths, JSON_UNESCAPED_SLASHES);
    }

    public static function absolutePath(string $relative): string
    {
        return storage_path('app/public/social/'.$relative);
    }

    public static function publicUrl(string $relative): string
    {
        return asset('storage/social/'.$relative);
    }

    public static function directory(): string
    {
        $dir = storage_path('app/public/social');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        return $dir;
    }

    /**
     * @param list<UploadedFile> $files
     * @return array{path: ?string, type: ?string}
     */
    public static function storeUploads(array $files): array
    {
        $saved = [];
        $type = null;

        foreach ($files as $file) {
            if (! $file instanceof UploadedFile || ! $file->isValid()) {
                throw new RuntimeException('One of the uploads failed. Try again with smaller files.');
            }
            $mime = (string) $file->getMimeType();
            $kind = self::kindForMime($mime);
            if ($kind === null) {
                throw new RuntimeException("Unsupported file type ($mime). Use JPG, PNG, GIF, WebP, MP4 or MOV.");
            }
            if ($type !== null && $type !== $kind) {
                throw new RuntimeException('Mix of images and video is not supported. Attach images or one video.');
            }
            if ($kind === 'video' && $saved !== []) {
                throw new RuntimeException('Only one video can be attached per post.');
            }
            if ($kind === 'image' && count($saved) >= self::MAX_IMAGES) {
                throw new RuntimeException('You can attach up to '.self::MAX_IMAGES.' images.');
            }
            $type = $kind;
            $saved[] = $kind === 'image'
                ? self::writeJpeg($file->getRealPath())
                : self::copyFile($file->getRealPath(), $file->getClientOriginalExtension() ?: 'mp4');
        }

        return ['path' => self::encode($saved), 'type' => $type];
    }

    /**
     * Copy existing website files into the social folder. Images become JPEG.
     *
     * @param list<string> $absolutePaths
     * @return array{path: ?string, type: ?string}
     */
    public static function importLocal(array $absolutePaths): array
    {
        $saved = [];
        $type = null;

        foreach ($absolutePaths as $absolute) {
            if (! is_file($absolute)) {
                continue;
            }
            $mime = mime_content_type($absolute) ?: '';
            $kind = self::kindForMime($mime);
            if ($kind === null) {
                continue;
            }
            if ($type !== null && $type !== $kind) {
                throw new RuntimeException('This item mixes images and video. Post images or one video.');
            }
            if ($kind === 'video' && $saved !== []) {
                throw new RuntimeException('Only one video can be attached per post.');
            }
            if ($kind === 'image' && count($saved) >= self::MAX_IMAGES) {
                break;
            }
            $type = $kind;
            $saved[] = $kind === 'image'
                ? self::writeJpeg($absolute)
                : self::copyFile($absolute, pathinfo($absolute, PATHINFO_EXTENSION) ?: 'mp4');
        }

        if ($saved === []) {
            throw new RuntimeException('No usable image or video was found on that item.');
        }

        return ['path' => self::encode($saved), 'type' => $type];
    }

    private static function kindForMime(string $mime): ?string
    {
        return match ($mime) {
            'image/jpeg', 'image/png', 'image/gif', 'image/webp' => 'image',
            'video/mp4', 'video/quicktime' => 'video',
            default => null,
        };
    }

    private static function writeJpeg(string $source): string
    {
        self::directory();
        $mime = mime_content_type($source) ?: '';
        $extension = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            default => throw new RuntimeException('Could not read the image. Use a JPG, PNG, GIF, or WebP file.'),
        };

        try {
            $result = app(ImageDownsizer::class)->process(
                $source,
                'upload.'.$extension,
                self::directory(),
                [
                    'profile' => 'default',
                    'format' => 'jpg',
                    'quality' => 88,
                    'animated_gif' => 'flatten',
                    'filename' => date('Ymd-His').'-'.bin2hex(random_bytes(4)),
                ]
            );
        } catch (ImageDownsizeException $e) {
            throw new RuntimeException($e->getMessage(), 0, $e);
        }

        return $result->filename;
    }

    private static function copyFile(string $source, string $extension): string
    {
        self::directory();
        $extension = strtolower(preg_replace('/[^a-z0-9]/', '', $extension) ?: 'bin');
        $name = date('Ymd-His').'-'.bin2hex(random_bytes(4)).'.'.$extension;
        if (! copy($source, self::absolutePath($name))) {
            throw new RuntimeException('Could not copy the media file.');
        }

        return $name;
    }
}
