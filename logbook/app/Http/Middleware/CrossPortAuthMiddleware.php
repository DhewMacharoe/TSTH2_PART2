<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use App\Models\User;
use App\Models\UserCredential;
use Symfony\Component\HttpFoundation\Response;

class CrossPortAuthMiddleware
{
    public const SECRET = 'tsth2_shared_cross_port_secret_key_2024';
    public const COOKIE_NAME = 'tsth2_auth_token';
    public const SESSION_LIFETIME_SECONDS = 3600;
    public const SESSION_LIFETIME_MINUTES = 60;

    /**
     * Membuat token SSO dengan masa berlaku maksimal 1 jam.
     * user_id menjadi identitas utama agar akun tanpa email tetap bisa login.
     */
    public static function makeToken(
        ?string $email,
        ?string $role = null,
        ?int $userId = null,
        ?string $name = null,
        ?string $photo = null
    ): string {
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
        $sig = hash_hmac('sha256', $json, self::SECRET);

        return $json . '.' . $sig;
    }

    /**
     * Memverifikasi token SSO.
     */
    public static function verifyToken(?string $token): ?array
    {
        if (!$token || !str_contains($token, '.')) {
            return null;
        }

        [$json, $sig] = explode('.', $token, 2);

        if (!hash_equals(
            hash_hmac('sha256', $json, self::SECRET),
            $sig
        )) {
            return null;
        }

        $data = json_decode(base64_decode($json), true);
        $now = time();
        $exp = (int) ($data['exp'] ?? 0);
        $iat = (int) ($data['iat'] ?? 0);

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

        // 1. Autentikasi otomatis melalui cookie lintas portal.
        if (!$isLogoutRoute && !Auth::check()) {
            $token = $request->cookie(self::COOKIE_NAME);
            $payload = self::verifyToken($token);

            if ($payload) {
                $user = null;

                // Prioritaskan pencarian berdasarkan user_id.
                if (!empty($payload['user_id'])) {
                    $user = User::find($payload['user_id']);
                }

                // Kompatibilitas dengan token lama yang menggunakan email.
                if (!$user && !empty($payload['email'])) {
                    $email = $payload['email'];

                    $user = User::where('email', $email)->first();

                    if (!$user) {
                        $userCred = UserCredential::where('email', $email)
                            ->orWhere('username', $email)
                            ->first();

                        if ($userCred && $userCred->user_id) {
                            $user = User::find($userCred->user_id);
                        }
                    }
                }

                if ($user) {
                    Auth::login($user, false);
                    $request->session()->put('auth_last_activity_at', time());
                }
            }
        }

        $response = $next($request);

        // 2. Perbarui cookie SSO hanya pada aktivitas pengguna (bukan polling atau logout).
        if (!$isBackgroundPoll && !$isLogoutRoute && Auth::check()) {
            $user = Auth::user();

            $token = self::makeToken(
                $user->email,
                $user->role ?? null,
                $user->id,
                $user->display_name ?? $user->name,
                $user->profile_photo ?? null
            );

            $domain = \App\Services\TsthUrl::cookieDomain();

            Cookie::queue(
                self::COOKIE_NAME,
                $token,
                self::SESSION_LIFETIME_MINUTES,
                '/',
                $domain,
                $request->isSecure(),
                false
            );
        }

        return $response;
    }
}
