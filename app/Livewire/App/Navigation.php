<?php

namespace App\Livewire\App;

use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Navigation extends Component
{
    public Customer $customer;
    public Collection $messages;

    public string $query = '';

    public function search()
    {
        if ($this->query) {
            $this->redirectRoute('search', ['query' => $this->query], navigate: true);
        }
    }

    public function logout()
    {
        Auth::guard('customer')->logout();
        request()->session()->invalidate();
        request()->session()->regenerate();
        $this->redirectRoute('login', navigate: true);
    }

    public function mount()
    {
        $this->customer = Auth::guard('customer')->user();

        $startOfWeek = Carbon::now()->startOfWeek();
        $this->messages = $this->customer->messages()
            ->where('created_at', '>=', $startOfWeek)
            ->get();
    }


    public function render()
    {
        return view('livewire.app.navigation');
    }
}
