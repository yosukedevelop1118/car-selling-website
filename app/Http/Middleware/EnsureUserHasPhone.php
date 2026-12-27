<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasPhone
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && blank($request->user()->phone)) {
            return redirect()->route('profile.edit')
                ->with('error', 'Please add your phone number before adding a car');
        }

        return $next($request);
    }
}