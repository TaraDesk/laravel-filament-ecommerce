<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Login extends Component
{
    public string $email;
    public string $password;
    public bool $remember = false;

    protected function rules() 
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function login()
    {
        $this->validate();

        if (Auth::guard('customer')->attempt($this->pull(['email', 'password']), $this->remember)) {
            request()->session()->regenerate();
            $this->reset();
            $this->redirectRoute('home');
        }

        throw ValidationException::withMessages([
            'email' => 'Your email or password is incorrect.',
            'password' => 'Your email or password is incorrect.',
        ]);
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
