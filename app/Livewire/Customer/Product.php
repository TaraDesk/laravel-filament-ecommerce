<?php

namespace App\Livewire\Customer;

use App\Models\Cart;
use App\Models\Product as ModelsProduct;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Product extends Component
{
    public ModelsProduct $product;
    public Collection $comments;

    public float $price = 0;
    public float $total = 0;
    public int $quantity = 0;

    public string $size = '';

    public bool $wishlist;

    public function mount($id)
    {
        try {
            $this->product = ModelsProduct::with([
                'ratings' => function($q) {
                    $q->with(['customer', 'customerLive']);
                },
                'sizes',
                'category',
                'completedTransactions',
                'wishlists',
            ])->findOrFail($id);            

            $this->quantity = 1;
            $this->size = $this->product->sizes->where('unit', '>', 0)->first()->size;
            $this->price = $this->product->sizes->where('unit', '>', 0)->first()->price;
            $this->total = $this->price;
            $this->comments = $this->product->ratings;
        } catch (\Throwable $th) {
            $this->redirect('/home', navigate: true);
        }

        /** @var \App\Models\Customer $customer */
        $customer = Auth::guard('customer')->user();
        $this->wishlist = $customer->hasWishlist($this->product->id);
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
        if (Auth::guard('customer')->user()->phone && Auth::guard('customer')->user()->address) {
            Cart::create([
                'customer_id' => Auth::guard('customer')->user()->id,
                'product_id' => $this->product->id,
                'quantity' => $this->quantity,
                'size' => $this->size,
            ]);
    
            return redirect()->route('carts')->with('success', $this->product->name . ' has been added to your cart!');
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

    public function deleteComment(int $id)
    {
        if (Auth::guard('customer')->user()->is_admin) {
            $this->product->ratings->where('id', $id)->first()->delete();
            $this->redirectRoute('product', $this->product->id);
        }
    }

    public function render()
    {
        return view('livewire.customer.product');
    }
}
