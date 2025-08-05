<?php

namespace App\Livewire\Customer;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Transactions extends Component
{
    public Collection $transactions;

    public function mount()
    {
        $this->transactions = Auth::guard('customer')->user()->transactions;
        $this->transactions->load(['customer', 'product', 'productLive', 'rating']);
    }

    public function render()
    {
        return view('livewire.customer.transactions');
    }
}
