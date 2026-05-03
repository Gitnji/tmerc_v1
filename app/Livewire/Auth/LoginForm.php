<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Login per Group E.1 + Group F.3.
 *
 *  - bcrypt hashing handled by User model's 'password' => 'hashed' cast
 *  - rate limit: 5 attempts / 5 min per (email + IP) — Group F.7
 *  - generic error message — never leak whether email exists (security)
 *  - role-aware redirect to dashboard
 */
#[Layout('layouts.app')]
#[Title('Sign in · TMERC')]
class LoginForm extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    protected function rules(): array
    {
        return [
            'email'    => ['required', 'email', 'max:160'],
            'password' => ['required', 'string', 'min:8'],
            'remember' => ['boolean'],
        ];
    }

    public function authenticate(): void
    {
        $this->validate();

        $key = 'login:'.Str::lower($this->email).'|'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'email' => "Too many attempts. Try again in {$seconds} seconds.",
            ]);
        }

        if (! Auth::attempt(
            ['email' => $this->email, 'password' => $this->password],
            $this->remember
        )) {
            RateLimiter::hit($key, 300); // 5-minute window
            throw ValidationException::withMessages([
                'email' => 'Invalid credentials.',
            ]);
        }

        // Re-check active status post-login. Belt + suspenders with EnsureUserActive.
        if (! Auth::user()->is_active) {
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();
            throw ValidationException::withMessages([
                'email' => 'Your account has been deactivated. Contact your administrator.',
            ]);
        }

        RateLimiter::clear($key);
        request()->session()->regenerate();

        $this->redirect(Auth::user()->dashboardRoute(), navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.login-form');
    }
}
