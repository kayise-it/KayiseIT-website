<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RequiresStaffPermission;
use App\Models\BrandBibleTile;
use App\Support\BrandKit;
use App\Support\StaffPermissionCatalog;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BrandBibleController extends Controller
{
    use RequiresStaffPermission;

    public function __construct()
    {
        $this->requireStaffPermission(['brand.read', 'brand.manage']);
    }

    public function index()
    {
        StaffPermissionCatalog::ensure();

        $tiles = BrandBibleTile::query()->orderBy('sort_order')->orderBy('id')->get();
        $canManage = (bool) auth()->user()?->hasStaffPermission('brand.manage');
        $requested = request('tile');
        $editing = null;

        if ($canManage && $requested && $requested !== 'new' && ctype_digit((string) $requested)) {
            $editing = $tiles->firstWhere('id', (int) $requested);
        }

        return view('admin.dashboard.brand.index', [
            'tiles' => $tiles,
            'canManage' => $canManage,
            'editing' => $editing,
            'showForm' => $canManage && ($requested === 'new' || $editing || session()->hasOldInput()),
            'kit' => BrandKit::snapshot(),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeManage();
        $data = $this->payload($request);

        $tile = BrandBibleTile::query()->create($data);
        $this->storeFiles($request, $tile);
        $tile->save();

        return redirect()
            ->route('dashboard.brand')
            ->with('success', 'Tile added.');
    }

    public function update(Request $request, BrandBibleTile $tile)
    {
        $this->authorizeManage();
        $data = $this->payload($request, $tile);

        if ($request->boolean('remove_image')) {
            $this->deleteImage($tile);
            $data['image_path'] = null;
        }

        if ($request->boolean('remove_download')) {
            $this->deleteDownload($tile);
            $data['download_path'] = null;
            $data['download_label'] = null;
        }

        $tile->fill($data);
        $this->storeFiles($request, $tile);
        $tile->save();

        return redirect()
            ->route('dashboard.brand')
            ->with('success', 'Tile saved.');
    }

    public function destroy(BrandBibleTile $tile)
    {
        $this->authorizeManage();
        $tile->forgetOwnedFiles();
        $tile->delete();

        return redirect()
            ->route('dashboard.brand')
            ->with('success', 'Tile removed.');
    }

    public function file(BrandBibleTile $tile)
    {
        abort_if(! $tile->download_path || str_starts_with($tile->download_path, 'builtin:'), 404);

        $path = storage_path('app/'.$tile->download_path);
        abort_unless(is_file($path), 404);

        return response()->download($path, basename($path));
    }

    public function letterhead()
    {
        $path = resource_path('letterhead/source/KIT_Template.dotx');
        abort_unless(is_file($path), 404);

        return response()->download($path, 'KIT_Template.dotx');
    }

    protected function authorizeManage(): void
    {
        abort_unless(auth()->user()?->hasStaffPermission('brand.manage'), 403);
    }

    /**
     * @return array<string, mixed>
     */
    protected function payload(Request $request, ?BrandBibleTile $tile = null): array
    {
        $data = $request->validate([
            'kicker' => 'nullable|string|max:80',
            'title' => 'required|string|max:160',
            'body' => 'nullable|string|max:5000',
            'swatch' => ['nullable', 'regex:/^#?[0-9A-Fa-f]{6}$/'],
            'size' => ['required', Rule::in(array_keys(BrandBibleTile::SIZES))],
            'sort_order' => 'required|integer|min:0|max:9999',
            'download_label' => 'nullable|string|max:80',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:10240',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp,doc,docx,dotx|max:10240',
        ]);

        $swatch = $data['swatch'] ?? null;
        if (is_string($swatch) && $swatch !== '') {
            $data['swatch'] = '#'.strtoupper(ltrim($swatch, '#'));
        } else {
            $data['swatch'] = null;
        }

        unset($data['image'], $data['attachment']);

        if ($tile && ! $request->boolean('remove_download') && blank($data['download_label'] ?? null)) {
            $data['download_label'] = $tile->download_label;
        }

        return $data;
    }

    protected function storeFiles(Request $request, BrandBibleTile $tile): void
    {
        if ($request->file('image')) {
            $this->deleteImage($tile);
            $tile->image_path = $this->storePublicImage($request->file('image'));
        }

        if ($request->file('attachment')) {
            $this->deleteDownload($tile);
            $stored = $this->storeAttachment($request->file('attachment'));
            $tile->download_path = $stored;
            if (! $tile->download_label) {
                $tile->download_label = 'Download';
            }
        }
    }

    protected function storePublicImage(UploadedFile $file): string
    {
        $dir = public_path('images/brand-bible');
        File::ensureDirectoryExists($dir);
        $name = Str::uuid()->toString().'.'.strtolower($file->getClientOriginalExtension() ?: 'png');
        $file->move($dir, $name);

        return 'images/brand-bible/'.$name;
    }

    protected function storeAttachment(UploadedFile $file): string
    {
        $dir = storage_path('app/brand-bible');
        File::ensureDirectoryExists($dir);
        $name = Str::uuid()->toString().'.'.strtolower($file->getClientOriginalExtension() ?: 'bin');
        $file->move($dir, $name);

        return 'brand-bible/'.$name;
    }

    protected function deleteImage(BrandBibleTile $tile): void
    {
        if ($tile->image_path && str_starts_with($tile->image_path, 'images/brand-bible/')) {
            $file = public_path($tile->image_path);
            if (is_file($file)) {
                File::delete($file);
            }
        }
    }

    protected function deleteDownload(BrandBibleTile $tile): void
    {
        if ($tile->download_path && ! str_starts_with($tile->download_path, 'builtin:')) {
            $file = storage_path('app/'.$tile->download_path);
            if (is_file($file)) {
                File::delete($file);
            }
        }
    }
}
