<?php
// app/Helpers/UploadHelper.php

namespace App\Helpers;

use App\MediaDownsizer\ImageDownsizeException;
use App\MediaDownsizer\ImageDownsizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class UploadHelper
{
    /**
     * Reduce an uploaded picture and save it under public/{$path}.
     * Only the reduced file is stored. Returns "{$path}{filename}".
     *
     * @throws \Exception When the image is not valid or cannot be processed
     */
    public static function uploadProfilePicture(UploadedFile $file, $path, $name)
    {
        if (!$file->isValid()) {
            throw new \Exception('The profile picture is not valid.');
        }

        $path = rtrim((string) $path, '/') . '/';

        try {
            $result = app(ImageDownsizer::class)->processUpload($file, public_path($path), [
                'profile' => 'default',
                'filename' => Str::slug((string) $name) ?: 'image',
            ]);
        } catch (ImageDownsizeException $e) {
            throw new \Exception($e->getMessage(), 0, $e);
        }

        return $path . $result->filename;
    }
}
