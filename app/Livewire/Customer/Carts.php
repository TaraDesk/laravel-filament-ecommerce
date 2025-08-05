<?php

namespace App\Livewire\Customer;

use App\Models\Cart;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Carts extends Component
{
    public Collection $carts;

    public function mount()
    {
        $this->carts = Cart::latest()->with(['product', 'product.sizes', 'product.category'])
            ->where('customer_id', Auth::guard('customer')->user()->id)->get();
    }

    public function render()
    {
        return view('livewire.customer.carts');
    }
}
