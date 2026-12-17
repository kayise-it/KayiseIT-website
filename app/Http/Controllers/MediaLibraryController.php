<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RequiresStaffPermission;
use App\Support\MediaLibrary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class MediaLibraryController extends Controller
{
    use RequiresStaffPermission;

    public function __construct()
    {
        // Pickers (CTA, carousel, gallery editors) share the API; the Media page is media.manage only.
        $this->requireStaffPermission(
            ['media.manage', 'content.cta', 'gallery.manage', 'carousel.manage'],
            except: ['index']
        );
        $this->middleware(function ($request, $next) {
            $user = $request->user();
            if (! $user || ! $user->hasStaffPermission('media.manage')) {
                abort(403);
            }

            return $next($request);
        })->only('index');
    }

    public function index(): View
    {
        return view('admin.dashboard.media.index', [
            'media' => MediaLibrary::all(),
            'collections' => MediaLibrary::collectionOptions(),
        ]);
    }

    public function list(Request $request): JsonResponse
    {
        return response()->json([
            'images' => MediaLibrary::all(
                $request->query('collection'),
                $request->query('q')
            ),
            'collections' => MediaLibrary::collectionOptions(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:20'],
            'images.*' => ['required', 'file', 'max:10240', 'mimes:png,jpg,jpeg,webp,gif'],
            'collection' => ['nullable', 'string', 'in:uploads,cta'],
        ]);

        $collection = $data['collection'] ?? 'uploads';
        $stored = [];
        foreach ($request->file('images', []) as $file) {
            $stored[] = MediaLibrary::store($file, $collection);
        }

        return response()->json([
            'success' => true,
            'message' => count($stored) === 1 ? 'Media uploaded.' : count($stored).' files uploaded.',
            'images' => $stored,
            'library' => MediaLibrary::all($request->input('filter_collection'), $request->input('q')),
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $data = $request->validate([
            'path' => ['required', 'string', 'max:255'],
        ]);

        try {
            MediaLibrary::destroy($data['path']);
        } catch (InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Media removed.',
            'library' => MediaLibrary::all(
                $request->input('collection'),
                $request->input('q')
            ),
        ]);
    }
}
