<?php

namespace App\Services\Social;

use App\Models\Announcement;
use App\Models\Blog;
use App\Models\Carousel;
use App\Models\CaseStudy;
use App\Models\CaseStudyImage;
use App\Models\Gallery;
use App\Models\GroupPhotos;
use App\Models\Photos;
use App\Models\SocialPost;
use Illuminate\Support\Facades\File;
use RuntimeException;

class ContentSource
{
    public const LABELS = [
        'photo' => 'Gallery photo',
        'gallery' => 'Gallery',
        'carousel' => 'Carousel',
        'blog' => 'Blog',
        'case_study' => 'Case study',
        'case_study_image' => 'Case study photo',
        'announcement' => 'Announcement',
    ];

    /**
     * @return array{type: string, id: int, label: string, admin_url: string, caption: string, files: list<string>}
     */
    public static function resolve(string $type, int $id): array
    {
        if (! isset(self::LABELS[$type])) {
            throw new RuntimeException('That content type cannot be posted.');
        }

        $resolved = match ($type) {
            'photo' => self::photo($id),
            'gallery' => self::gallery($id),
            'carousel' => self::carousel($id),
            'blog' => self::blog($id),
            'case_study' => self::caseStudy($id),
            'case_study_image' => self::caseStudyImage($id),
            'announcement' => self::announcement($id),
        };

        $resolved['type'] = $type;
        $resolved['id'] = $id;
        $resolved['label'] = self::LABELS[$type];
        if (! isset($resolved['images'])) {
            $resolved['images'] = [];
            $only = count($resolved['files']) === 1;
            foreach ($resolved['files'] as $file) {
                $resolved['images'][] = [
                    'key' => $only ? $type.':'.$id : null,
                    'url' => self::publicUrlForAbsolute($file),
                ];
            }
        }

        return $resolved;
    }

    /**
     * @return array{label: string, admin_url: ?string}|null
     */
    public static function link(?string $type, ?int $id): ?array
    {
        if ($type === null || $id === null || ! isset(self::LABELS[$type])) {
            return null;
        }

        try {
            $resolved = self::resolve($type, $id);
        } catch (RuntimeException) {
            return ['label' => self::LABELS[$type], 'admin_url' => null];
        }

        return ['label' => $resolved['label'].': '.$resolved['caption'], 'admin_url' => $resolved['admin_url']];
    }

    /** @return array{admin_url: string, caption: string, files: list<string>} */
    private static function photo(int $id): array
    {
        $photo = Photos::query()->find($id);
        if (! $photo) {
            throw new RuntimeException('Gallery photo not found.');
        }
        $file = self::locate($photo->path);
        if ($file === null) {
            throw new RuntimeException('The gallery photo file is missing.');
        }

        return [
            'admin_url' => route('dashboard.gallery'),
            'caption' => trim((string) $photo->description),
            'files' => [$file],
        ];
    }

    /** @return array{admin_url: string, caption: string, files: list<string>, images: list<array{key: string, url: ?string}>} */
    private static function gallery(int $id): array
    {
        $gallery = Gallery::query()->with('photos')->find($id);
        if (! $gallery) {
            throw new RuntimeException('Gallery not found.');
        }
        $files = [];
        $images = [];
        foreach ($gallery->photos as $photo) {
            $file = self::locate($photo->path);
            if ($file === null) {
                continue;
            }
            $files[] = $file;
            $images[] = [
                'key' => 'photo:'.(int) $photo->id,
                'url' => self::publicUrlForAbsolute($file),
            ];
        }
        if ($images === []) {
            throw new RuntimeException('This gallery has no image files to post.');
        }

        $name = trim((string) $gallery->name);
        $description = trim((string) $gallery->description);
        $caption = $description === '' || strcasecmp($description, $name) === 0
            ? $name
            : $name."\n".$description;

        return [
            'admin_url' => route('dashboard.gallery'),
            'caption' => $caption,
            'files' => $files,
            'images' => $images,
        ];
    }

    /**
     * Keep only image keys that belong to this gallery.
     *
     * @param list<string> $keys
     * @return list<string>
     */
    public static function filterGalleryKeys(int $id, array $keys): array
    {
        $gallery = Gallery::query()->with('photos')->find($id);
        if (! $gallery) {
            return [];
        }
        $allowed = [];
        foreach ($gallery->photos as $photo) {
            $allowed[] = 'photo:'.(int) $photo->id;
        }

        return array_values(array_intersect($keys, $allowed));
    }

    /** @return array{admin_url: string, caption: string, files: list<string>} */
    private static function carousel(int $id): array
    {
        $carousel = Carousel::query()->find($id);
        if (! $carousel) {
            throw new RuntimeException('Carousel slide not found.');
        }
        $file = self::locate($carousel->image);
        if ($file === null) {
            throw new RuntimeException('This slide has no image file.');
        }

        return [
            'admin_url' => route('admin.dashboard.carousel.edit', $carousel->id),
            'caption' => trim((string) ($carousel->middletxt ?: $carousel->title)),
            'files' => [$file],
        ];
    }

    /** @return array{admin_url: string, caption: string, files: list<string>} */
    private static function blog(int $id): array
    {
        $blog = Blog::query()->find($id);
        if (! $blog) {
            throw new RuntimeException('Blog not found.');
        }
        $file = self::locate($blog->icon);
        if ($file === null) {
            throw new RuntimeException('This blog has no cover image.');
        }

        return [
            'admin_url' => route('dashboard.blogs.viewblog_edit', $blog->id),
            'caption' => trim((string) $blog->title),
            'files' => [$file],
        ];
    }

    /** @return array{admin_url: string, caption: string, files: list<string>} */
    private static function caseStudy(int $id): array
    {
        $study = CaseStudy::query()->with('galleryImages')->find($id);
        if (! $study) {
            throw new RuntimeException('Case study not found.');
        }
        $files = [];
        $cover = self::locate($study->image);
        if ($cover !== null) {
            $files[] = $cover;
        }
        foreach ($study->galleryImages as $image) {
            $file = self::locate($image->image_path);
            if ($file !== null) {
                $files[] = $file;
            }
            if (count($files) >= MediaFiles::MAX_IMAGES) {
                break;
            }
        }
        if ($files === []) {
            throw new RuntimeException('This case study has no photos to post.');
        }

        return [
            'admin_url' => route('dashboard.case-studies.show', $study->id),
            'caption' => trim($study->publicHeadline()),
            'files' => array_slice($files, 0, MediaFiles::MAX_IMAGES),
        ];
    }

    /** @return array{admin_url: string, caption: string, files: list<string>} */
    private static function caseStudyImage(int $id): array
    {
        $image = CaseStudyImage::query()->find($id);
        if (! $image) {
            throw new RuntimeException('Case study photo not found.');
        }
        $file = self::locate($image->image_path);
        if ($file === null) {
            throw new RuntimeException('The case study photo file is missing.');
        }
        $study = $image->caseStudy;

        return [
            'admin_url' => $study ? route('dashboard.case-studies.show', $study->id) : route('dashboard.case-studies.index'),
            'caption' => trim((string) ($study->title ?? '')),
            'files' => [$file],
        ];
    }

    /** @return array{admin_url: string, caption: string, files: list<string>} */
    private static function announcement(int $id): array
    {
        $announcement = Announcement::query()->find($id);
        if (! $announcement) {
            throw new RuntimeException('Announcement not found.');
        }
        $file = self::locate($announcement->image);
        if ($file === null) {
            throw new RuntimeException('This announcement has no image.');
        }

        return [
            'admin_url' => route('admin.dashboard.announcements.show', $announcement->id),
            'caption' => trim($announcement->title."\n".$announcement->message),
            'files' => [$file],
        ];
    }

    /**
     * Website media grouped for the Social screen.
     *
     * @return list<array{title: string, groups: list<array{title: string, cards: list<array{key: string, type: string, id: int, title: string, image: ?string, edit_url: ?string}>}>}>
     */
    public static function catalog(): array
    {
        $galleries = [];
        foreach (Gallery::query()->with('photos')->orderBy('name')->get() as $gallery) {
            $cards = [];
            foreach ($gallery->photos as $photo) {
                $cards[] = self::card('photo', (int) $photo->id, $photo->description ?: $gallery->name, self::previewUrl($photo->path), route('dashboard.gallery'));
            }
            if ($cards !== []) {
                $galleries[] = ['title' => $gallery->name, 'cards' => $cards];
            }
        }

        $studies = [];
        foreach (CaseStudy::query()->with('galleryImages')->latest('id')->limit(30)->get() as $study) {
            $cards = [];
            if ($study->image) {
                $cards[] = self::card('case_study', (int) $study->id, $study->publicHeadline(), $study->imageUrl(), route('dashboard.case-studies.edit', $study->id));
            }
            foreach ($study->galleryImages as $image) {
                $cards[] = self::card('case_study_image', (int) $image->id, $study->publicHeadline(), $image->url(), route('dashboard.case-studies.edit', $study->id));
            }
            if ($cards !== []) {
                $studies[] = ['title' => $study->publicHeadline(), 'cards' => $cards];
            }
        }

        return [
            [
                'title' => 'Galleries',
                'groups' => $galleries,
            ],
            [
                'title' => 'Case studies',
                'groups' => $studies,
            ],
            [
                'title' => 'Blogs',
                'groups' => [[
                    'title' => 'Posts',
                    'cards' => Blog::query()->latest('id')->limit(40)->get()->map(function (Blog $blog) {
                        return self::card('blog', (int) $blog->id, (string) $blog->title, self::previewUrl($blog->icon), route('dashboard.blogs.viewblog_edit', $blog->id));
                    })->filter(fn (array $card) => $card['image'])->values()->all(),
                ]],
            ],
            [
                'title' => 'Carousel',
                'groups' => [[
                    'title' => 'Slides',
                    'cards' => Carousel::query()->latest('id')->limit(40)->get()->map(function (Carousel $slide) {
                        return self::card('carousel', (int) $slide->id, (string) ($slide->middletxt ?: $slide->title), self::previewUrl($slide->image), route('admin.dashboard.carousel.edit', $slide->id));
                    })->filter(fn (array $card) => $card['image'])->values()->all(),
                ]],
            ],
            [
                'title' => 'Announcements',
                'groups' => [[
                    'title' => 'Announcements',
                    'cards' => Announcement::query()->latest('id')->limit(40)->get()->map(function (Announcement $item) {
                        return self::card('announcement', (int) $item->id, (string) $item->title, self::previewUrl($item->image), route('admin.dashboard.announcements.edit', $item->id));
                    })->filter(fn (array $card) => $card['image'])->values()->all(),
                ]],
            ],
        ];
    }

    /**
     * @param list<string> $keys type:id
     */
    public static function filesForKeys(array $keys): array
    {
        $files = [];
        $caption = '';
        $type = null;
        $id = null;
        foreach ($keys as $key) {
            if (! str_contains($key, ':')) {
                continue;
            }
            [$itemType, $itemId] = explode(':', $key, 2);
            $source = self::resolve($itemType, (int) $itemId);
            foreach ($source['files'] as $file) {
                $files[] = $file;
                if (count($files) >= MediaFiles::MAX_IMAGES) {
                    break 2;
                }
            }
            if ($caption === '') {
                $caption = $source['caption'];
                $type = $itemType;
                $id = (int) $itemId;
            }
        }

        return [
            'files' => $files,
            'caption' => $caption,
            'type' => count($keys) === 1 ? $type : 'selection',
            'id' => count($keys) === 1 ? $id : null,
        ];
    }

    /**
     * @param list<string> $keys
     */
    public static function deleteKeys(array $keys): int
    {
        $deleted = 0;
        foreach ($keys as $key) {
            if (! str_contains($key, ':')) {
                continue;
            }
            [$type, $id] = explode(':', $key, 2);
            if (self::deleteOne($type, (int) $id)) {
                $deleted++;
            }
        }

        return $deleted;
    }

    public static function deletePosts(array $ids): int
    {
        $posts = SocialPost::query()->whereIn('id', $ids)->get();
        foreach ($posts as $post) {
            foreach (MediaFiles::paths($post->media_path) as $path) {
                $file = MediaFiles::absolutePath($path);
                if (is_file($file)) {
                    File::delete($file);
                }
            }
            $post->delete();
        }

        return $posts->count();
    }

    private static function deleteOne(string $type, int $id): bool
    {
        return match ($type) {
            'photo' => self::deletePhoto($id),
            'carousel' => self::deleteModel(Carousel::query()->find($id), 'image'),
            'announcement' => self::deleteModel(Announcement::query()->find($id), 'image'),
            'case_study_image' => self::deleteModel(CaseStudyImage::query()->find($id), 'image_path'),
            'blog' => self::deleteBlog($id),
            'case_study' => self::deleteCaseStudy($id),
            default => false,
        };
    }

    private static function deletePhoto(int $id): bool
    {
        $photo = Photos::query()->find($id);
        if (! $photo) {
            return false;
        }
        self::deletePublicFile($photo->path);
        GroupPhotos::query()->where('photo_id', $id)->delete();
        $photo->delete();

        return true;
    }

    private static function deleteBlog(int $id): bool
    {
        $blog = Blog::query()->find($id);
        if (! $blog) {
            return false;
        }
        self::deletePublicFile($blog->icon);
        $blog->delete();

        return true;
    }

    private static function deleteCaseStudy(int $id): bool
    {
        $study = CaseStudy::query()->with('galleryImages')->find($id);
        if (! $study) {
            return false;
        }
        self::deletePublicFile($study->image);
        foreach ($study->galleryImages as $image) {
            self::deletePublicFile($image->image_path);
            $image->delete();
        }
        $study->delete();

        return true;
    }

    private static function deleteModel(?object $model, string $column): bool
    {
        if (! $model) {
            return false;
        }
        self::deletePublicFile($model->{$column} ?? null);
        $model->delete();

        return true;
    }

    private static function deletePublicFile(?string $path): void
    {
        $file = self::locate($path);
        if ($file && str_starts_with($file, public_path())) {
            File::delete($file);
        }
    }

    /**
     * @return array{key: string, type: string, id: int, title: string, image: ?string, edit_url: ?string}
     */
    private static function card(string $type, int $id, string $title, ?string $image, ?string $editUrl): array
    {
        return [
            'key' => $type.':'.$id,
            'type' => $type,
            'id' => $id,
            'title' => $title !== '' ? $title : self::LABELS[$type],
            'image' => $image,
            'edit_url' => $editUrl,
        ];
    }

    private static function previewUrl(?string $path): ?string
    {
        $file = self::locate($path);
        if ($file === null) {
            return null;
        }

        return self::publicUrlForAbsolute($file);
    }

    private static function publicUrlForAbsolute(string $file): ?string
    {
        $public = rtrim(public_path(), DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;
        if (! str_starts_with($file, $public)) {
            return null;
        }

        return asset(str_replace(DIRECTORY_SEPARATOR, '/', substr($file, strlen($public))));
    }

    private static function locate(?string $path): ?string
    {
        $path = ltrim((string) $path, '/');
        if ($path === '' || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return null;
        }

        $paths = [$path];
        if (str_starts_with($path, 'gallery/')) {
            $paths[] = 'images/'.$path;
        }

        foreach ($paths as $relative) {
            foreach ([
                public_path($relative),
                public_path('storage/'.$relative),
                storage_path('app/public/'.$relative),
            ] as $candidate) {
                if (is_file($candidate)) {
                    return $candidate;
                }
            }
        }

        return null;
    }
}
