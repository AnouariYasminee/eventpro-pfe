<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; 

class EnsureProviderVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var \App\Models\User $user */
        $user    = Auth::user();
        $profile = $user->providerProfile;

        // Allow access to profile edit even if not verified
        if ($request->routeIs('provider.profile.*')) {
            return $next($request);
        }

        if (! $profile || $profile->status !== 'verified') {
            return redirect()->route('provider.pending')
                ->with('warning', 'Your account is pending admin verification.');
        }

        return $next($request);
    }
}