<?php

namespace App\Http\Controllers;

use App\Support\KayiseitFile;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class KayiseitFileController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless(auth()->user()?->isSuperAdmin(), 403);

            return $next($request);
        });
    }

    public function edit()
    {
        return view('admin.dashboard.kayiseit.edit', [
            'form' => KayiseitFile::form(),
            'usingLiveFile' => \Illuminate\Support\Facades\Storage::disk('local')->exists(KayiseitFile::STORAGE_KEY),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'legal_name' => 'required|string|max:180',
            'trading_as' => 'nullable|string|max:120',
            'registration' => 'required|string|max:40',
            'registration_digits' => 'nullable|string|max:40',
            'income_tax' => 'nullable|string|max:40',
            'vat' => 'nullable|string|max:40',
            'sdl' => 'nullable|string|max:40',
            'sdl_levy' => 'nullable|string|max:40',
            'sic_code' => 'nullable|string|max:40',
            'paye' => 'nullable|string|max:40',
            'uif' => 'nullable|string|max:40',
            'bank_account_number' => 'nullable|string|max:40',
            'bank_branch_code' => 'nullable|string|max:20',
            'address_full' => 'required|string|max:500',
            'address_suite' => 'nullable|string|max:120',
            'address_building' => 'nullable|string|max:120',
            'address_street' => 'nullable|string|max:180',
            'address_city' => 'nullable|string|max:120',
            'address_postal_code' => 'nullable|string|max:20',
            'address_country' => 'nullable|string|max:80',
            'phone' => 'nullable|string|max:40',
            'email' => 'nullable|email|max:180',
            'website' => 'nullable|string|max:180',
            'website_url' => 'nullable|string|max:180',
            'directors' => 'nullable|string|max:1000',
            'signatory_name' => 'nullable|string|max:180',
            'signatory_capacity' => 'nullable|string|max:180',
            'summary' => 'nullable|string|max:20000',
            'services' => 'nullable|string|max:10000',
            'project_approach' => 'nullable|string|max:5000',
            'vision' => 'nullable|string|max:2000',
            'mission' => 'nullable|string|max:2000',
            'objectives' => 'nullable|string|max:5000',
            'principles' => 'nullable|string|max:5000',
            'ai_representation' => 'nullable|string|max:5000',
        ]);

        KayiseitFile::save(KayiseitFile::fromForm($validated));

        return redirect()->route('dashboard.kayiseit')
            ->with('success', 'KAYISEIT file saved. Only the superadmin can change this file.');
    }

    public function reset()
    {
        try {
            KayiseitFile::resetToSeed();
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'file' => 'Could not reset from the seed file: '.$e->getMessage(),
            ]);
        }

        return redirect()->route('dashboard.kayiseit')
            ->with('success', 'KAYISEIT file reset to the versioned seed.');
    }
}
