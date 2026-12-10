<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsCenter
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard('center');

        if (!$guard->check()) {
            return redirect()->guest(route('center.login'));
        }

        $user = $guard->user();

        abort_unless(
            $user instanceof User
                && $user->role === 'center'
                && $user->studyCenter?->is_portal_enabled,
            403
        );

        return $next($request);
    }
}
