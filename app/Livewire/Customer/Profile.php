<?php

namespace App\Livewire\Customer;

use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithFileUploads;

class Profile extends Component
{
    use WithFileUploads;

    public Customer $user;

    public string $name;
    public string $email;
    public string|null $phone;
    public string|null $address;

    public string $current_password;
    public string $password;
    public string $password_confirmation;

    public $avatar;

    public function mount()
    {
        $this->user = Auth::guard('customer')->user();

        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->phone = $this->user->phone ?? '';
        $this->address = $this->user->address ?? '';
    }

    public function updatedAvatar()
    {
        $this->validate([
            'avatar' => ['image', 'max:2048']
        ]);

        $path = $this->avatar->store('avatar', 'public');
        $this->user->avatar = $path;
        $this->user->save();
        $this->avatar->delete();
    }

    public function removeAvatar()
    {
        $this->user->avatar = null;
        $this->user->save();
    }

    public function update()
    {
        $this->validate([
            'name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:customers,email,' . $this->user->id . ',id'],
            'phone' => ['required', 'string', 'unique:customers,phone,' . $this->user->id . ',id'],
            'address' => ['required', 'string', 'min:20']
        ]);

        $this->user->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address
        ]);

        return redirect()->route('profile')->with('success', 'Profile updated successfully.');
    }

    public function changePassword()
    {
        $this->validate([
            'current_password' => ['required', 'string', Password::min(8)->numbers()],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->numbers()],
            'password_confirmation' => ['string', 'required_with:password', 'same:password']
        ]);

        if (Hash::check($this->current_password, Auth::guard('customer')->user()->password)) {
            $this->user->password = $this->password;
            $this->user->save();

            request()->session()->invalidate();
            Auth::guard('customer')->login($this->user);
            request()->session()->regenerate();

            return redirect()->route('profile')->with('success', 'Change password successfully.');            
        } else {
            throw ValidationException::withMessages([
                'current_password' => 'Your current password is incorrect.',
            ]);
        }
    }

    public function delete()
    {
        Auth::guard('customer')->logout();

        $this->user->delete();
        
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Your account has been deleted.');
    }

    public function render()
    {
        return view('livewire.customer.profile');
    }
}
