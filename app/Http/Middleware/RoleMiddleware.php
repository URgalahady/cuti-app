<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $userRole = strtolower(trim(Auth::user()->role ?? ''));
        $roles = array_map('trim', $roles);
        $roles = array_map('strtolower', $roles);

        if (! in_array($userRole, $roles)) {
            Log::info('RoleMiddleware deny', [
                'path' => $request->path(),
                'userRole' => $userRole,
                'allowedRoles' => $roles,
                'authCheck' => Auth::check(),
            ]);
            return redirect()->route('login')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
