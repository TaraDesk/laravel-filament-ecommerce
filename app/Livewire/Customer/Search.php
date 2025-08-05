<?php

namespace App\Livewire\Customer;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class Search extends Component
{
    public Collection|null $products = null;
    public string $query;

    public function mount()
    {
        $this->query = request('query');

        $this->products = Product::with(['ratings', 'sizes', 'category', 'completedTransactions', 'wishlists'])
            ->where('name', 'LIKE', "%$this->query%")
            ->get();
    }

    public function render()
    {
        return view('livewire.customer.search');
    }
}
