<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'These credentials do not match our records.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('vehicle-scans.index'));
    }

    public function demoLogin(Request $request): RedirectResponse
    {
        abort_unless(config('app.demo_login_enabled', true), 404);

        // Log in as the first allow-listed user so reviewers can try the
        // app without needing real credentials. See AllowedUsersSeeder.
        $demoUser = User::where('is_allowed', true)->oldest('id')->first();

        if (! $demoUser) {
            return back()->withErrors(['email' => 'Demo login is not available right now.']);
        }

        Auth::login($demoUser);
        $request->session()->regenerate();

        return redirect()->intended(route('vehicle-scans.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
