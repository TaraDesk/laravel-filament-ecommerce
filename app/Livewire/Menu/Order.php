<?php

namespace App\Livewire\Menu;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class Order extends Component
{
    public Product|null $product = null;

    public float $price = 0;
    public float $total = 0;
    public int $quantity = 0;

    public string $size = '';

    #[On('productData')]
    public function receiveProductData(Product $product)
    {
        $this->product = $product;
        $this->quantity = 1;
        $this->size = $product->sizes->where('unit', '>', 0)->first()->size;
        $this->price = $product->sizes->where('unit', '>', 0)->first()->price;
        $this->total = $this->price;
    }

    public function increaseQuantity()
    {
        $sizeModel = $this->product->sizes->firstWhere('size', $this->size);

        if ($sizeModel && $this->quantity < $sizeModel->unit) {
            $this->quantity++;
        }

        $this->total = $sizeModel->price * $this->quantity;
    }

    public function decreaseQuantity()
    {
        $sizeModel = $this->product->sizes->firstWhere('size', $this->size);

        if ($this->quantity > 1) {
            $this->quantity--;
            $this->total = $sizeModel->price * $this->quantity;
        }
    }

    public function setSize(string $size)
    {
        $this->size = $size;
        $this->quantity = 1;
        $this->price = $this->product->sizes->where('size', $size)->first()->price;
        $this->total = $this->price;
    }

    public function addToCart()
    {
        Cart::create([
            'customer_id' => Auth::guard('customer')->user()->id,
            'product_id' => $this->product->id,
            'quantity' => $this->quantity,
            'size' => $this->size,
        ]);

        return redirect()->route('carts')->with('success', $this->product->name . ' has been added to your cart!');
    }

    public function close()
    {
        $this->reset(['product', 'quantity', 'size', 'total']);
    }

    public function render()
    {
        return view('livewire.menu.order');
    }
}
