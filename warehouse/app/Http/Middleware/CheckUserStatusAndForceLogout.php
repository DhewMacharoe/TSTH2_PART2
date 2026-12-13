<?php

namespace App\Http\Middleware;

use App\Services\TsthUrl;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class CheckUserStatusAndForceLogout
{
    /**
     * Batas sesi idle terpadu (1 jam / 3600 detik).
     * Polling latar belakang (X-Background-Poll / ?bg=1) TIDAK memperpanjang timer idle.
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
                Cookie::queue(Cookie::forget(CrossPortAuthMiddleware::COOKIE_NAME, '/', TsthUrl::cookieDomain()));
                if ($recallerName) {
                    Cookie::queue(Cookie::forget($recallerName));
                }

                $loginUrl = Route::has('login') ? route('login') : TsthUrl::pengunjung('/login');

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'message'         => 'Sesi Anda telah berakhir karena tidak ada aktivitas selama 1 jam.',
                        'session_expired' => true,
                        'redirect'        => $loginUrl,
                    ], 401);
                }

                return redirect()->to($loginUrl)->with(
                    'info',
                    'Sesi Anda telah berakhir karena tidak ada aktivitas selama 1 jam. Silakan login kembali.'
                );
            }

            if (!$isBackgroundPoll) {
                $request->session()->put('auth_last_activity_at', $now);
            }

            if (!empty($user->force_logout)) {
                try {
                    \App\Models\User::where('id', $user->id)->update(['force_logout' => false]);
                } catch (\Throwable $e) {
                }

                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                Cookie::queue(Cookie::forget(CrossPortAuthMiddleware::COOKIE_NAME, '/', null));
                Cookie::queue(Cookie::forget(CrossPortAuthMiddleware::COOKIE_NAME, '/', TsthUrl::cookieDomain()));

                $loginUrl = Route::has('login') ? route('login') : TsthUrl::pengunjung('/login');
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'message'         => 'Role atau akun Anda telah diperbarui. Silakan login kembali.',
                        'session_expired' => true,
                        'redirect'        => $loginUrl,
                    ], 401);
                }

                return redirect()->to($loginUrl)->with(
                    'info',
                    'Role atau akun Anda telah disetujui / diperbarui oleh Administrator. Silakan login kembali.'
                );
            }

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
