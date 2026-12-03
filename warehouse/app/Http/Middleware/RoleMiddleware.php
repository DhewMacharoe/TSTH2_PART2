<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming permintaan.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $permintaan, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            abort(403, 'Harap login terlebih dahulu.');
        }

        // Dukung penulisan 'role:a|b|c' maupun 'role:a,b,c'
        $allowedRoles = [];
        foreach ($roles as $role) {
            foreach (explode('|', $role) as $r) {
                $allowedRoles[] = trim($r);
            }
        }

        $user = auth()->user();
        $userRole = $user->role;
        $normalizedRoles = [$userRole];
        if ($userRole === 'web_admin') {
            $normalizedRoles[] = 'admin';
        } elseif ($userRole === 'admin') {
            $normalizedRoles[] = 'web_admin';
        }
        if ($userRole === 'karyawan') {
            $normalizedRoles[] = 'employee';
        } elseif ($userRole === 'employee') {
            $normalizedRoles[] = 'karyawan';
        }

        $hasAccess = count(array_intersect($normalizedRoles, $allowedRoles)) > 0;
        if (!$hasAccess && method_exists($user, 'hasAnyRole')) {
            try {
                $hasAccess = $user->hasAnyRole($allowedRoles);
            } catch (\Throwable $e) {
            }
        }

        if (!$hasAccess) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($permintaan);
    }
}
