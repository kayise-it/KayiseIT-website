<?php

namespace App\Http\Controllers;

use App\Helpers\ImageOptimizer;
use App\Models\Occupations;
use App\Models\SiteSetting;
use App\Models\Specializations;
use App\Models\CareerSteps;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class OccupationsController extends Controller
{

    public function occupations()
    {
        $occupations = Occupations::all();
        return view('/admin/dashboard/careermapping_dashboard', compact('occupations'));
    }

    public function addoccupations()
    {
        return view('admin/addoccupations');
    }

    public function addoccupation(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:5048',
            'occupation_banner' => 'required|image|mimes:jpeg,png,jpg,gif|max:5048',
            'occupation_name' => 'required|string|max:255',
        ]);

        $logo = ImageOptimizer::optimizeToPublic($request->file('image'), 'images/occupations_logo', [
            'profile' => 'logo',
            'filename' => $request->occupation_name,
            'error_field' => 'image',
        ]);
        $banner = ImageOptimizer::optimizeToPublic($request->file('occupation_banner'), 'images/banner', [
            'profile' => 'hero',
            'filename' => $request->occupation_name,
            'error_field' => 'occupation_banner',
        ]);

        $newImageName = $logo->filename;
        $newBannerName = $banner->filename;


        // Code to safe to database
        $occupation = new Occupations();
        $occupation->image = $newImageName;
        $occupation->occupation_banner = $newBannerName;
        $occupation->occupation_name = $request->occupation_name;
        $occupation->slug = Str::slug($request->occupation_name);
        $occupation->is_published = true;
        $occupation->u_id = auth()->user()->id;
        //Save to database
        $occupation->save();
        return redirect()->route('admin.dashboard.careermapping_dashboard')->with('success', 'Occupation added successfully');
    }

    public function showoccupations()
    {
        abort_unless(SiteSetting::careerMappingVisible(), 404);

        $occupations = Occupations::published()
            ->orderBy('display_order')
            ->orderBy('occupation_name')
            ->get();

        return view('career-mapping', compact('occupations'));
    }

    public function showCareerBySlug(string $slug)
    {
        abort_unless(SiteSetting::careerMappingVisible(), 404);

        $occupations = Occupations::published()
            ->where('slug', $slug)
            ->with(['specializations.careerSteps.modules'])
            ->firstOrFail();

        $specializations = $occupations->specializations;
        $careerStepsArray = [];

        foreach ($specializations as $specialization) {
            $careerStepsArray[$specialization->spec_id] = $specialization->careerSteps;
        }

        return view('viewoccupations', compact('occupations', 'specializations', 'careerStepsArray'));
    }

    public function redirectLegacyOccupation($occup_id)
    {
        abort_unless(SiteSetting::careerMappingVisible(), 404);

        $occupation = Occupations::findOrFail($occup_id);

        if ($occupation->slug) {
            return redirect()->route('careers.show', ['slug' => $occupation->slug], 301);
        }

        return redirect()->route('career-mapping');
    }

    public function toggleFrontend()
    {
        $settings = SiteSetting::current();
        $settings->show_career_mapping = ! (bool) $settings->show_career_mapping;
        $settings->save();

        Cache::forget('sitemap.xml');

        return response()->json([
            'success' => true,
            'show_career_mapping' => (bool) $settings->show_career_mapping,
            'message' => $settings->show_career_mapping
                ? 'Career Mapping will be shown on the website'
                : 'Career Mapping will be hidden on the website',
        ]);
    }

    public function showviewoccupations(Request $request, $occup_id)
    {
        return $this->redirectLegacyOccupation($occup_id);
    }


    public function showadmin_viewoccupations(Request $request, $occup_id)
    {
        $occupations = Occupations::findOrFail($occup_id);
        $specializations = Specializations::where('occup_id', $occupations->occup_id)->get();
        $storedOptions = unserialize($request->session()->get('key'));

        return view('admin.admin_viewoccupations', compact('occupations', 'specializations'));
    }

    public function updateOccupation(Request $request, $occup_id)
    {
        $request->validate([
            'occupation_name' => 'required|string|max:255',
            'specializations' => 'required|array',
            'specializations.*.specialization_name' => 'required|string|max:255',
            'occup_id' => 'required|exists:occupations,id',
        ]);

        $occupation = Occupations::findOrFail($occup_id);
        $occupation->occupation_name = $request->input('occupation_name');
        $occupation->save();

        $specializations = $request->input('specializations');
        foreach ($specializations as $spec_id => $SpecializationData) {
            $specialization = Specializations::findOrFail($spec_id);
            $specialization->specialization_name = $SpecializationData['specialization_name'];
            $specialization->save();
        }
        return redirect()->back()->with('success', 'Occupation updated successfully.');
    }

    public function delete($occup_id)
    {
        $occupation = Occupations::find($occup_id);

        //Checks if Occupations Exists
        if (!$occupation) {
            return redirect()->back()->withErrors('Occupation not found.');
        }

        $occupation->delete();
        return redirect()->back()->with('success', 'Occupation deleted successfully.');
    }
}
