<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class InitialPasswordController extends Controller
{
    public function create(Request $request)
    {
        if (! $request->user()->mustCreatePassword()) {
            return redirect()->route('dashboard');
        }

        return view('auth.create-password');
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if (! $user->mustCreatePassword()) {
            return redirect()->route('dashboard');
        }

        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'password_set_at' => now(),
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();
        $user->syncStaffClaimed();

        return redirect()->route('dashboard')->with('success', 'Your password is saved.');
    }
}
