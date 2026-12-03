<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Get credentials for authentication using email or username.
     */
    public function credentials(): array
    {
        $login = (string) $this->input('login', $this->input('email', ''));
        $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        return [
            $fieldType => $login,
            'password' => $this->input('password'),
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     * Checks both users table and user_credentials table.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $login = (string) $this->input('login', $this->input('email', ''));
        $password = (string) $this->input('password');
        $isEmail = filter_var($login, FILTER_VALIDATE_EMAIL) !== false;

        $credentials = [
            $isEmail ? 'email' : 'username' => $login,
            'password' => $password,
        ];

        // 1. Coba autentikasi standar (email atau username langsung di users)
        $authenticated = Auth::attempt($credentials, $this->boolean('remember'));

        // 2. Jika belum berhasil, periksa apakah username/email terdaftar di tabel terpisah user_credentials
        if (!$authenticated) {
            $userCredential = \App\Models\UserCredential::where($isEmail ? 'email' : 'username', $login)->first();
            if ($userCredential && $userCredential->user_id) {
                $targetUser = \App\Models\User::find($userCredential->user_id);
                if ($targetUser && \Illuminate\Support\Facades\Hash::check($password, $targetUser->password)) {
                    Auth::login($targetUser, $this->boolean('remember'));
                    $authenticated = true;
                }
            }
        }

        if (! $authenticated) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'login' => 'Incorrect username or password.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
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

    /**
     * Prepare the data for validation.
     * Supports both 'login' and backward-compatible 'email' input names.
     */
    protected function prepareForValidation(): void
    {
        if (!$this->has('login') && $this->has('email')) {
            $this->merge([
                'login' => $this->input('email'),
            ]);
        }
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        $login = $this->string('login', $this->string('email', ''));
        return Str::transliterate(Str::lower($login).'|'.$this->ip());
    }
}
