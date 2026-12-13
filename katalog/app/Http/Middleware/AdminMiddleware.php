<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $now = time();
        $isBackgroundPoll = $request->boolean('bg') || $request->header('X-Background-Poll') === '1';
        $hasSessionAuth = (bool) $request->session()->get('admin_authenticated', false) || Auth::check();

        // 0. Enforce batas waktu sesi idle 1 jam (3600 detik) untuk admin katalog
        if ($hasSessionAuth) {
            $lastActivity = (int) $request->session()->get('auth_last_activity_at', 0);
            if ($lastActivity > 0 && ($now - $lastActivity) >= CrossPortAuthMiddleware::SESSION_LIFETIME_SECONDS) {
                $recallerName = Auth::guard('web')->getRecallerName();

                $request->session()->forget([
                    'admin_authenticated',
                    'admin_user_id',
                    'admin_user_email',
                    'admin_user_name',
                    'admin_user_role',
                    'admin_user_photo',
                    'auth_last_activity_at',
                ]);
                if (Auth::check()) {
                    Auth::guard('web')->logout();
                }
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
                        'redirect'        => route('admin.login'),
                    ], 401);
                }

                return redirect()->guest(route('admin.login'))->with(
                    'info',
                    'Sesi Anda telah berakhir karena tidak ada aktivitas selama 1 jam. Silakan login kembali.'
                );
            }
        }

        // 1. Cek sesi lokal katalog
        if ((bool) $request->session()->get('admin_authenticated', false)) {
            if (!$isBackgroundPoll) {
                $request->session()->put('auth_last_activity_at', $now);
            }
            return $next($request);
        }

        // 2. Cek cookie lintas port (tsth2_auth_token)
        $token = $request->cookie(CrossPortAuthMiddleware::COOKIE_NAME);
        $payload = CrossPortAuthMiddleware::verifyToken($token);
        if ($payload) {
            $user = \App\Models\User::where('email', $payload['email'])->first() ?: \App\Models\User::first();
            if ($user) {
                if (!Auth::check()) {
                    Auth::login($user, true);
                }
                $request->session()->put('admin_authenticated', true);
                $request->session()->put('admin_user_id', $user->id);
                if (!$isBackgroundPoll) {
                    $request->session()->put('auth_last_activity_at', $now);
                }
                return $next($request);
            }
        }

        // 3. Cek Auth lokal
        if (Auth::check()) {
            $user = Auth::user();
            $request->session()->put('admin_authenticated', true);
            $request->session()->put('admin_user_id', $user->id);
            if (!$isBackgroundPoll) {
                $request->session()->put('auth_last_activity_at', $now);
            }
            return $next($request);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message'         => 'Sesi tidak ditemukan. Silakan login kembali.',
                'session_expired' => true,
                'redirect'        => route('admin.login'),
            ], 401);
        }

        return redirect()->guest(route('admin.login'));
    }
}
