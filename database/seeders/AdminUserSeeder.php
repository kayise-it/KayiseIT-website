<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $adminRole = Role::where('name', 'admin')->first();

        if (! $adminRole) {
            $this->command?->warn('Admin role not found. Skipping AdminUserSeeder role assignment.');
            return;
        }

        $user = User::firstOrCreate(
            ['email' => 'thando@kayiseit.com'],
            [
                'name' => 'Thando',
                'password' => Hash::make('gu3ss'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        if (! $user->hasRole('admin')) {
            $user->attachRole($adminRole->name);
        }
    }
}
