<?php

namespace App\Livewire\Menu;

use App\Models\Rating as ModelsRating;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;

class Rating extends Component
{
    public Transaction $transaction;

    public bool $hasRating;
    public int $rating;
    public string $comment;

    #[On('transactionData')]
    public function receiveProductData(Transaction $transaction)
    {
        $this->transaction = $transaction;
        $this->hasRating = $transaction->rating?->rating ? true : false;
        $this->rating = $transaction->rating?->rating ?? '0';
        $this->comment = $transaction->rating?->comment ?? '';
    }

    public function changeRating(int $rating)
    {
        $this->rating = $rating;
    }

    public function save()
    {
        $this->validate([
            'rating' => ['required', 'integer', Rule::in([1, 2, 3, 4, 5])],
            'comment' => ['string']
        ]);

        if ($this->hasRating) {
            $newRating = ModelsRating::where('transaction_id', $this->transaction->id)->first();
            $newRating->rating = $this->rating;
            $newRating->comment = $this->comment;
            $newRating->save();
        } else {
            ModelsRating::create([
                'transaction_id' => $this->transaction->id,
                'product_id' => $this->transaction->product->id,
                'customer_id' => Auth::guard('customer')->user()->id,
                'rating' => $this->rating,
                'comment' => $this->comment
            ]);
        }

        return redirect()->route('product', $this->transaction->product->id)->with('success', 'Your rating for ' . $this->transaction->product->name . ' has been submitted!');
    }

    public function render()
    {
        return view('livewire.menu.rating');
    }
}
