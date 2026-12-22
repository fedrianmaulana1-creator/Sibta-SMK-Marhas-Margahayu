<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $loginInput = $this->input('email');
        $password = $this->input('password');
        $targetRole = $this->input('role') 
            ?? $this->query('role') 
            ?? (str_contains(url()->previous(), 'admin') ? 'admin' : (str_contains(url()->previous(), 'role=guru') ? 'guru' : 'siswa'));

        $user = User::where('email', $loginInput)
            ->orWhere('nis_nip', $loginInput)
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            RateLimiter::hit($this->throttleKey());

            $failedLabel = match ($targetRole) {
                'admin' => 'NIK / Email',
                'guru'  => 'NIP / Email',
                'siswa' => 'NIS / Email',
                default => 'NIK / NIP / NIS / Email',
            };

            throw ValidationException::withMessages([
                'email' => "{$failedLabel} atau password yang Anda masukkan salah.",
            ]);
        }

        if ($user->role !== $targetRole) {
            RateLimiter::hit($this->throttleKey());

            $errorMessage = match ($targetRole) {
                'admin' => 'Akun Anda tidak memiliki hak akses sebagai Administrator SIBTA.',
                'guru'  => 'Akun Anda bukan akun Guru. Silakan login melalui Portal yang sesuai.',
                'siswa' => 'Akun Anda bukan akun Siswa. Silakan login melalui Portal yang sesuai.',
                default => 'Akses login ditolak. Role akun tidak sesuai dengan portal ini.',
            };

            throw ValidationException::withMessages([
                'email' => $errorMessage,
            ]);
        }

        Auth::login($user, $this->boolean('remember'));

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->input('email')).'|'.$this->ip());
    }
}
