<?php

namespace App\Livewire\Auth;

use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

class Register extends Component
{
    public string $name;
    public string $email;
    public string $password;
    public string $password_confirmation;

    protected function rules() 
    {
        return [
            'name' => ['required', 'string', 'min:8'],
            'email' => ['required', 'email', 'unique:customers'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->numbers()],
            'password_confirmation' => ['string', 'required_with:password', 'same:password']
        ];
    }

    public function save()
    {
        $this->validate();

        $customer = Customer::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'is_admin' => false
        ]);
        
        Auth::guard('customer')->login($customer);
        request()->session()->regenerate();

        return redirect()->route('home')->with('success', 'Account created successfully!');
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
