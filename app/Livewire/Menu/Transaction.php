<?php

namespace App\Livewire\Menu;

use App\Models\Transaction as ModelsTransaction;
use Livewire\Component;

class Transaction extends Component
{
    public ModelsTransaction $transaction;

    public function mount(ModelsTransaction $transaction)
    {
        $this->transaction = $transaction;
    }

    public function sendTransactionProduct()
    {
        $this->dispatch('transactionData', $this->transaction);
    }

    public function render()
    {
        return view('livewire.menu.transaction');
    }
}
