<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use InvalidArgumentException;
use SplFileInfo;

/**
 * WordPress-style media library: upload once, reuse across the dashboard.
 *
 * Managed uploads live under images/media/. The CTA cutout folder remains
 * listed as a collection so existing creative assets stay selectable.
 */
class MediaLibrary
{
    public const DIRECTORY = 'images/media';

    /** @var array<string, string> collection key => public relative directory */
    public const COLLECTIONS = [
        'uploads' => self::DIRECTORY,
        'cta' => 'images/cta',
    ];

    /** @var array<string, string> */
    public const COLLECTION_LABELS = [
        'uploads' => 'Uploads',
        'cta' => 'CTA',
    ];

    /** @var list<string> */
    private const EXTENSIONS = ['png', 'webp', 'jpg', 'jpeg', 'gif'];

    /**
     * @return list<array{path: string, url: string, name: string, bytes: int, collection: string, collectionLabel: string, cutout: bool, mtime: int}>
     */
    public static function all(?string $collection = null, ?string $query = null): array
    {
        $collections = self::COLLECTIONS;
        if ($collection !== null && $collection !== '' && $collection !== 'all') {
            if (! isset($collections[$collection])) {
                return [];
            }
            $collections = [$collection => $collections[$collection]];
        }

        $items = collect();
        foreach ($collections as $key => $directory) {
            $items = $items->concat(self::scanDirectory($key, $directory));
        }

        $query = mb_strtolower(trim((string) $query));
        if ($query !== '') {
            $items = $items->filter(static function (array $item) use ($query) {
                return str_contains(mb_strtolower($item['name']), $query);
            });
        }

        return $items
            ->sortByDesc('mtime')
            ->values()
            ->map(static function (array $item) {
                return [
                    'path' => $item['path'],
                    'url' => asset($item['path']),
                    'name' => $item['name'],
                    'bytes' => $item['bytes'],
                    'collection' => $item['collection'],
                    'collectionLabel' => self::COLLECTION_LABELS[$item['collection']] ?? $item['collection'],
                    'cutout' => $item['cutout'],
                    'mtime' => $item['mtime'],
                ];
            })
            ->all();
    }

    /**
     * @return list<array{path: string, name: string, bytes: int, collection: string, cutout: bool, mtime: int}>
     */
    protected static function scanDirectory(string $collection, string $directory): array
    {
        $dir = public_path($directory);
        if (! File::isDirectory($dir)) {
            if ($collection === 'uploads') {
                File::makeDirectory($dir, 0755, true);
            }

            return [];
        }

        return collect(File::files($dir))
            ->filter(static function (SplFileInfo $file): bool {
                $ext = strtolower($file->getExtension());

                return in_array($ext, self::EXTENSIONS, true)
                    && ! str_starts_with($file->getFilename(), '.');
            })
            ->map(static function (SplFileInfo $file) use ($collection, $directory): array {
                $name = $file->getFilename();
                $path = $directory.'/'.$name;
                $isPng = strtolower($file->getExtension()) === 'png';

                return [
                    'path' => $path,
                    'name' => $name,
                    'bytes' => $file->getSize(),
                    'collection' => $collection,
                    'cutout' => $isPng && (
                        str_contains(strtolower($name), 'cutout')
                        || self::pngHasAlpha($file->getPathname())
                    ),
                    'mtime' => $file->getMTime() ?: 0,
                ];
            })
            ->values()
            ->all();
    }

    protected static function pngHasAlpha(string $absolutePath): bool
    {
        $data = @file_get_contents($absolutePath, false, null, 0, 26);
        if (! is_string($data) || strlen($data) < 26) {
            return false;
        }

        return in_array(ord($data[25]), [4, 6], true);
    }

    /**
     * @return array{path: string, url: string, name: string, bytes: int, collection: string, collectionLabel: string, cutout: bool, mtime: int}
     */
    public static function store(UploadedFile $file, string $collection = 'uploads'): array
    {
        if (! isset(self::COLLECTIONS[$collection])) {
            throw new InvalidArgumentException('Unknown media collection.');
        }

        $directory = self::COLLECTIONS[$collection];
        $dir = public_path($directory);
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: ($file->extension() ?: 'png'));
        if (! in_array($ext, self::EXTENSIONS, true)) {
            throw new InvalidArgumentException('Upload a PNG, WebP, JPG, or GIF image.');
        }

        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        if ($base === '') {
            $base = 'media';
        }
        $base = Str::limit($base, 60, '');
        $keepExt = in_array($ext, ['png', 'gif', 'webp'], true) ? $ext : 'jpg';
        $filename = $base.'-'.Str::lower(Str::random(6)).'.'.$keepExt;
        $absolute = $dir.'/'.$filename;

        if ($ext === $keepExt) {
            $file->move($dir, $filename);
        } else {
            $tmp = $file->getRealPath();
            $convert = is_executable('/usr/local/bin/convert') ? '/usr/local/bin/convert' : 'convert';
            $cmd = escapeshellcmd($convert).' '.escapeshellarg((string) $tmp).' -resize \'2400x2400>\' '.escapeshellarg($absolute);
            exec($cmd.' 2>&1', $out, $code);
            if ($code !== 0 || ! File::exists($absolute)) {
                $filename = $base.'-'.Str::lower(Str::random(6)).'.'.$ext;
                $file->move($dir, $filename);
            }
        }

        $path = $directory.'/'.$filename;
        $full = public_path($path);

        return [
            'path' => $path,
            'url' => asset($path),
            'name' => $filename,
            'bytes' => File::size($full),
            'collection' => $collection,
            'collectionLabel' => self::COLLECTION_LABELS[$collection] ?? $collection,
            'cutout' => strtolower(pathinfo($filename, PATHINFO_EXTENSION)) === 'png'
                && self::pngHasAlpha($full),
            'mtime' => filemtime($full) ?: time(),
        ];
    }

    public static function destroy(string $path): void
    {
        $path = ltrim(str_replace(['..', "\0"], '', $path), '/');
        $allowed = false;
        foreach (self::COLLECTIONS as $directory) {
            if (str_starts_with($path, $directory.'/')) {
                $allowed = true;
                break;
            }
        }
        if (! $allowed) {
            throw new InvalidArgumentException('Invalid media path.');
        }

        $absolute = public_path($path);
        if (File::exists($absolute) && File::isFile($absolute)) {
            File::delete($absolute);
        }
    }

    /**
     * @return list<array{key: string, label: string}>
     */
    public static function collectionOptions(): array
    {
        $options = [['key' => 'all', 'label' => 'All']];
        foreach (self::COLLECTION_LABELS as $key => $label) {
            $options[] = ['key' => $key, 'label' => $label];
        }

        return $options;
    }
}
