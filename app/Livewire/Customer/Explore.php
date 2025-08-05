<?php

namespace App\Livewire\Customer;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class Explore extends Component
{
    public Collection $products;

    public function mount()
    {
        $this->products = Product::with(['ratings', 'sizes', 'category', 'completedTransactions', 'wishlists'])
            ->orderBy('name', 'asc')
            ->get();
    }

    public function render()
    {
        return view('livewire.customer.explore');
    }
}
