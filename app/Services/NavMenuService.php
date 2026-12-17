<?php

namespace App\Services;

use App\Models\NavMenuItem;
use App\Services\Lmis\LmisClient;
use App\Services\Lmis\LmisProgrammeCatalog;
use App\Support\KayiseOffers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class NavMenuService
{
    private ?bool $publicProgrammes = null;

    private ?bool $publicTrainingSkills = null;

    private ?bool $publicToolkit = null;

    private ?bool $publicCareerMapping = null;

    /**
     * Public pages that can be added to the menu from the admin builder.
     *
     * @return array<int, array<string, mixed>>
     */
    public function availablePages(): array
    {
        $pages = [
            ['route_name' => 'home', 'label' => 'Home', 'active_key' => 'home', 'active_patterns' => 'home', 'url_hash' => '#hero-banner'],
            ['route_name' => 'about', 'label' => 'About', 'active_key' => 'about', 'active_patterns' => 'about'],
            ['route_name' => 'programs', 'label' => 'Programs', 'active_key' => 'programs', 'active_patterns' => 'programs,opportunities'],
            ['route_name' => 'training-skills', 'label' => 'Training & Skills', 'active_key' => 'training-skills', 'active_patterns' => 'training-skills'],
            ['route_name' => 'career-mapping', 'label' => 'Career Mapping', 'active_key' => 'career-mapping', 'active_patterns' => 'career-mapping,careers.show,viewoccupations'],
            ['route_name' => 'toolkit', 'label' => 'Toolkit', 'active_key' => 'toolkit', 'active_patterns' => 'toolkit,toolkit.download'],
            ['route_name' => 'gallery', 'label' => 'Gallery', 'active_key' => 'gallery', 'active_patterns' => 'gallery'],
            ['route_name' => 'contact', 'label' => 'Contact', 'active_key' => 'contact', 'active_patterns' => 'contact'],
            ['route_name' => 'services', 'label' => 'Services', 'active_key' => 'services', 'active_patterns' => 'services,services.*'],
            ['route_name' => 'announcements', 'label' => 'Announcements', 'active_key' => 'announcements', 'active_patterns' => 'announcements'],
            ['route_name' => 'case-studies.index', 'label' => 'Case Studies', 'active_key' => 'case-studies', 'active_patterns' => 'case-studies.index,case-studies.show'],
            ['route_name' => 'internship', 'label' => 'Internship', 'active_key' => 'internship', 'active_patterns' => 'internship'],
            ['route_name' => 'terms', 'label' => 'Terms', 'active_key' => 'terms', 'active_patterns' => 'terms'],
        ];

        return array_values(array_filter($pages, function (array $page) {
            if (! empty($page['route_name']) && ! Route::has($page['route_name'])) {
                return false;
            }

            return true;
        }));
    }

    public function ensureDefaults(): void
    {
        if (! Schema::hasTable('nav_menu_items')) {
            return;
        }

        if (NavMenuItem::query()->exists()) {
            return;
        }

        $this->saveTree($this->defaultTree());
    }

    /**
     * Re-add the public certificate download CTA if it was taken off the live menu.
     */
    public function ensureCertificationNavItem(): void
    {
        if (! Schema::hasTable('nav_menu_items') || ! Route::has('certification.form')) {
            return;
        }

        $existing = NavMenuItem::query()
            ->where(function ($query) {
                $query->where('type', 'certification')
                    ->orWhere('route_name', 'certification.form');
            })
            ->orderBy('id')
            ->first();

        if ($existing) {
            $updates = [];
            if (! $existing->is_visible) {
                $updates['is_visible'] = true;
            }
            if ($existing->type !== 'certification') {
                $updates['type'] = 'certification';
            }
            if ($existing->route_name !== 'certification.form') {
                $updates['route_name'] = 'certification.form';
            }
            if ($existing->badge_label === null || $existing->badge_label === '') {
                $updates['badge_label'] = 'Urgent';
            }
            if ($existing->title_attr === null || $existing->title_attr === '') {
                $updates['title_attr'] = 'UNISA Enterprise & NYDA — download your certificate';
            }
            if ($updates !== []) {
                $existing->fill($updates)->save();
            }

            return;
        }

        $gallery = NavMenuItem::query()
            ->whereNull('parent_id')
            ->where('route_name', 'gallery')
            ->first();

        $sortOrder = $gallery !== null
            ? (int) $gallery->sort_order
            : ((int) NavMenuItem::query()->whereNull('parent_id')->max('sort_order') + 1);

        if ($gallery !== null) {
            NavMenuItem::query()
                ->whereNull('parent_id')
                ->where('sort_order', '>=', $sortOrder)
                ->increment('sort_order');
        }

        NavMenuItem::query()->create([
            'parent_id' => null,
            'label' => 'Certification',
            'type' => 'certification',
            'route_name' => 'certification.form',
            'url' => null,
            'url_hash' => null,
            'active_key' => 'certification',
            'active_patterns' => 'certification.*',
            'badge_label' => 'Urgent',
            'title_attr' => 'UNISA Enterprise & NYDA — download your certificate',
            'sort_order' => $sortOrder,
            'is_visible' => true,
            'open_in_new_tab' => false,
        ]);
    }

    /**
     * Ensure Services appears as a top-level dropdown of commercial offers.
     */
    public function ensureServicesNavItem(): void
    {
        if (! Schema::hasTable('nav_menu_items') || ! Route::has('services') || ! Route::has('service.show')) {
            return;
        }

        $services = NavMenuItem::query()
            ->whereNull('parent_id')
            ->where(function ($query) {
                $query->where('active_key', 'services')
                    ->orWhere('route_name', 'services')
                    ->orWhere('label', 'Services');
            })
            ->orderBy('id')
            ->first();

        $about = NavMenuItem::query()
            ->whereNull('parent_id')
            ->where('route_name', 'about')
            ->first();

        $desiredSort = $about !== null
            ? ((int) $about->sort_order) + 1
            : 2;

        if ($services === null) {
            NavMenuItem::query()
                ->whereNull('parent_id')
                ->where('sort_order', '>=', $desiredSort)
                ->increment('sort_order');

            $services = NavMenuItem::query()->create([
                'parent_id' => null,
                'label' => 'Services',
                'type' => 'dropdown',
                'route_name' => 'services',
                'url' => null,
                'url_hash' => null,
                'active_key' => 'services',
                'active_patterns' => 'services,services.*,service.show,show',
                'badge_label' => null,
                'title_attr' => null,
                'sort_order' => $desiredSort,
                'is_visible' => true,
                'open_in_new_tab' => false,
            ]);
        } else {
            $updates = [
                'type' => 'dropdown',
                'label' => 'Services',
                'route_name' => 'services',
                'active_key' => 'services',
                'active_patterns' => 'services,services.*,service.show,show',
                'is_visible' => true,
            ];
            if ((int) $services->sort_order !== $desiredSort) {
                $updates['sort_order'] = $desiredSort;
            }
            $services->fill($updates)->save();
        }

        $desiredChildren = $this->servicesNavChildren();
        $existingChildren = NavMenuItem::query()
            ->where('parent_id', $services->id)
            ->orderBy('sort_order')
            ->get();

        $keepIds = [];
        foreach ($desiredChildren as $index => $child) {
            $match = $existingChildren->first(function (NavMenuItem $item) use ($child) {
                return ($item->active_key && $item->active_key === ($child['active_key'] ?? null))
                    || ($item->url && $item->url === ($child['url'] ?? null))
                    || ($item->label === ($child['label'] ?? null));
            });

            if ($match) {
                $match->fill([
                    'label' => $child['label'],
                    'type' => 'link',
                    'route_name' => $child['route_name'] ?? null,
                    'url' => $child['url'] ?? null,
                    'url_hash' => null,
                    'active_key' => $child['active_key'] ?? null,
                    'active_patterns' => $child['active_patterns'] ?? null,
                    'sort_order' => $index,
                    'is_visible' => true,
                    'open_in_new_tab' => false,
                ])->save();
                $keepIds[] = $match->id;
                continue;
            }

            $created = NavMenuItem::query()->create([
                'parent_id' => $services->id,
                'label' => $child['label'],
                'type' => 'link',
                'route_name' => $child['route_name'] ?? null,
                'url' => $child['url'] ?? null,
                'url_hash' => null,
                'active_key' => $child['active_key'] ?? null,
                'active_patterns' => $child['active_patterns'] ?? null,
                'badge_label' => null,
                'title_attr' => null,
                'sort_order' => $index,
                'is_visible' => true,
                'open_in_new_tab' => false,
            ]);
            $keepIds[] = $created->id;
        }

        if ($keepIds !== []) {
            NavMenuItem::query()
                ->where('parent_id', $services->id)
                ->whereNotIn('id', $keepIds)
                ->delete();
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function servicesDropdownNode(): array
    {
        return [
            'label' => __('Services'),
            'type' => 'dropdown',
            'route_name' => 'services',
            'active_key' => 'services',
            'active_patterns' => 'services,services.*,service.show,show',
            'children' => $this->servicesNavChildren(),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function servicesNavChildren(): array
    {
        $children = [
            [
                'label' => __('All services'),
                'type' => 'link',
                'route_name' => 'services',
                'active_key' => 'services-index',
                'active_patterns' => 'services',
                'children' => [],
            ],
        ];

        foreach (KayiseOffers::definitions() as $offer) {
            $slug = str_replace('_', '-', (string) ($offer['slug'] ?? ''));
            if ($slug === '') {
                continue;
            }

            $children[] = [
                'label' => (string) ($offer['name'] ?? 'Service'),
                'type' => 'link',
                'route_name' => null,
                'url' => url('/services/'.$slug),
                'active_key' => 'service-'.$slug,
                'active_patterns' => 'service.show,show',
                'children' => [],
            ];
        }

        return $children;
    }

    /**
     * Ensure the SMART Toolkit page is listed under Explore.
     */
    public function ensureToolkitNavItem(): void
    {
        if (! Schema::hasTable('nav_menu_items') || ! Route::has('toolkit')) {
            return;
        }

        $existing = NavMenuItem::query()
            ->where('route_name', 'toolkit')
            ->orderBy('id')
            ->first();

        if ($existing) {
            if (! $existing->is_visible) {
                $existing->fill(['is_visible' => true])->save();
            }

            return;
        }

        $explore = NavMenuItem::query()
            ->whereNull('parent_id')
            ->where('type', 'dropdown')
            ->where(function ($query) {
                $query->where('label', 'Explore')
                    ->orWhere('active_key', 'explore');
            })
            ->first();

        if ($explore === null) {
            return;
        }

        $patterns = collect(explode(',', (string) $explore->active_patterns))
            ->map(fn ($pattern) => trim($pattern))
            ->filter()
            ->values();

        foreach (['toolkit', 'toolkit.download'] as $pattern) {
            if (! $patterns->contains($pattern)) {
                $patterns->push($pattern);
            }
        }

        $explore->fill([
            'active_patterns' => $patterns->implode(','),
        ])->save();

        $sortOrder = ((int) NavMenuItem::query()
            ->where('parent_id', $explore->id)
            ->max('sort_order')) + 1;

        NavMenuItem::query()->create([
            'parent_id' => $explore->id,
            'label' => 'Toolkit',
            'type' => 'link',
            'route_name' => 'toolkit',
            'url' => null,
            'url_hash' => null,
            'active_key' => 'toolkit',
            'active_patterns' => 'toolkit,toolkit.download',
            'badge_label' => null,
            'title_attr' => null,
            'sort_order' => $sortOrder,
            'is_visible' => true,
            'open_in_new_tab' => false,
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function defaultTree(): array
    {
        $tree = [
            [
                'label' => __('Home'),
                'type' => 'link',
                'route_name' => 'home',
                'url_hash' => '#hero-banner',
                'active_key' => 'home',
                'active_patterns' => 'home',
                'children' => [],
            ],
            [
                'label' => __('About'),
                'type' => 'link',
                'route_name' => 'about',
                'active_key' => 'about',
                'active_patterns' => 'about',
                'children' => [],
            ],
            $this->servicesDropdownNode(),
            [
                'label' => __('Explore'),
                'type' => 'dropdown',
                'active_key' => 'explore',
                'active_patterns' => 'programs,opportunities,training-skills,career-mapping,careers.show,viewoccupations,toolkit,toolkit.download',
                'children' => [
                    [
                        'label' => __('Programs'),
                        'type' => 'link',
                        'route_name' => 'programs',
                        'active_key' => 'programs',
                        'active_patterns' => 'programs,opportunities',
                        'children' => [],
                    ],
                    [
                        'label' => __('Training & Skills'),
                        'type' => 'link',
                        'route_name' => 'training-skills',
                        'active_key' => 'training-skills',
                        'active_patterns' => 'training-skills',
                        'children' => [],
                    ],
                    [
                        'label' => __('Career Mapping'),
                        'type' => 'link',
                        'route_name' => 'career-mapping',
                        'active_key' => 'career-mapping',
                        'active_patterns' => 'career-mapping,careers.show,viewoccupations',
                        'children' => [],
                    ],
                    [
                        'label' => __('Toolkit'),
                        'type' => 'link',
                        'route_name' => 'toolkit',
                        'active_key' => 'toolkit',
                        'active_patterns' => 'toolkit,toolkit.download',
                        'children' => [],
                    ],
                ],
            ],
            [
                'label' => __('Gallery'),
                'type' => 'link',
                'route_name' => 'gallery',
                'active_key' => 'gallery',
                'active_patterns' => 'gallery',
                'children' => [],
            ],
            [
                'label' => __('Contact'),
                'type' => 'link',
                'route_name' => 'contact',
                'active_key' => 'contact',
                'active_patterns' => 'contact',
                'children' => [],
            ],
        ];

        return array_values(array_filter($tree, function (array $item) {
            if ($item['type'] === 'certification' && ! empty($item['route_name']) && ! Route::has($item['route_name'])) {
                return false;
            }

            return true;
        }));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAdminTree(): array
    {
        $this->ensureDefaults();
        $this->retireOpportunitiesNavItem();

        $items = NavMenuItem::query()
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->with(['children' => fn ($q) => $q->orderBy('sort_order')])
            ->get();

        return $items->map(fn (NavMenuItem $item) => $this->itemToAdminArray($item))->values()->all();
    }

    /**
     * @param  array<int, array<string, mixed>>  $tree
     */
    public function saveTree(array $tree): void
    {
        NavMenuItem::query()->delete();

        foreach ($tree as $index => $node) {
            $this->createFromNode($node, null, $index);
        }
    }

    /**
     * Build menu payload for the Vue navbar.
     *
     * @return array{menuItems: array<int, array<string, mixed>>, activeRoutes: array<string, bool>, hasCertification: bool}
     */
    public function buildFrontendConfig(Request $request): array
    {
        if (! Schema::hasTable('nav_menu_items')) {
            return $this->buildFallbackFrontendConfig($request);
        }

        $this->ensureDefaults();
        $this->ensureToolkitNavItem();
        $this->ensureServicesNavItem();
        $this->retireOpportunitiesNavItem();

        $roots = NavMenuItem::query()
            ->whereNull('parent_id')
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->with(['children' => fn ($q) => $q->where('is_visible', true)->orderBy('sort_order')])
            ->get();

        $activeRoutes = [];
        $menuItems = [];
        $hasCertification = false;

        foreach ($roots as $item) {
            $built = $this->buildFrontendItem($item, $request, $activeRoutes);
            if ($built === null) {
                continue;
            }
            if ($built['type'] === 'certification') {
                $hasCertification = true;
            }
            $menuItems[] = $built;
        }

        if ($menuItems === []) {
            return $this->buildFallbackFrontendConfig($request);
        }

        return [
            'menuItems' => $menuItems,
            'activeRoutes' => $activeRoutes,
            'hasCertification' => $hasCertification,
        ];
    }

    /**
     * @return array{menuItems: array<int, array<string, mixed>>, activeRoutes: array<string, bool>, hasCertification: bool}
     */
    private function buildFallbackFrontendConfig(Request $request): array
    {
        $activeRoutes = [];
        $menuItems = [];
        $hasCertification = false;

        foreach ($this->defaultTree() as $node) {
            $built = $this->buildFallbackNode($node, $request, $activeRoutes);
            if ($built !== null) {
                if ($built['type'] === 'certification') {
                    $hasCertification = true;
                }
                $menuItems[] = $built;
            }
        }

        return [
            'menuItems' => $menuItems,
            'activeRoutes' => $activeRoutes,
            'hasCertification' => $hasCertification,
        ];
    }

    /**
     * @param  array<string, mixed>  $node
     * @return array<string, mixed>|null
     */
    private function buildFallbackNode(array $node, Request $request, array &$activeRoutes): ?array
    {
        if (($node['type'] ?? 'link') === 'certification') {
            return null;
        }

        if ($this->shouldHideUnavailableNavItem(
            $node['route_name'] ?? null,
            $node['active_key'] ?? null,
            $node['url'] ?? null
        )) {
            return null;
        }

        $activeKey = $node['active_key'] ?? Str::slug($node['label'] ?? 'item');
        $patterns = $node['active_patterns'] ?? '';
        $activeRoutes[$activeKey] = $this->matchesActivePatterns($request, $patterns);

        if (($node['type'] ?? 'link') === 'dropdown') {
            $children = [];
            foreach ($node['children'] ?? [] as $child) {
                $built = $this->buildFallbackNode($child, $request, $activeRoutes);
                if ($built !== null) {
                    $children[] = $built;
                }
            }
            if ($children === []) {
                return null;
            }
            if (! $activeRoutes[$activeKey]) {
                foreach ($children as $child) {
                    if (! empty($activeRoutes[$child['activeKey'] ?? ''])) {
                        $activeRoutes[$activeKey] = true;
                        break;
                    }
                }
            }

            return [
                'type' => 'dropdown',
                'label' => $node['label'],
                'activeKey' => $activeKey,
                'children' => $children,
            ];
        }

        $href = null;
        if (! empty($node['url'])) {
            $href = $node['url'] . ($node['url_hash'] ?? '');
        } elseif (! empty($node['route_name']) && Route::has($node['route_name'])) {
            $href = route($node['route_name']) . ($node['url_hash'] ?? '');
        }

        if ($href === null) {
            return null;
        }

        $payload = [
            'type' => $node['type'] ?? 'link',
            'label' => $node['label'],
            'href' => $href,
            'activeKey' => $activeKey,
            'openInNewTab' => false,
        ];

        if ($payload['type'] === 'certification') {
            $payload['badge'] = $node['badge_label'] ?? null;
            $payload['title'] = $node['title_attr'] ?? null;
        }

        return $payload;
    }

    /**
     * @param  array<string, mixed>  $node
     */
    private function createFromNode(array $node, ?int $parentId, int $sortOrder): void
    {
        $type = $node['type'] ?? 'link';
        if ($type === 'certification' && ! empty($node['route_name']) && ! Route::has($node['route_name'])) {
            return;
        }

        $item = NavMenuItem::query()->create([
            'parent_id' => $parentId,
            'label' => $node['label'] ?? 'Menu item',
            'type' => $type,
            'route_name' => $node['route_name'] ?? null,
            'url' => $node['url'] ?? null,
            'url_hash' => $node['url_hash'] ?? null,
            'active_key' => $node['active_key'] ?? null,
            'active_patterns' => $node['active_patterns'] ?? null,
            'badge_label' => $node['badge_label'] ?? null,
            'title_attr' => $node['title_attr'] ?? null,
            'sort_order' => $sortOrder,
            'is_visible' => $node['is_visible'] ?? true,
            'open_in_new_tab' => (bool) ($node['open_in_new_tab'] ?? false),
        ]);

        $children = $node['children'] ?? [];
        foreach ($children as $childIndex => $child) {
            $this->createFromNode($child, $item->id, $childIndex);
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    private function buildFrontendItem(NavMenuItem $item, Request $request, array &$activeRoutes): ?array
    {
        if ($item->type === 'certification') {
            return null;
        }

        if ($this->shouldHideUnavailableNavItem($item->route_name, $item->active_key, $item->url)) {
            return null;
        }

        $activeKey = $item->active_key ?? Str::slug($item->label);
        $isActive = $this->matchesActivePatterns($request, $item->active_patterns);
        $activeRoutes[$activeKey] = $isActive;

        if ($item->type === 'dropdown') {
            $children = [];
            foreach ($item->children as $child) {
                $childBuilt = $this->buildFrontendItem($child, $request, $activeRoutes);
                if ($childBuilt !== null) {
                    $children[] = $childBuilt;
                }
            }

            if ($children === []) {
                return null;
            }

            if (! $isActive) {
                foreach ($children as $child) {
                    if (! empty($activeRoutes[$child['activeKey'] ?? ''])) {
                        $activeRoutes[$activeKey] = true;
                        break;
                    }
                }
            }

            return [
                'type' => 'dropdown',
                'label' => $item->label,
                'activeKey' => $activeKey,
                'children' => $children,
            ];
        }

        $href = $this->resolveHref($item);
        if ($href === null && $item->type !== 'dropdown') {
            return null;
        }

        $payload = [
            'type' => $item->type,
            'label' => $item->label,
            'href' => $href,
            'activeKey' => $activeKey,
            'openInNewTab' => $item->open_in_new_tab,
        ];

        if ($item->type === 'certification') {
            $payload['badge'] = $item->badge_label;
            $payload['title'] = $item->title_attr;
        }

        return $payload;
    }

    /**
     * Opportunities was a second public page for the same programme catalogue.
     */
    public function retireOpportunitiesNavItem(): void
    {
        if (! Schema::hasTable('nav_menu_items')) {
            return;
        }

        NavMenuItem::query()
            ->where(function ($query) {
                $query->where('route_name', 'opportunities')
                    ->orWhere('active_key', 'opportunities');
            })
            ->delete();
    }

    private function shouldHideUnavailableNavItem(?string $routeName, ?string $activeKey, ?string $url): bool
    {
        if ($this->pointsAtPath($routeName, $activeKey, $url, 'opportunities')) {
            return true;
        }

        if ($this->pointsAtPath($routeName, $activeKey, $url, 'programs')) {
            return ! $this->publicProgrammesAvailable();
        }

        if ($this->pointsAtPath($routeName, $activeKey, $url, 'training-skills')) {
            return ! $this->publicTrainingSkillsAvailable();
        }

        if ($this->pointsAtPath($routeName, $activeKey, $url, 'toolkit')) {
            return ! $this->publicToolkitAvailable();
        }

        if ($this->pointsAtPath($routeName, $activeKey, $url, 'career-mapping')) {
            return ! $this->publicCareerMappingAvailable();
        }

        return false;
    }

    public function publicProgrammesAvailable(): bool
    {
        if ($this->publicProgrammes !== null) {
            return $this->publicProgrammes;
        }

        try {
            $this->publicProgrammes = app(LmisProgrammeCatalog::class)->hasPublicProgrammes();
        } catch (\Throwable) {
            $this->publicProgrammes = false;
        }

        return $this->publicProgrammes;
    }

    /**
     * Training & Skills page is powered by LMIS Academy courses.
     * Cached briefly so the navbar does not call LMIS on every page view.
     */
    public function publicTrainingSkillsAvailable(): bool
    {
        if ($this->publicTrainingSkills !== null) {
            return $this->publicTrainingSkills;
        }

        try {
            $this->publicTrainingSkills = (bool) Cache::remember(
                'lmis.nav.public_academy_courses',
                now()->addSeconds(60),
                function () {
                    $lmis = app(LmisClient::class);
                    if (! $lmis->isPartnerConfigured()) {
                        return false;
                    }

                    return $lmis->listAcademyCourses() !== [];
                }
            );
        } catch (\Throwable) {
            $this->publicTrainingSkills = false;
        }

        return $this->publicTrainingSkills;
    }

    /**
     * SMART Toolkit page only appears when the student workbook PDF is on disk.
     */
    public function publicToolkitAvailable(): bool
    {
        if ($this->publicToolkit !== null) {
            return $this->publicToolkit;
        }

        $this->publicToolkit = is_file(self::toolkitWorkbookPath());

        return $this->publicToolkit;
    }

    /**
     * Career Mapping nav/pages are controlled from the dashboard toggle.
     */
    public function publicCareerMappingAvailable(): bool
    {
        if ($this->publicCareerMapping !== null) {
            return $this->publicCareerMapping;
        }

        try {
            $this->publicCareerMapping = \App\Models\SiteSetting::careerMappingVisible();
        } catch (\Throwable) {
            $this->publicCareerMapping = true;
        }

        return $this->publicCareerMapping;
    }

    public static function toolkitWorkbookPath(): string
    {
        return public_path('downloads/kayise-it-smart-toolkit-student-workbook.pdf');
    }

    public static function toolkitWorkbookFilename(): string
    {
        return 'KAYISE IT SMART Toolkit - Student Workbook.pdf';
    }

    private function pointsAtPath(?string $routeName, ?string $activeKey, ?string $url, string $slug): bool
    {
        if ($routeName === $slug || $activeKey === $slug) {
            return true;
        }

        if ($url === null || $url === '') {
            return false;
        }

        $path = parse_url($url, PHP_URL_PATH);
        if (! is_string($path) || $path === '') {
            $path = $url;
        }

        return trim($path, '/') === $slug;
    }

    private function resolveHref(NavMenuItem $item): ?string
    {
        if (! empty($item->url)) {
            $url = $item->url;
            if (! empty($item->url_hash)) {
                $url .= $item->url_hash;
            }

            return $url;
        }

        if (! empty($item->route_name) && Route::has($item->route_name)) {
            $url = route($item->route_name);
            if (! empty($item->url_hash)) {
                $url .= $item->url_hash;
            }

            return $url;
        }

        return null;
    }

    private function matchesActivePatterns(Request $request, ?string $patterns): bool
    {
        if ($patterns === null || $patterns === '') {
            return false;
        }

        foreach (explode(',', $patterns) as $pattern) {
            $pattern = trim($pattern);
            if ($pattern !== '' && $request->routeIs($pattern)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array<string, mixed>
     */
    private function itemToAdminArray(NavMenuItem $item): array
    {
        return [
            'id' => $item->id,
            'label' => $item->label,
            'type' => $item->type,
            'route_name' => $item->route_name,
            'url' => $item->url,
            'url_hash' => $item->url_hash,
            'active_key' => $item->active_key,
            'active_patterns' => $item->active_patterns,
            'badge_label' => $item->badge_label,
            'title_attr' => $item->title_attr,
            'open_in_new_tab' => $item->open_in_new_tab,
            'href_preview' => $this->resolveHref($item),
            'children' => $item->children->map(fn (NavMenuItem $child) => $this->itemToAdminArray($child))->values()->all(),
        ];
    }
}
