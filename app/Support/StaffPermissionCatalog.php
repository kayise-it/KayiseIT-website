<?php

namespace App\Support;

use App\Models\Permission;
use App\Models\PermissionGroup;
use App\Services\StaffPermissionSyncService;
use Illuminate\Support\Str;

class StaffPermissionCatalog
{
    /**
     * Permissions an admin can tick on Access & titles.
     *
     * @return array<string, array{display_name: string, description: string, module: string}>
     */
    public static function all(): array
    {
        return [
            'clients.read' => [
                'display_name' => 'View clients',
                'description' => 'View client records and inbound inquiries',
                'module' => 'Clients',
            ],
            'clients.create' => [
                'display_name' => 'Create clients',
                'description' => 'Create client records',
                'module' => 'Clients',
            ],
            'clients.update' => [
                'display_name' => 'Update clients',
                'description' => 'Edit client records',
                'module' => 'Clients',
            ],
            'clients.delete' => [
                'display_name' => 'Delete clients',
                'description' => 'Delete client records',
                'module' => 'Clients',
            ],
            'clients.upload' => [
                'display_name' => 'Import clients',
                'description' => 'Import client / inquiry lists',
                'module' => 'Clients',
            ],
            'programs.create' => [
                'display_name' => 'Create programs',
                'description' => 'Create internship / training programs (draft until approved)',
                'module' => 'Programs',
            ],
            'programs.read' => [
                'display_name' => 'View programs',
                'description' => 'View programs in the dashboard',
                'module' => 'Programs',
            ],
            'programs.update' => [
                'display_name' => 'Update programs',
                'description' => 'Edit program details (not publish)',
                'module' => 'Programs',
            ],
            'programs.delete' => [
                'display_name' => 'Delete programs',
                'description' => 'Delete programs',
                'module' => 'Programs',
            ],
            'programs.approve' => [
                'display_name' => 'Approve programs',
                'description' => 'Publish programs for public display',
                'module' => 'Programs',
            ],
            'social.read' => [
                'display_name' => 'View social posts',
                'description' => 'See connected accounts and social post history',
                'module' => 'Social',
            ],
            'social.create' => [
                'display_name' => 'Allow posting',
                'description' => 'Compose, schedule, and retry posts to Facebook, Instagram, X, and LinkedIn',
                'module' => 'Social',
            ],
            'social.connect' => [
                'display_name' => 'Connect social accounts',
                'description' => 'Connect Facebook, Instagram, X, and LinkedIn',
                'module' => 'Social',
            ],
            'gallery.manage' => [
                'display_name' => 'Manage gallery',
                'description' => 'Upload and organise gallery photos',
                'module' => 'Gallery',
            ],
            'content.downsizer' => [
                'display_name' => 'Use image downsizer',
                'description' => 'Reduce photos to web-safe sizes and download them',
                'module' => 'Content',
            ],
            'content.cta' => [
                'display_name' => 'Use CTA toolkit',
                'description' => 'Browse and select research-backed call-to-action templates',
                'module' => 'Content',
            ],
            'media.manage' => [
                'display_name' => 'Manage media',
                'description' => 'Upload, browse, and remove shared media library files',
                'module' => 'Media',
            ],
            'carousel.manage' => [
                'display_name' => 'Manage carousel',
                'description' => 'Create and edit homepage carousel slides',
                'module' => 'Carousel',
            ],
            'announcements.manage' => [
                'display_name' => 'Manage announcements',
                'description' => 'Publish and archive site announcements',
                'module' => 'Announcements',
            ],
            'blogs.manage' => [
                'display_name' => 'Manage blogs',
                'description' => 'Write, edit, and delete blog posts',
                'module' => 'Blogs',
            ],
            'case-studies.manage' => [
                'display_name' => 'Manage case studies',
                'description' => 'Create and publish case studies, including posting them to social',
                'module' => 'Case studies',
            ],
            'contracts.read' => [
                'display_name' => 'View contracts',
                'description' => 'See staff contracts, their dates and audit trail, and download signed PDFs (no editing)',
                'module' => 'Contracts',
            ],
            'contracts.manage' => [
                'display_name' => 'Manage contracts',
                'description' => 'Create, edit, approve, send and cancel staff contracts, and edit the clause library',
                'module' => 'Contracts',
            ],
            'leave.manage' => [
                'display_name' => 'Manage leave',
                'description' => 'Record, approve, and decline staff leave',
                'module' => 'Leave',
            ],
            'settings.own' => [
                'display_name' => 'Own settings',
                'description' => 'Edit personal dashboard settings',
                'module' => 'Settings',
            ],
            'site-settings.manage' => [
                'display_name' => 'Site settings',
                'description' => 'Manage website / LMIS settings',
                'module' => 'Site settings',
            ],
            'profile.own' => [
                'display_name' => 'Own profile',
                'description' => 'View and edit own staff profile',
                'module' => 'Profile',
            ],
            'brand.read' => [
                'display_name' => 'View brand bible',
                'description' => 'Open the company brand bible: colours, type, letterhead, and company details',
                'module' => 'Brand',
            ],
            'brand.manage' => [
                'display_name' => 'Edit brand bible',
                'description' => 'Add, change, and remove brand bible tiles',
                'module' => 'Brand',
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public static function names(): array
    {
        return array_keys(self::all());
    }

    /**
     * @return array<string, string>
     */
    public static function moduleLabels(): array
    {
        $labels = [];
        foreach (self::all() as $name => $meta) {
            $labels[Str::before($name, '.')] = $meta['module'];
        }

        return $labels;
    }

    public static function ensure(): void
    {
        $before = Permission::query()->pluck('name')->all();

        foreach (self::all() as $name => $meta) {
            Permission::updateOrCreate(
                ['name' => $name],
                [
                    'display_name' => $meta['display_name'],
                    'description' => $meta['description'],
                ]
            );
        }

        $grant = array_values(array_intersect(
            array_diff(array_keys(self::all()), $before),
            ['brand.read', 'brand.manage', 'content.cta', 'media.manage']
        ));

        if ($grant === []) {
            return;
        }

        $ids = Permission::query()->whereIn('name', $grant)->pluck('id');
        $leadership = PermissionGroup::query()->where('name', 'leadership')->first();

        if ($ids->isEmpty() || ! $leadership) {
            return;
        }

        $leadership->permissions()->syncWithoutDetaching($ids);
        app(StaffPermissionSyncService::class)->syncGroup($leadership);
    }
}
