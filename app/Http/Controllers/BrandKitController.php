<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RequiresStaffPermission;
use App\Models\BrandColor;
use App\Models\BrandFont;
use App\Models\BrandFontFile;
use App\Models\BrandFontUse;
use App\Models\BrandLogo;
use App\Support\BrandKit;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BrandKitController extends Controller
{
    use RequiresStaffPermission;

    public function __construct()
    {
        $this->requireStaffPermission(['brand.read', 'brand.manage'], ['fontFile']);
    }

    public function storeFont(Request $request)
    {
        $this->authorizeManage();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'weight' => ['required', 'integer', Rule::in([100, 200, 300, 400, 500, 600, 700, 800, 900])],
            'style' => ['required', Rule::in(['normal', 'italic'])],
            'file' => ['required', 'file', 'max:8192'],
            'is_company' => ['nullable', 'boolean'],
        ]);

        $extension = strtolower($request->file('file')->getClientOriginalExtension());
        if (! in_array($extension, ['ttf', 'otf', 'woff', 'woff2'], true)) {
            return back()->withErrors(['file' => 'Upload a TTF, OTF, WOFF, or WOFF2 file.'])->withInput();
        }

        $name = trim($data['name']);
        $font = BrandFont::query()->firstOrCreate(['name' => $name]);
        $created = $font->wasRecentlyCreated;
        $this->keepFontFile($font, $request->file('file'), (int) $data['weight'], $data['style'], $extension);

        if ($request->boolean('is_company')) {
            $this->markCompany($font);
        }

        BrandKit::flush();

        return redirect()->route('dashboard.brand')->with('success', $created
            ? 'Font uploaded.'
            : 'Font file added to '.$font->name.'.');
    }

    public function makeCompany(BrandFont $font)
    {
        $this->authorizeManage();
        $this->markCompany($font);
        BrandKit::flush();

        return redirect()->route('dashboard.brand')->with('success', $font->name.' is now the company font.');
    }

    public function destroyFont(BrandFont $font)
    {
        $this->authorizeManage();

        foreach ($font->files as $file) {
            $this->deleteFontFile($file);
        }
        $font->delete();
        BrandKit::flush();

        return redirect()->route('dashboard.brand')->with('success', 'Font removed.');
    }

    public function destroyFontFile(BrandFontFile $file)
    {
        $this->authorizeManage();
        $font = $file->font;
        $this->deleteFontFile($file);
        $file->delete();

        if ($font && $font->files()->count() === 0) {
            $font->delete();
        }

        BrandKit::flush();

        return redirect()->route('dashboard.brand')->with('success', 'Font file removed.');
    }

    public function assign(Request $request)
    {
        $this->authorizeManage();

        $data = $request->validate([
            'brand_font_id' => ['required', 'integer', 'exists:brand_fonts,id'],
            'targets' => ['required', 'array', 'min:1'],
            'targets.*' => ['string', Rule::in(array_keys(BrandKit::TARGETS))],
        ]);

        foreach ($data['targets'] as $target) {
            BrandFontUse::query()->updateOrCreate(
                ['target' => $target],
                ['brand_font_id' => $data['brand_font_id']]
            );
        }

        BrandKit::flush();

        return redirect()->route('dashboard.brand')->with('success', 'Font assigned.');
    }

    public function clearUse(string $target)
    {
        $this->authorizeManage();
        abort_unless(array_key_exists($target, BrandKit::TARGETS), 404);

        BrandFontUse::query()->where('target', $target)->delete();
        BrandKit::flush();

        return redirect()->route('dashboard.brand')->with('success', BrandKit::TARGETS[$target].' now uses the company font.');
    }

    public function storeLogo(Request $request)
    {
        $this->authorizeManage();

        $data = $request->validate([
            'slot' => ['required', 'string', Rule::in(array_keys(BrandKit::LOGOS))],
            'file' => ['required', 'file', 'max:4096'],
        ]);

        $upload = $request->file('file');
        $extension = strtolower($upload->getClientOriginalExtension());
        if (! in_array($extension, ['svg', 'png', 'jpg', 'jpeg', 'webp'], true)) {
            return back()->withErrors(['logo' => 'Use an SVG, PNG, JPG, or WebP file.'])->withInput();
        }

        if ($extension === 'svg') {
            $clean = BrandKit::cleanSvg((string) file_get_contents($upload->getRealPath()));
            if ($clean === null) {
                return back()->withErrors(['logo' => 'That file is not an SVG logo.'])->withInput();
            }
            $path = $this->logoDirectory().'/'.$data['slot'].'-'.Str::lower(Str::random(8)).'.svg';
            File::put(public_path($path), $clean);
        } else {
            if (! @getimagesize($upload->getRealPath())) {
                return back()->withErrors(['logo' => 'That image could not be read.'])->withInput();
            }
            $path = $this->logoDirectory().'/'.$data['slot'].'-'.Str::lower(Str::random(8)).'.'.$extension;
            $upload->move(public_path('images/brand-logos'), basename($path));
        }

        $existing = BrandLogo::query()->where('slot', $data['slot'])->first();
        if ($existing) {
            $this->deleteLogoFile($existing->path);
            $existing->fill([
                'path' => $path,
                'original_name' => $upload->getClientOriginalName(),
            ])->save();
        } else {
            BrandLogo::query()->create([
                'slot' => $data['slot'],
                'path' => $path,
                'original_name' => $upload->getClientOriginalName(),
            ]);
        }

        BrandKit::flush();

        return redirect()->route('dashboard.brand')->with('success', BrandKit::LOGOS[$data['slot']]['label'].' updated.');
    }

    public function destroyLogo(string $slot)
    {
        $this->authorizeManage();
        abort_unless(array_key_exists($slot, BrandKit::LOGOS), 404);

        $logo = BrandLogo::query()->where('slot', $slot)->first();
        if ($logo) {
            $this->deleteLogoFile($logo->path);
            $logo->delete();
        }

        BrandKit::flush();

        return redirect()->route('dashboard.brand')->with('success', BrandKit::LOGOS[$slot]['label'].' removed.');
    }

    public function updateColors(Request $request)
    {
        $this->authorizeManage();

        $rules = [];
        foreach (array_keys(BrandKit::COLORS) as $slot) {
            $rules['colors.'.$slot] = ['required', 'regex:/^#?[0-9A-Fa-f]{6}$/'];
        }

        $data = $request->validate($rules);
        $now = now();

        foreach ($data['colors'] as $slot => $raw) {
            if (! array_key_exists($slot, BrandKit::COLORS)) {
                continue;
            }

            $hex = BrandKit::normalizeHex($raw);
            if ($hex === null) {
                continue;
            }

            BrandColor::query()->updateOrCreate(
                ['slot' => $slot],
                ['hex' => $hex, 'updated_at' => $now]
            );
        }

        BrandKit::flush();

        return redirect()->route('dashboard.brand')->with('success', 'Colours updated. The live site theme has changed.');
    }

    public function fontFile(string $file)
    {
        $safe = basename($file);
        abort_if($safe !== $file || str_contains($safe, '..'), 404);

        $match = BrandFontFile::query()->where('path', 'brand-fonts/'.$safe)->first();
        abort_unless($match && is_file($match->absolutePath()), 404);

        $type = match ($match->extension()) {
            'otf' => 'font/otf',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            default => 'font/ttf',
        };

        return response(File::get($match->absolutePath()), 200, [
            'Content-Type' => $type,
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    protected function authorizeManage(): void
    {
        abort_unless(auth()->user()?->hasStaffPermission('brand.manage'), 403);
    }

    protected function markCompany(BrandFont $font): void
    {
        BrandFont::query()->where('id', '!=', $font->id)->update(['is_company' => false]);
        $font->is_company = true;
        $font->save();
    }

    protected function keepFontFile(BrandFont $font, UploadedFile $upload, int $weight, string $style, string $extension): void
    {
        $directory = storage_path('app/brand-fonts');
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $stored = Str::uuid()->toString().'.'.$extension;
        $upload->move($directory, $stored);

        $existing = $font->files()->where('weight', $weight)->where('style', $style)->first();
        if ($existing) {
            $this->deleteFontFile($existing);
            $existing->fill([
                'path' => 'brand-fonts/'.$stored,
                'original_name' => $upload->getClientOriginalName(),
            ])->save();

            return;
        }

        $font->files()->create([
            'weight' => $weight,
            'style' => $style,
            'path' => 'brand-fonts/'.$stored,
            'original_name' => $upload->getClientOriginalName(),
        ]);
    }

    protected function deleteFontFile(BrandFontFile $file): void
    {
        $path = $file->absolutePath();
        if (is_file($path) && str_starts_with(realpath($path) ?: '', realpath(storage_path('app/brand-fonts')) ?: 'brand-fonts')) {
            File::delete($path);
        }
    }

    protected function logoDirectory(): string
    {
        $directory = public_path('images/brand-logos');
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        return 'images/brand-logos';
    }

    protected function deleteLogoFile(string $path): void
    {
        if (! str_starts_with($path, 'images/brand-logos/')) {
            return;
        }

        $file = public_path($path);
        if (is_file($file)) {
            File::delete($file);
        }
    }
}
