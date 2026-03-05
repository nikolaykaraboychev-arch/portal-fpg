<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Login extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;

    protected $rules = [
        'email' => 'required|string',
        'password' => 'required|min:8',
    ];

    protected function getRateLimitKey(): string
    {
        return 'login.' . sha1(request()->ip() . request()->userAgent());
    }

    public function login()
    {
        $this->validate();

        $key = $this->getRateLimitKey();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            $this->addError('email', "Твърде много опити. Опитайте след {$seconds} секунди.");
            return;
        }

        $user = User::findForLogin($this->email);
        
        $passwordHash = $user?->password ?? '$2y$12$dummyhashfordummyuser99999999999999999999999999';
        Hash::check($this->password, $passwordHash);

        if (!$user) {
            RateLimiter::hit($key, 300);
            $this->addError('email', 'Грешно потребителско име/имейл или парола.');
            return;
        }

        if (!$user->isActive()) {
            RateLimiter::hit($key, 300);
            $this->addError('email', 'Вашият акаунт е деактивиран.');
            return;
        }

        $credentials = $user->username === $this->email 
            ? ['username' => $this->email, 'password' => $this->password]
            : ['email' => $this->email, 'password' => $this->password];
        
        if (!Auth::attempt($credentials, $this->remember)) {
            RateLimiter::hit($key, 300);
            $this->addError('email', 'Грешно потребителско име/имейл или парола.');
            return;
        }

        RateLimiter::clear($key);
        session()->regenerate();
        
        return redirect()->intended('/');
    }

    public function render()
    {
        return view('livewire.auth.login')
            ->layout('layouts.guest');
    }
}