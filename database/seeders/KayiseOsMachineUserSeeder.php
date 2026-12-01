<?php

namespace Database\Seeders;

use App\Services\KayiseOsApiClientService;
use Illuminate\Database\Seeder;

class KayiseOsMachineUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = app(KayiseOsApiClientService::class)->ensureMachineUser();

        $this->command?->info('KAYISE OS machine user ready: '.$user->email);
    }
}
