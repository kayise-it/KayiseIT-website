<?php

use App\Models\BrandFont;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $faces = [
            [100, 'normal', 'Montserrat-Thin.ttf'],
            [100, 'italic', 'Montserrat-ThinItalic.ttf'],
            [200, 'normal', 'Montserrat-ExtraLight.ttf'],
            [200, 'italic', 'Montserrat-ExtraLightItalic.ttf'],
            [300, 'normal', 'Montserrat-Light.ttf'],
            [300, 'italic', 'Montserrat-LightItalic.ttf'],
            [400, 'normal', 'Montserrat-Regular.ttf'],
            [400, 'italic', 'Montserrat-Italic.ttf'],
            [500, 'normal', 'Montserrat-Medium.ttf'],
            [500, 'italic', 'Montserrat-MediumItalic.ttf'],
            [600, 'normal', 'Montserrat-SemiBold.ttf'],
            [600, 'italic', 'Montserrat-SemiBoldItalic.ttf'],
            [700, 'normal', 'Montserrat-Bold.ttf'],
            [700, 'italic', 'Montserrat-BoldItalic.ttf'],
            [800, 'normal', 'Montserrat-ExtraBold.ttf'],
            [800, 'italic', 'Montserrat-ExtraBoldItalic.ttf'],
            [900, 'normal', 'Montserrat-Black.ttf'],
            [900, 'italic', 'Montserrat-BlackItalic.ttf'],
        ];

        $font = BrandFont::query()->firstOrCreate(
            ['name' => 'Montserrat'],
            ['is_company' => ! BrandFont::query()->where('is_company', true)->exists()]
        );

        $directory = storage_path('app/brand-fonts');
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        foreach ($faces as [$weight, $style, $filename]) {
            $source = public_path('fonts/'.$filename);
            if (! is_file($source)) {
                continue;
            }

            $existing = $font->files()->where('weight', $weight)->where('style', $style)->first();
            if ($existing && is_file($existing->absolutePath())) {
                continue;
            }

            $stored = Str::uuid()->toString().'.ttf';
            File::copy($source, $directory.'/'.$stored);

            if ($existing) {
                $existing->fill([
                    'path' => 'brand-fonts/'.$stored,
                    'original_name' => $filename,
                ])->save();
                continue;
            }

            $font->files()->create([
                'weight' => $weight,
                'style' => $style,
                'path' => 'brand-fonts/'.$stored,
                'original_name' => $filename,
            ]);
        }

        if ($font->is_company && \Illuminate\Support\Facades\Schema::hasTable('brand_bible_tiles')) {
            \Illuminate\Support\Facades\DB::table('brand_bible_tiles')->where('title', 'Montserrat')->update([
                'body' => 'Montserrat is the company font. The files are in the Fonts section above. It is used on the website and on documents unless an item is given another font.',
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        $font = BrandFont::query()->where('name', 'Montserrat')->first();
        if (! $font) {
            return;
        }

        foreach ($font->files as $file) {
            $path = $file->absolutePath();
            if (is_file($path)) {
                File::delete($path);
            }
        }

        $font->delete();
    }
};
