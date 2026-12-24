<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $loginRoute = $request->is('admin', 'admin/*') ? 'admin.login' : 'login';

            return redirect()->route($loginRoute)
                ->withErrors(['email' => 'Your QuickMan account has been suspended. Please contact support.']);
        }

        return $next($request);
    }
}
