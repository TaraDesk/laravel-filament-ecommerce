<?php

namespace App\Livewire\Customer;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Wishlists extends Component
{
    public Collection $products;

    public function mount()
    {
        $this->products = Auth::guard('customer')->user()->wishlists;
        $this->products->load(['ratings', 'sizes', 'category', 'completedTransactions', 'wishlists']);
    }

    public function render()
    {
        return view('livewire.customer.wishlists');
    }
}
