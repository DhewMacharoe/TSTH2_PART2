<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Middleware\CrossPortAuthMiddleware;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\TsthUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();
        $request->session()->put('auth_last_activity_at', time());

        $user         = $request->user();
        $cookieDomain = TsthUrl::cookieDomain();
        $authCookie   = cookie(
            CrossPortAuthMiddleware::COOKIE_NAME,
            CrossPortAuthMiddleware::makeToken($user->email, $user->role ?? null, $user->id, $user->display_name ?? $user->name, $user->profile_photo ?? null),
            CrossPortAuthMiddleware::SESSION_LIFETIME_MINUTES,
            '/',
            $cookieDomain,
            $request->isSecure(),
            false
        );

        if ($user->isWebAdmin()) {
            return redirect()->route('sso.jump', ['portal' => 'pengunjung', 'target' => '/web-management/home'])->withCookie($authCookie);
        }

        if ($user->role === 'admin_katalog') {
            return redirect()->route('sso.jump', ['portal' => 'katalog', 'target' => '/admin/plants'])->withCookie($authCookie);
        }

        if ($user->isPicGudang() || $user->isPicLab()) {
            return redirect()->intended(route('dasbor'))->withCookie($authCookie);
        }

        if ($user->role === 'pimpinan') {
            return redirect()->intended(route('permintaan.index'))->withCookie($authCookie);
        }

        return redirect()->intended(route('gudang'))->withCookie($authCookie);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->forget('auth_last_activity_at');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        CrossPortAuthMiddleware::forgetAllCookies($request);

        return redirect()->route('login')->with('info', 'Anda telah berhasil keluar.');
    }
}
