<?php

namespace App\Livewire\Menu;

use App\Models\Cart;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class Payment extends Component
{
    use WithFileUploads;

    public Cart|null $cart = null;

    public float $total = 0;
    public bool $available = false;

    #[Validate('required|image|max:2048')]
    public $nota;
    public $oldNota;

    #[On('cartProduct')]
    public function receiveCartProductData(Cart $cart)
    {
        $this->cart = $cart;
        $price = $this->cart->product->sizes->where('size', $cart->size)->first()->price;
        $this->available = $this->cart->product->sizes->where('size', $cart->size)->first()->unit >= $cart->quantity;
        $this->total = $price * $this->cart->quantity;
    }

    public function close()
    {
        if ($this->nota) {
            $this->nota->delete();
        }
        
        $this->reset(['cart', 'total', 'nota']);
    }

    public function updatedNota($value)
    {
        if ($this->oldNota) {
            $this->oldNota->delete();
        }

        $this->oldNota = $this->nota;
    }

    public function sendPayment()
    {
        $path = $this->nota->store('notas', 'public');
        $this->nota->delete();

        $stock = $this->cart->product->sizes->where('size', $this->cart->size)->first();
        $stock->unit -= $this->cart->quantity;
        $stock->save();

        Transaction::create([
            'customer_id' => Auth::guard('customer')->user()->id,
            'product_id' => $this->cart->product->id,
            'price' => $stock->price,
            'size' => $this->cart->size,
            'quantity' => $this->cart->quantity,
            'total' => $this->total,
            'status' => 'paid',
            'method' => 'credit',
            'nota' => $path
        ]);

        $name = $this->cart->product->name;
        $this->cart->delete();

        return redirect()->route('transactions')->with('success', 'Your payment for ' . $name . ' has been processed successfully! Please wait for further information.');
    }

    public function render()
    {
        return view('livewire.menu.payment');
    }
}
