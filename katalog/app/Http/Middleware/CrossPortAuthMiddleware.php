<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class CrossPortAuthMiddleware
{
    public const SECRET = 'tsth2_shared_cross_port_secret_key_2024';
    public const COOKIE_NAME = 'tsth2_auth_token';
    public const SESSION_LIFETIME_SECONDS = 3600;
    public const SESSION_LIFETIME_MINUTES = 60;

    public static function makeToken(?string $email, ?string $role = null, ?int $userId = null, ?string $name = null, ?string $photo = null): string
    {
        $now = time();
        $payload = [
            'user_id' => $userId,
            'email'   => $email,
            'role'    => $role,
            'name'    => $name,
            'photo'   => $photo,
            'iat'     => $now,
            'exp'     => $now + self::SESSION_LIFETIME_SECONDS,
        ];
        $json = base64_encode(json_encode($payload));
        $sig  = hash_hmac('sha256', $json, self::SECRET);
        return $json . '.' . $sig;
    }

    public static function verifyToken(?string $token): ?array
    {
        if (!$token || !str_contains($token, '.')) {
            return null;
        }
        [$json, $sig] = explode('.', $token, 2);
        if (!hash_equals(hash_hmac('sha256', $json, self::SECRET), $sig)) {
            return null;
        }
        $data = json_decode(base64_decode($json), true);
        $now  = time();
        $exp  = (int) ($data['exp'] ?? 0);
        $iat  = (int) ($data['iat'] ?? 0);

        if (
            !is_array($data) ||
            $exp < $now ||
            ($exp - $now) > self::SESSION_LIFETIME_SECONDS ||
            ($iat > 0 && ($now - $iat) > self::SESSION_LIFETIME_SECONDS) ||
            (empty($data['user_id']) && empty($data['email']))
        ) {
            return null;
        }
        return $data;
    }

    public static function forgetAllCookies(Request $request): void
    {
        $host       = $request->getHost();
        $rootDomain = \App\Services\TsthUrl::cookieDomain();
        $domains    = [null, $host, '.' . ltrim($host, '.'), $rootDomain];
        $seen       = [];

        foreach ($domains as $domain) {
            $key = $domain ?? '__null__';
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            Cookie::queue(Cookie::forget(self::COOKIE_NAME, '/', $domain));
        }

        $recallerName = Auth::guard('web')->getRecallerName();
        if ($recallerName) {
            foreach (array_keys($seen) as $key) {
                $domain = $key === '__null__' ? null : $key;
                Cookie::queue(Cookie::forget($recallerName, '/', $domain));
            }
        }
    }

    public function handle(Request $request, Closure $next): Response
    {
        $isBackgroundPoll = $request->boolean('bg') || $request->header('X-Background-Poll') === '1';
        $isLogoutRoute    = $request->is('logout') || $request->is('admin/logout');

        $token   = $request->cookie(self::COOKIE_NAME);
        $payload = !$isLogoutRoute ? self::verifyToken($token) : null;

        if ($payload) {
            $email = $payload['email'] ?? null;
            $user  = $email ? (\App\Models\User::where('email', $email)->first() ?: \App\Models\User::first()) : \App\Models\User::first();

            if ($user && !Auth::check()) {
                Auth::login($user, false);
            }
            if (!$request->session()->has('admin_authenticated')) {
                $request->session()->put('admin_authenticated', true);
                $request->session()->put('admin_user_id', $payload['user_id'] ?? $user?->id ?? 1);
            }
            if (!$request->session()->has('auth_last_activity_at')) {
                $request->session()->put('auth_last_activity_at', $isBackgroundPoll ? (int) ($payload['iat'] ?? time()) : time());
            }
            if ($email) {
                $request->session()->put('admin_user_email', $email);
            }
            if (!empty($payload['name'])) {
                $request->session()->put('admin_user_name', $payload['name']);
            }
            if (!empty($payload['role'])) {
                $request->session()->put('admin_user_role', $payload['role']);
            }
            if (array_key_exists('photo', $payload)) {
                $request->session()->put('admin_user_photo', $payload['photo']);
            }
        }

        $response = $next($request);

        if (!$isBackgroundPoll && !$isLogoutRoute && (Auth::check() || $request->session()->get('admin_authenticated'))) {
            $user   = Auth::user() ?: \App\Models\User::first();
            $email  = $request->session()->get('admin_user_email') ?: ($user?->email ?? 'admin@tsth2.id');
            $role   = $request->session()->get('admin_user_role') ?: ($user?->role ?? 'admin_katalog');
            $name   = $request->session()->get('admin_user_name') ?: ($user?->name ?? 'Admin Katalog');
            $photo  = $request->session()->get('admin_user_photo') ?: ($user?->profile_photo ?? null);
            $uid    = $request->session()->get('admin_user_id') ?: ($user?->id ?? 1);
            $newTok = self::makeToken($email, $role, (int) $uid, $name, $photo);
            $domain = \App\Services\TsthUrl::cookieDomain();
            Cookie::queue(self::COOKIE_NAME, $newTok, self::SESSION_LIFETIME_MINUTES, '/', $domain, $request->isSecure(), false);
        }

        return $response;
    }
}
