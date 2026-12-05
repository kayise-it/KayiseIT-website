<?php

namespace App\Http\Controllers;

use App\Helpers\ImageOptimizer;
use App\Models\Blog;
use App\Models\Carousel;
use App\Support\SiteMediaLibrary;
use App\Support\SlideTemplates;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\Concerns\RequiresStaffPermission;

class CarouselController extends Controller
{
    use RequiresStaffPermission;

    public function __construct()
    {
        $this->requireStaffPermission(['carousel.manage']);
    }

    public function index()
    {
        $carousels = Carousel::query()
            ->attentionFirst()
            ->latest()
            ->paginate(10);
        $expiredCount = Carousel::query()->expired()->count();
        $reviewDueCount = Carousel::query()->reviewDue()->count();
        $isAdmin = true;

        return view('admin/dashboard/carousel/index', compact('carousels', 'isAdmin', 'expiredCount', 'reviewDueCount'));
    }

    public function media(Request $request)
    {
        $source = (string) $request->query('source', 'all');

        return response()->json([
            'images' => app(SiteMediaLibrary::class)->list(
                $request->query('q'),
                $source,
            ),
        ]);
    }

    public function create()
    {
        $isAdmin = true;
        $blogs = $this->blogOptions();
        $templates = SlideTemplates::all();

        return view('admin/dashboard/carousel/create', compact('isAdmin', 'blogs', 'templates'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $this->validatedSlide($request, true);

            $carousel = new Carousel();
            $this->fillSlide($carousel, $validated, $request);
            $carousel->user_id = Auth::id();
            $carousel->save();

            if ($request->ajax()) {
                return response()->json(['message' => 'Slide created successfully.']);
            }

            return redirect()
                ->route('admin.dashboard.carousel')
                ->with('success', 'Slide created successfully.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function show($id)
    {
        $carousel = Carousel::findOrFail($id);
        $isAdmin = true;

        return view('admin/dashboard/carousel/show', compact('carousel', 'isAdmin'));
    }

    public function edit($id)
    {
        $carousel = Carousel::findOrFail($id);
        $isAdmin = true;
        $blogs = $this->blogOptions();
        $templates = SlideTemplates::all();

        return view('admin/dashboard/carousel/edit', compact('carousel', 'isAdmin', 'blogs', 'templates'));
    }

    public function update(Request $request, $id)
    {
        try {
            $carousel = Carousel::findOrFail($id);
            $validated = $this->validatedSlide($request, false);
            $this->fillSlide($carousel, $validated, $request);
            $carousel->user_id = Auth::id();
            $carousel->save();

            return redirect()
                ->route('admin.dashboard.carousel')
                ->with('success', 'Slide updated successfully.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function confirmReview($id)
    {
        $carousel = Carousel::findOrFail($id);
        $carousel->review_at = now()->addDays(Carousel::REVIEW_AFTER_DAYS)->startOfDay();
        $carousel->save();

        return redirect()
            ->route('admin.dashboard.carousel')
            ->with('success', 'Marked as still good. We will ask again in '.Carousel::REVIEW_AFTER_DAYS.' days.');
    }

    public function destroy(Request $request, $id)
    {
        try {
            $carousel = Carousel::findOrFail($id);

            if ($carousel->image && Storage::disk('public')->exists(ltrim($carousel->image, '/'))) {
                Storage::disk('public')->delete(ltrim($carousel->image, '/'));
            }

            $carousel->delete();

            if ($request->ajax()) {
                return response()->json(['message' => 'Slide deleted successfully.']);
            }

            return redirect()->route('admin.dashboard.carousel')->with('success', 'Slide deleted successfully.');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['message' => 'Slide not found.'], 404);
            }

            return redirect()->route('admin.dashboard.carousel')->with('error', 'Slide not found.');
        }
    }

    protected function blogOptions()
    {
        try {
            return Blog::query()
                ->select('id', 'title', 'created_at')
                ->orderByDesc('created_at')
                ->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    protected function validatedSlide(Request $request, bool $isCreate): array
    {
        $template = $request->input('template', SlideTemplates::CLASSIC);
        $copyRequired = $template === SlideTemplates::CLASSIC;

        return $request->validate([
            'template' => ['required', Rule::in(SlideTemplates::keys())],
            'head_title' => ['required', 'string', 'max:255'],
            'middletxt' => [$copyRequired ? 'required' : 'nullable', 'string', 'max:255'],
            'btmtxt' => [$copyRequired ? 'required' : 'nullable', 'string', 'max:255'],
            'profile_picture' => [
                Rule::requiredIf(fn () => $isCreate && ! filled($request->input('existing_image'))),
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:8192',
            ],
            'existing_image' => ['nullable', 'string', 'max:255'],
            'link_type' => ['required', Rule::in(['none', 'services', 'blog', 'custom'])],
            'blog_id' => ['nullable', 'required_if:link_type,blog', 'exists:blogs,id'],
            'cta_url' => [
                'nullable',
                'required_if:link_type,custom',
                'string',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! Carousel::isSafeCustomUrl(is_string($value) ? $value : null)) {
                        $fail('Enter a full web address, or a path on this site such as /gallery.');
                    }
                },
            ],
            'cta_label' => ['nullable', 'string', 'max:80'],
            'lifetime' => ['required', Rule::in(['evergreen', 'timed'])],
            'ends_at' => ['nullable', 'required_if:lifetime,timed', 'date'],
            'review_at' => ['nullable', 'date'],
        ], [
            'head_title.required' => 'Give this slide a name. It is used in the dashboard and as the image label.',
            'profile_picture.required' => 'Upload a slide image, or choose one from the media library.',
            'blog_id.required_if' => 'Choose the blog post this slide should open.',
            'cta_url.required_if' => 'Enter the URL this slide should open.',
            'middletxt.required' => 'Classic slides need a headline.',
            'btmtxt.required' => 'Classic slides need a supporting line.',
            'ends_at.required_if' => 'Timed slides need the last day they should stay on the homepage.',
        ]);
    }

    protected function fillSlide(Carousel $carousel, array $validated, Request $request): void
    {
        $carousel->template = $validated['template'];
        $carousel->title = $validated['head_title'];
        $carousel->middletxt = $validated['middletxt'] ?? null;
        $carousel->btmtxt = $validated['btmtxt'] ?? null;
        $carousel->link_type = $validated['link_type'];
        $carousel->cta_label = $validated['cta_label'] ?? null;
        $carousel->blog_id = $validated['link_type'] === 'blog' ? ($validated['blog_id'] ?? null) : null;
        $carousel->cta_url = $validated['link_type'] === 'custom' ? ($validated['cta_url'] ?? null) : null;

        if ($validated['lifetime'] === 'timed') {
            $carousel->ends_at = Carbon::parse($validated['ends_at'])->endOfDay();
            $carousel->review_at = null;
        } else {
            $carousel->ends_at = null;
            $carousel->review_at = filled($validated['review_at'] ?? null)
                ? Carbon::parse($validated['review_at'])->startOfDay()
                : now()->addDays(Carousel::REVIEW_AFTER_DAYS)->startOfDay();
        }

        if ($request->hasFile('profile_picture') && $request->file('profile_picture')->isValid()) {
            $file = $request->file('profile_picture');
            $result = ImageOptimizer::optimizeToPublic($file, 'images/carousel', [
                'profile' => 'hero',
                'filename' => Str::uuid()->toString(),
                'error_field' => 'profile_picture',
            ]);

            $carousel->image = '/images/carousel/'.$result->filename;

            return;
        }

        $picked = app(SiteMediaLibrary::class)->accept($request->input('existing_image'));
        if ($picked !== null) {
            $carousel->image = $picked;
        }
    }
}
