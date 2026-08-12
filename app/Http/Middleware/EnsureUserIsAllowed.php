<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAllowed
{
    /**
     * Blocks access for authenticated users whose account has not been
     * marked is_allowed = true. This is what makes the app
     * "only selected users can see and upload" instead of open to
     * anyone who happens to register or click demo login repeatedly
     * under different emails.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (! $user || ! $user->is_allowed) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Your account is not authorized to access this app.']);
        }

        return $next($request);
    }
}
