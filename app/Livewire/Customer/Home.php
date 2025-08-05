<?php

namespace App\Livewire\Customer;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class Home extends Component
{    
    public Collection $products;
    public Collection $populars;

    public function mount()
    {
        $products = Product::latest()
            ->with(['ratings', 'sizes', 'category', 'completedTransactions', 'wishlists'])
            ->get();

        $this->products = $products->take(3);

        $this->populars = $products->sortByDesc(function ($product) {
            return $product->completedTransactions->count();
        })->take(4);
    }

    public function render()
    {
        return view('livewire.customer.home');
    }
}
