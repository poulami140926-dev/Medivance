<?php

namespace App\Http\Controllers\Center;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        $guard = Auth::guard('center');
        $user = $guard->user();

        if ($user instanceof User && $user->role === 'center' && $user->studyCenter?->is_portal_enabled) {
            return redirect()->route('center.dashboard');
        }

        return view('center.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('center')->attempt(
            [...$credentials, 'role' => 'center'],
            $request->boolean('remember')
        )) {
            $user = Auth::guard('center')->user();

            if (!$user instanceof User || !$user->studyCenter?->is_portal_enabled) {
                Auth::guard('center')->logout();
                $request->session()->regenerate();

                return back()
                    ->withErrors(['email' => 'These credentials do not match an enabled center account.'])
                    ->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->intended(route('center.dashboard'));
        }

        return back()
            ->withErrors(['email' => 'These credentials do not match an enabled center account.'])
            ->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('center')->logout();
        $request->session()->regenerate();

        return redirect()->route('center.login');
    }
}
