<?php

namespace App\Http\Middleware;

use App\Support\PhoneNumber;
use Closure;
use Illuminate\Http\Request;

/**
 * Joins a phone component's country code and number into the field the form already saves.
 */
class NormalizeInternationalPhones
{
    public function handle(Request $request, Closure $next)
    {
        $merged = [];

        foreach ($request->all() as $key => $value) {
            if (! is_string($key) || ! str_ends_with($key, '_dial_code')) {
                continue;
            }

            $base = substr($key, 0, -strlen('_dial_code'));
            if ($base === '' || ! $request->exists($base.'_number')) {
                continue;
            }

            $composed = PhoneNumber::compose(
                is_scalar($value) ? (string) $value : '',
                is_scalar($request->input($base.'_number')) ? (string) $request->input($base.'_number') : ''
            );

            $merged[$base] = $composed === '' ? null : $composed;
        }

        if ($merged !== []) {
            $request->merge($merged);
        }

        return $next($request);
    }
}
