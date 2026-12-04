<?php

namespace App\Helpers;

use App\MediaDownsizer\ImageDownsizeException;
use App\MediaDownsizer\ImageDownsizeResult;
use App\MediaDownsizer\ImageDownsizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

/**
 * Thin wrapper kept for existing call sites. All work is done by
 * App\MediaDownsizer\ImageDownsizer, and only the reduced file is stored.
 */
class ImageOptimizer
{
    /**
     * Reduce an uploaded image and store the result.
     *
     * @param  UploadedFile  $image
     * @param  string  $storagePath  Folder relative to public/ (images/..., Staff/...) or storage/app/public
     * @param  array<string, mixed>  $options  profile, max_width, max_height, quality, format, filename, overwrite, error_field
     * @return string Path of the reduced image, relative to the same root as $storagePath
     *
     * @throws ValidationException When the image cannot be processed (nothing is stored)
     */
    public static function optimize($image, $storagePath, $options = [])
    {
        $storagePath = trim((string) $storagePath, '/');
        $options = (array) $options;

        $result = self::run($image, self::absoluteDirectory($storagePath), $options);

        return $storagePath.'/'.$result->filename;
    }

    /**
     * Reduce an upload into public/{folder} and return the full result
     * (filename, sizes, format, savings).
     *
     * @param  array<string, mixed>  $options  Same as optimize(); error_field names the form field for errors
     *
     * @throws ValidationException
     */
    public static function optimizeToPublic(UploadedFile $image, string $folder, array $options = []): ImageDownsizeResult
    {
        return self::run($image, public_path(trim($folder, '/')), $options);
    }

    /**
     * @param  array<string, mixed>  $options
     */
    private static function run(UploadedFile $image, string $directory, array $options): ImageDownsizeResult
    {
        $field = (string) ($options['error_field'] ?? 'image');
        unset($options['error_field']);

        try {
            return app(ImageDownsizer::class)->processUpload($image, $directory, $options);
        } catch (ImageDownsizeException $e) {
            throw ValidationException::withMessages([$field => $e->getMessage()]);
        }
    }

    protected static function absoluteDirectory(string $storagePath): string
    {
        if (self::isPublicWebPath($storagePath)) {
            return self::webRootPath($storagePath);
        }

        return storage_path('app/public/'.$storagePath);
    }

    protected static function isPublicWebPath(string $storagePath): bool
    {
        return str_starts_with($storagePath, 'images/')
            || str_starts_with($storagePath, 'Staff/');
    }

    protected static function webRootPath(string $storagePath): string
    {
        if (str_starts_with($storagePath, 'Staff/')) {
            return StaffFolderHelper::absolutePath($storagePath);
        }

        return public_path($storagePath);
    }

    /**
     * Get file size reduction info
     */
    public static function getSizeInfo($originalPath, $optimizedPath)
    {
        $originalFullPath = storage_path('app/public/'.$originalPath);
        $optimizedFullPath = storage_path('app/public/'.$optimizedPath);

        if (! file_exists($originalFullPath) || ! file_exists($optimizedFullPath)) {
            return null;
        }

        $originalSize = filesize($originalFullPath);
        $optimizedSize = filesize($optimizedFullPath);
        $reduction = round((1 - ($optimizedSize / $originalSize)) * 100, 2);

        return [
            'original_size' => $originalSize,
            'optimized_size' => $optimizedSize,
            'reduction_percent' => $reduction,
            'original_size_mb' => round($originalSize / 1024 / 1024, 2),
            'optimized_size_mb' => round($optimizedSize / 1024 / 1024, 2),
        ];
    }
}
