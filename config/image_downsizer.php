<?php

/*
|--------------------------------------------------------------------------
| Image downsizer
|--------------------------------------------------------------------------
|
| Shared settings for App\MediaDownsizer\ImageDownsizer. Every web image
| upload is reduced with these rules before it is stored. Pass a "profile"
| (or individual options) per call to override the defaults.
|
*/

return [
    // Longest allowed width in pixels. Smaller images are never upscaled.
    'max_width' => (int) env('IMAGE_DOWNSIZER_MAX_WIDTH', 1600),

    // Optional height cap. Null means the width alone decides.
    'max_height' => null,

    // JPEG / WebP quality (1-100). 82 keeps photos sharp at a much smaller size.
    'quality' => (int) env('IMAGE_DOWNSIZER_QUALITY', 82),

    // Quality used for HEIC and camera RAW when the caller did not pick one.
    'heic_quality' => 95,

    // auto = WebP when GD can encode it, otherwise JPEG.
    // keep = same family as the source (PNG stays PNG, HEIC/RAW become JPEG).
    // Or force one of: webp, jpg, png.
    'format' => 'auto',

    // Refuse images larger than this many pixels (memory guard).
    'max_pixels' => 120_000_000,

    // Raster types accepted by the engine. SVG is stored unchanged.
    'extensions' => [
        'jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp', 'tif', 'tiff',
        'heic', 'heif',
        'dng', 'cr2', 'cr3', 'nef', 'arw', 'raf', 'orf', 'rw2', 'pef', 'srw',
    ],

    // HEIC/HEIF and camera RAW are decoded through ImageMagick.
    'imagemagick_binary' => env('IMAGEMAGICK_BINARY'),

    'profiles' => [
        'default' => [],
        'avatar' => ['max_width' => 800],
        'hero' => ['max_width' => 1920],
        'logo' => ['max_width' => 800, 'format' => 'keep'],
        'posting' => ['max_width' => 1600, 'quality' => 95, 'format' => 'jpg'],
    ],

    // Standalone admin tool.
    'tool' => [
        'disk_path' => 'downsizer',
        'max_files' => 200,
        'batch_size' => 10,
        'max_file_kb' => 30720,
        'keep_days' => 7,
    ],
];
