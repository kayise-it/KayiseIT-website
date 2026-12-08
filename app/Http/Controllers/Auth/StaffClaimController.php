<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\StaffClaimRequest;
use Illuminate\Http\Request;

class StaffClaimController extends Controller
{
    public function create(Request $request)
    {
        if ($request->user()?->mustCreatePassword()) {
            return redirect()->route('password.setup');
        }

        return view('auth.staff-claim');
    }

    public function store(StaffClaimRequest $request)
    {
        $request->claim();

        $request->session()->regenerate();

        return redirect()->route('password.setup');
    }
}
