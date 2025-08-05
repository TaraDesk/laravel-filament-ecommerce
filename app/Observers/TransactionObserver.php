<?php

namespace App\Observers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionRecord;
use Illuminate\Support\Facades\Storage;

class TransactionObserver
{
    /**
     * Handle the Transaction "created" event.
     */
    public function created(Transaction $transaction): void
    {
        TransactionRecord::create(array_merge(
            $transaction->toArray(),
            [
                'transaction_id' => $transaction->id,
                'synced_at' => now()
            ]
        ));
        
    }

    /**
     * Handle the Transaction "updated" event.
     */
    public function updated(Transaction $transaction): void
    {
        if ($transaction->wasChanged('nota')) {
            $oldNota = $transaction->getOriginal('nota');

            if ($oldNota) {
                Storage::disk('public')->delete($oldNota);
            }            
        }

        $transactionRecord = TransactionRecord::where('transaction_id', $transaction->id)->first();
        $transactionRecord->update(array_merge(
            $transaction->getChanges(),
            ['synced_at' => now()]
        ));
    }

    /**
     * Handle the Transaction "deleted" event.
     */
    public function deleted(Transaction $transaction): void
    {
        $transactionRecord = TransactionRecord::where('transaction_id', $transaction->id)->first();
        $transactionRecord->deleted_at = now();
        $transactionRecord->save();
    }

    /**
     * Handle the Transaction "restored" event.
     */
    public function restored(Transaction $transaction): void
    {
        //
    }

    /**
     * Handle the Transaction "force deleted" event.
     */
    public function forceDeleted(Transaction $transaction): void
    {
        //
    }
}
