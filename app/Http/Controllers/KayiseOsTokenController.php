<?php

namespace App\Http\Controllers;

use App\Services\KayiseOsApiClientService;
use Illuminate\Http\Request;

class KayiseOsTokenController extends Controller
{
    public function store(Request $request, KayiseOsApiClientService $osApi)
    {
        $user = auth()->user();
        if (! $user || ! $user->hasStaffPermission('site-settings.manage')) {
            abort(403);
        }

        $validated = $request->validate([
            'label' => 'nullable|string|max:60',
            'revoke_others' => 'nullable|boolean',
        ]);

        $newToken = $osApi->createToken(
            $validated['label'] ?? null,
            $request->boolean('revoke_others', true)
        );

        return redirect()
            ->route('dashboard.settings')
            ->with('success', 'KAYISE OS API token created. Copy it now — it will not be shown again.')
            ->with('os_api_token_plain', $newToken->plainTextToken);
    }

    public function destroy(int $token, KayiseOsApiClientService $osApi)
    {
        $user = auth()->user();
        if (! $user || ! $user->hasStaffPermission('site-settings.manage')) {
            abort(403);
        }

        if (! $osApi->revokeToken($token)) {
            return redirect()
                ->route('dashboard.settings')
                ->with('error', 'That OS token was not found.');
        }

        return redirect()
            ->route('dashboard.settings')
            ->with('success', 'KAYISE OS API token revoked.');
    }
}
