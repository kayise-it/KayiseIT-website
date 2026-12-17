<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

/**
 * @deprecated Use MediaLibrary. Kept as a thin CTA-scoped alias.
 */
class CtaMedia
{
    public const DIRECTORY = 'images/cta';

    /**
     * @return list<array{path: string, url: string, name: string, bytes: int, cutout: bool}>
     */
    public static function all(): array
    {
        return array_map(static function (array $item): array {
            return [
                'path' => $item['path'],
                'url' => $item['url'],
                'name' => $item['name'],
                'bytes' => $item['bytes'],
                'cutout' => $item['cutout'],
            ];
        }, MediaLibrary::all('cta'));
    }

    public static function store(UploadedFile $file): array
    {
        $item = MediaLibrary::store($file, 'cta');

        return [
            'path' => $item['path'],
            'url' => $item['url'],
            'name' => $item['name'],
            'bytes' => $item['bytes'],
            'cutout' => $item['cutout'],
        ];
    }

    public static function destroy(string $path): void
    {
        MediaLibrary::destroy($path);
    }
}
