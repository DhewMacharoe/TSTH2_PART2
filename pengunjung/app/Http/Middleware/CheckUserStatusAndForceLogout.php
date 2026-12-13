<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class CheckUserStatusAndForceLogout
{
    /**
     * Handle an incoming request.
     *
     * 0. Batas waktu sesi idle 1 jam (3600 detik). Polling latar belakang (?bg=1 / X-Background-Poll)
     *    tidak memperpanjang timer idle.
     * 1. Deteksi apakah Admin meminta force_logout (saat akun diapprove atau role diubah).
     * 2. Deteksi apakah user berstatus 'pending'.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            $now = time();
            $isBackgroundPoll = $request->boolean('bg') || $request->header('X-Background-Poll') === '1';
            $lastActivity = (int) $request->session()->get('auth_last_activity_at', 0);

            if ($lastActivity > 0 && ($now - $lastActivity) >= CrossPortAuthMiddleware::SESSION_LIFETIME_SECONDS) {
                $recallerName = Auth::guard('web')->getRecallerName();

                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                Cookie::queue(Cookie::forget(CrossPortAuthMiddleware::COOKIE_NAME, '/', null));
                Cookie::queue(Cookie::forget(
                    CrossPortAuthMiddleware::COOKIE_NAME,
                    '/',
                    \App\Services\TsthUrl::cookieDomain()
                ));
                if ($recallerName) {
                    Cookie::queue(Cookie::forget($recallerName));
                }

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'message'         => 'Sesi Anda telah berakhir karena tidak ada aktivitas selama 1 jam.',
                        'session_expired' => true,
                        'redirect'        => route('login'),
                    ], 401);
                }

                return redirect()->route('login')->with(
                    'info',
                    'Sesi Anda telah berakhir karena tidak ada aktivitas selama 1 jam. Silakan login kembali.'
                );
            }

            if (!$isBackgroundPoll) {
                $request->session()->put('auth_last_activity_at', $now);
            }

            // 1. Trigger Force Logout jika ada flag force_logout
            if (!empty($user->force_logout)) {
                try {
                    \App\Models\User::where('id', $user->id)->update(['force_logout' => false]);
                } catch (\Throwable $e) {
                }

                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                Cookie::queue(Cookie::forget(CrossPortAuthMiddleware::COOKIE_NAME, '/', null));
                Cookie::queue(Cookie::forget(
                    CrossPortAuthMiddleware::COOKIE_NAME,
                    '/',
                    \App\Services\TsthUrl::cookieDomain()
                ));

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'message'         => 'Role atau akun Anda telah diperbarui oleh Administrator.',
                        'session_expired' => true,
                        'redirect'        => route('login'),
                    ], 401);
                }

                return redirect()->route('login')->with(
                    'info',
                    'Role atau akun Anda telah disetujui / diperbarui oleh Administrator. Silakan login kembali.'
                );
            }

            // 2. Akun masih Pending (jika method isPending ada)
            if (method_exists($user, 'isPending') && $user->isPending()) {
                if (!$request->routeIs('approval.pending') && !$request->routeIs('logout')) {
                    if (Route::has('approval.pending')) {
                        return redirect()->route('approval.pending');
                    }
                }
            }
        }

        return $next($request);
    }
}
