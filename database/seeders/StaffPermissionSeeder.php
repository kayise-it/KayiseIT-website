<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\PermissionGroup;
use App\Support\StaffPermissionCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StaffPermissionSeeder extends Seeder
{
    public function run(): void
    {
        StaffPermissionCatalog::ensure();

        Permission::whereIn('name', [
            'leads.read',
            'leads.upload',
            'customers.create',
            'customers.read',
            'customers.update',
            'customers.delete',
        ])->delete();

        $sales = PermissionGroup::updateOrCreate(
            ['name' => 'sales'],
            [
                'display_name' => 'Sales',
                'description' => 'Clients and inquiries',
            ]
        );
        $sales->permissions()->sync(
            Permission::whereIn('name', [
                'clients.read',
                'clients.create',
                'clients.update',
                'clients.delete',
                'clients.upload',
                'profile.own',
                'settings.own',
            ])->pluck('id')
        );

        $programmes = PermissionGroup::firstOrCreate(
            ['name' => 'programme_officer'],
            [
                'display_name' => 'Programme officer',
                'description' => 'Draft and manage programmes pending approval',
            ]
        );
        $programmes->permissions()->sync(
            Permission::whereIn('name', [
                'programs.create',
                'programs.read',
                'programs.update',
                'profile.own',
                'settings.own',
            ])->pluck('id')
        );

        $communications = PermissionGroup::updateOrCreate(
            ['name' => 'communications'],
            [
                'display_name' => 'Communications',
                'description' => 'Social posting to Facebook, Instagram, X, and LinkedIn',
            ]
        );
        $communications->permissions()->sync(
            Permission::whereIn('name', [
                'social.read',
                'social.create',
                'social.connect',
                'profile.own',
                'settings.own',
            ])->pluck('id')
        );

        // Ensure slug uniqueness helper available for titles created later in UI.
        unset($sales, $programmes, $communications, $name);
        Str::slug('noop');
    }
}
