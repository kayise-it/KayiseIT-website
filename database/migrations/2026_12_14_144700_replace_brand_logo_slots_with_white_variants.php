<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /** @var list<string> */
    protected array $whiteSlots = [
        'main_white',
        'horizontal_white',
        'icon_white',
    ];

    public function up(): void
    {
        if (! Schema::hasTable('brand_logos')) {
            return;
        }

        $retired = ['stacked', 'reversed', 'watermark'];
        $rows = DB::table('brand_logos')->whereIn('slot', $retired)->get();
        foreach ($rows as $row) {
            $this->deletePublicFile($row->path ?? null);
        }
        DB::table('brand_logos')->whereIn('slot', $retired)->delete();

        $this->seedWhiteLogos();
    }

    public function down(): void
    {
        if (! Schema::hasTable('brand_logos')) {
            return;
        }

        $rows = DB::table('brand_logos')->whereIn('slot', $this->whiteSlots)->get();
        foreach ($rows as $row) {
            $this->deletePublicFile($row->path ?? null);
        }
        DB::table('brand_logos')->whereIn('slot', $this->whiteSlots)->delete();
    }

    protected function seedWhiteLogos(): void
    {
        $directory = public_path('images/brand-logos');
        File::ensureDirectoryExists($directory);

        $now = now();
        foreach ($this->whiteSlots as $slot) {
            if (DB::table('brand_logos')->where('slot', $slot)->exists()) {
                continue;
            }

            $source = database_path('brand-kit/white-logos/'.$slot.'.png');
            if (! is_file($source)) {
                continue;
            }

            $path = 'images/brand-logos/'.$slot.'-'.Str::lower(Str::random(8)).'.png';
            File::copy($source, public_path($path));

            DB::table('brand_logos')->insert([
                'slot' => $slot,
                'path' => $path,
                'original_name' => $slot.'.png',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    protected function deletePublicFile(?string $path): void
    {
        if (! is_string($path) || $path === '' || ! str_starts_with($path, 'images/brand-logos/')) {
            return;
        }

        $absolute = public_path($path);
        if (is_file($absolute)) {
            File::delete($absolute);
        }
    }
};
