<?php

namespace App\Services\Social;

use RuntimeException;

class FeedImage
{
    /**
     * Return a social-folder filename whose JPEG sits inside the ratio window.
     * Photos outside that window are padded, not cropped, so the whole picture still posts.
     */
    public static function fit(string $absolute, float $minRatio, float $maxRatio, int $maxEdge = 1920): string
    {
        if (! is_file($absolute)) {
            throw new RuntimeException('The image file is missing.');
        }
        if (! function_exists('imagecreatetruecolor')) {
            throw new RuntimeException('PHP GD is required to prepare images for Instagram and LinkedIn.');
        }

        $info = getimagesize($absolute);
        if ($info === false) {
            throw new RuntimeException('Could not read an image attached to this post.');
        }
        [$width, $height] = $info;
        if ($width < 1 || $height < 1) {
            throw new RuntimeException('An attached image has no size.');
        }

        $ratio = $width / $height;
        $inRange = $ratio >= $minRatio - 0.005 && $ratio <= $maxRatio + 0.005;
        $mime = $info['mime'] ?? '';
        if ($inRange && $mime === 'image/jpeg' && max($width, $height) <= $maxEdge && filesize($absolute) <= 8_000_000) {
            return basename($absolute);
        }

        $canvasW = $width;
        $canvasH = $height;
        if ($ratio < $minRatio) {
            $canvasW = (int) ceil($height * $minRatio);
        } elseif ($ratio > $maxRatio) {
            $canvasH = (int) ceil($width / $maxRatio);
        }

        $scale = min(1, $maxEdge / max($canvasW, $canvasH));
        $canvasW = max(1, (int) round($canvasW * $scale));
        $canvasH = max(1, (int) round($canvasH * $scale));
        $drawW = max(1, (int) round($width * $scale));
        $drawH = max(1, (int) round($height * $scale));

        $source = self::load($absolute, $mime);
        $canvas = imagecreatetruecolor($canvasW, $canvasH);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);
        imagecopyresampled(
            $canvas,
            $source,
            (int) (($canvasW - $drawW) / 2),
            (int) (($canvasH - $drawH) / 2),
            0,
            0,
            $drawW,
            $drawH,
            $width,
            $height
        );
        imagedestroy($source);

        $name = 'fit-'.substr(sha1($minRatio.'|'.$maxRatio.'|'.$maxEdge.'|'.filemtime($absolute).'|'.filesize($absolute)), 0, 12).'-'.pathinfo($absolute, PATHINFO_FILENAME).'.jpg';
        $target = MediaFiles::absolutePath($name);
        MediaFiles::directory();
        if (! imagejpeg($canvas, $target, 88)) {
            imagedestroy($canvas);
            throw new RuntimeException('Could not prepare an image for posting.');
        }
        imagedestroy($canvas);

        return $name;
    }

    private static function load(string $absolute, string $mime): \GdImage
    {
        $image = match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($absolute),
            'image/png' => imagecreatefrompng($absolute),
            'image/gif' => imagecreatefromgif($absolute),
            'image/webp' => function_exists('imagecreatefromwebp') ? imagecreatefromwebp($absolute) : false,
            default => false,
        };
        if ($image === false) {
            throw new RuntimeException('Could not read an image attached to this post.');
        }
        if (! imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        return $image;
    }
}
