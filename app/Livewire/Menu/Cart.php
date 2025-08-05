<?php

namespace App\Livewire\Menu;

use App\Models\Cart as ModelsCart;
use App\Models\Size;
use Livewire\Component;

class Cart extends Component
{
    public ModelsCart $cart;
    public Size $size;

    public float $price = 0;
    public float $total = 0;
    public int $quantity = 0;

    public bool $available;

    public function mount(ModelsCart $cart)
    {
        $this->cart = $cart;
        $product = $cart->product;
        $this->size = $product->sizes->firstWhere('size', $this->cart->size);
        $this->quantity = $cart->quantity;
        $this->price = $product->sizes->where('size', $cart->size)->first()->price;
        $this->total = $this->price * $this->quantity;
        $this->available = $product->sizes->where('size', $this->cart->size)->first()->unit > 0;
    }

    public function increaseQuantity()
    {
        if ($this->size && $this->quantity < $this->size->unit) {
            $this->quantity++;
            $this->cart->quantity = $this->quantity;
            $this->cart->save();

            $this->total = $this->price * $this->quantity;
        }
    }

    public function decreaseQuantity()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
            $this->cart->quantity = $this->quantity;
            $this->cart->save();

            $this->total = $this->price * $this->quantity;
        }
    }

    public function remove()
    {
        $this->cart->delete();

        $this->redirect('/carts', navigate: true);
    }

    public function checkout()
    {
        $this->dispatch('cartProduct', $this->cart);
    }

    public function render()
    {
        return view('livewire.menu.cart');
    }
}
