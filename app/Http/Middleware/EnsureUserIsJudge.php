<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsJudge
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('web')->check()) {
            return redirect()->route('admin.login');
        }

        $user = Auth::guard('web')->user();

        if (!$user || !method_exists($user, 'isJudge') || !$user->isJudge()) {
            if ($user && method_exists($user, 'isAdmin') && $user->isAdmin()) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Halaman tersebut dikhususkan untuk akun Dewan Juri.');
            }

            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
