<?php

namespace App\Livewire\Menu;

use App\Models\Product as ModelsProduct;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Product extends Component
{
    public ModelsProduct $product;
    public bool $available;
    public bool $wishlist;

    public function mount(ModelsProduct $product)
    {
        $this->product = $product;
        $this->available = $product->sizes->sum('unit') != 0;

        /** @var \App\Models\Customer $customer */
        $customer = Auth::guard('customer')->user();
        $this->wishlist = $customer->hasWishlist($product->id);
    }

    public function sendProductData()
    {
        if (Auth::guard('customer')->user()->phone && Auth::guard('customer')->user()->address) {
            $this->dispatch('productData', $this->product);
        } else {
            $this->dispatch('fillProfile');
        }
    }

    public function toggleWishlist()
    {
        /** @var \App\Models\Customer $customer */
        $customer = Auth::guard('customer')->user();
        $customer->toggleWishlist($this->product->id);
        $this->wishlist = $customer->hasWishlist($this->product->id);
    }

    public function render()
    {
        return view('livewire.menu.product');
    }
}
