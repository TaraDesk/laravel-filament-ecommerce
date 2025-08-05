<?php

namespace App\Livewire\Menu;

use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class Required extends Component
{
    public bool $isOpen = false;
    public Customer $user;

    public string $phone;
    public string $address;

    #[On('fillProfile')]
    public function openRequiredMenu()
    {
        $this->user = Auth::guard('customer')->user();
        $this->isOpen = true;
    }

    public function save()
    {
        $this->validate([
            'phone' => ['required', 'unique:customers,phone'],
            'address' => ['required', 'string']
        ]);

        $this->user->update([
            'phone' => $this->phone,
            'address' => $this->address
        ]);

        return redirect()->route('home')->with('success', 'Profile updated successfully! Enjoy shopping.');
    }

    public function render()
    {
        return view('livewire.menu.required');
    }
}
