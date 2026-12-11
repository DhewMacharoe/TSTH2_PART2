<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use App\Models\UserCredential;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'login'    => ['required_without:email', 'nullable', 'string'],
            'email'    => ['required_without:login', 'nullable', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    public function loginIdentifier(): string
    {
        return trim((string) ($this->input('login') ?: $this->input('email', '')));
    }

    /**
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $login    = $this->loginIdentifier();
        $password = (string) $this->input('password');
        $isEmail  = filter_var($login, FILTER_VALIDATE_EMAIL) !== false;
        $field    = $isEmail ? 'email' : 'username';

        $authenticated = Auth::attempt([
            $field     => $login,
            'password' => $password,
        ], $this->boolean('remember'));

        // Fallback lookup via tabel user_credentials (mendukung akun multi-email/username dari Logbook Hub)
        if (!$authenticated) {
            try {
                $userCredential = UserCredential::where($field, $login)
                    ->orWhere('username', $login)
                    ->orWhere('email', $login)
                    ->first();

                if ($userCredential && $userCredential->user_id) {
                    $targetUser = User::find($userCredential->user_id);
                    if ($targetUser && Hash::check($password, $targetUser->password)) {
                        Auth::login($targetUser, $this->boolean('remember'));
                        $authenticated = true;
                    }
                }
            } catch (\Throwable $e) {
                // Abaikan jika tabel user_credentials belum tersedia di environment lokal
            }
        }

        if (!$authenticated) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'login' => 'Email/username atau kata sandi tidak sesuai.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'login' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->loginIdentifier()) . '|' . $this->ip());
    }
}
