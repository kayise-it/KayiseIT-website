<?php

namespace App\Support;

use App\Models\Blog;
use App\Models\Carousel;
use App\Models\CaseStudy;
use App\Models\CaseStudyImage;
use App\Models\Photos;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

/**
 * Images already stored on the public site, for reuse (gallery, slides, blogs, case studies).
 */
class SiteMediaLibrary
{
    public const ALLOWED_PREFIXES = [
        'images/gallery/',
        'images/carousel/',
        'images/blogs/',
        'images/case-studies/',
    ];

    /** @var list<string> */
    private const EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    /** @var array<string, string> */
    public const SOURCE_LABELS = [
        'gallery' => 'Gallery',
        'carousel' => 'Slides',
        'blogs' => 'Blogs',
        'case-studies' => 'Case studies',
    ];

    /**
     * @return list<array{path: string, url: string, name: string, album: string, source: string, sourceLabel: string}>
     */
    public function list(?string $query = null, ?string $source = null, int $limit = 180): array
    {
        $items = collect()
            ->concat($this->galleryItems())
            ->concat($this->carouselItems())
            ->concat($this->blogItems())
            ->concat($this->caseStudyItems())
            ->unique('path')
            ->values();

        if (in_array($source, array_keys(self::SOURCE_LABELS), true)) {
            $items = $items->where('source', $source)->values();
        }

        $query = mb_strtolower(trim((string) $query));
        if ($query !== '') {
            $items = $items->filter(function (array $item) use ($query) {
                return str_contains(mb_strtolower($item['name'].' '.$item['album']), $query);
            })->values();
        }

        return $items
            ->sortByDesc('mtime')
            ->take($limit)
            ->map(function (array $item) {
                return [
                    'path' => $item['path'],
                    'url' => asset($item['path']),
                    'name' => $item['name'],
                    'album' => $item['album'],
                    'source' => $item['source'],
                    'sourceLabel' => self::SOURCE_LABELS[$item['source']] ?? $item['source'],
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Turn a chosen library path into the public path stored on a slide.
     * Blank input means "no change". Anything else must be a real image under public/images.
     */
    public function accept(?string $input): ?string
    {
        $raw = trim((string) $input);
        if ($raw === '') {
            return null;
        }

        $entry = $this->entry($raw, 'gallery', '');
        if ($entry === null) {
            throw ValidationException::withMessages([
                'existing_image' => 'Choose an image that is already on the site.',
            ]);
        }

        return '/'.$entry['path'];
    }

    /**
     * @return list<array{path: string, name: string, album: string, source: string, mtime: int}>
     */
    private function galleryItems(): array
    {
        if (! Schema::hasTable('photos')) {
            return [];
        }

        $albums = [];
        if (Schema::hasTable('group_photo') && Schema::hasTable('gallery_groups')) {
            $albums = DB::table('group_photo')
                ->join('gallery_groups', 'gallery_groups.id', '=', 'group_photo.group_id')
                ->pluck('gallery_groups.name', 'group_photo.photo_id')
                ->all();
        }

        $items = [];
        foreach (Photos::query()->orderByDesc('id')->get(['id', 'path']) as $photo) {
            $album = $albums[$photo->id] ?? $albums[(string) $photo->id] ?? 'Gallery';
            $entry = $this->entry($photo->path, 'gallery', (string) $album);
            if ($entry !== null) {
                $items[] = $entry;
            }
        }

        return $items;
    }

    /**
     * @return list<array{path: string, name: string, album: string, source: string, mtime: int}>
     */
    private function carouselItems(): array
    {
        if (! Schema::hasTable('carousels')) {
            return [];
        }

        $items = [];
        foreach (Carousel::query()->whereNotNull('image')->orderByDesc('id')->get(['title', 'image']) as $slide) {
            $entry = $this->entry($slide->image, 'carousel', (string) ($slide->title ?: 'Slide'));
            if ($entry !== null) {
                $items[] = $entry;
            }
        }

        return $items;
    }

    /**
     * @return list<array{path: string, name: string, album: string, source: string, mtime: int}>
     */
    private function blogItems(): array
    {
        if (! Schema::hasTable('blogs') || ! Schema::hasColumn('blogs', 'icon')) {
            return [];
        }

        $items = [];
        foreach (Blog::query()->whereNotNull('icon')->orderByDesc('id')->get(['title', 'icon']) as $blog) {
            $entry = $this->entry($blog->icon, 'blogs', (string) ($blog->title ?: 'Blog'));
            if ($entry !== null) {
                $items[] = $entry;
            }
        }

        return $items;
    }

    /**
     * @return list<array{path: string, name: string, album: string, source: string, mtime: int}>
     */
    private function caseStudyItems(): array
    {
        $items = [];

        if (Schema::hasTable('case_studies')) {
            foreach (CaseStudy::query()->whereNotNull('image')->get(['title', 'image']) as $study) {
                $entry = $this->entry($study->image, 'case-studies', (string) ($study->title ?: 'Case study'));
                if ($entry !== null) {
                    $items[] = $entry;
                }
            }
        }

        if (Schema::hasTable('case_study_images')) {
            foreach (CaseStudyImage::query()->with('caseStudy:id,title')->get(['image_path', 'case_study_id']) as $image) {
                $entry = $this->entry(
                    $image->image_path,
                    'case-studies',
                    (string) ($image->caseStudy->title ?? 'Case study')
                );
                if ($entry !== null) {
                    $items[] = $entry;
                }
            }
        }

        return $items;
    }

    /**
     * @return array{path: string, name: string, album: string, source: string, mtime: int}|null
     */
    private function entry(?string $raw, string $source, string $album): ?array
    {
        $path = str_replace('\\', '/', trim((string) $raw));
        $path = ltrim($path, '/');

        if ($path === '' || str_contains($path, '..') || str_contains($path, "\0")) {
            return null;
        }

        $allowed = false;
        foreach (self::ALLOWED_PREFIXES as $prefix) {
            if (str_starts_with($path, $prefix)) {
                $allowed = true;
                break;
            }
        }
        if (! $allowed) {
            return null;
        }

        $extension = strtolower((string) pathinfo($path, PATHINFO_EXTENSION));
        if (! in_array($extension, self::EXTENSIONS, true)) {
            return null;
        }

        $root = realpath(public_path('images'));
        $full = realpath(public_path($path));
        if ($root === false || $full === false || ! is_file($full) || ! str_starts_with($full, $root.DIRECTORY_SEPARATOR)) {
            return null;
        }

        return [
            'path' => $path,
            'name' => basename($path),
            'album' => $album !== '' ? $album : 'Untitled',
            'source' => $source,
            'mtime' => filemtime($full) ?: 0,
        ];
    }
}
