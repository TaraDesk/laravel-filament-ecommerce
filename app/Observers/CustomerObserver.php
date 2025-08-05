<?php

namespace App\Observers;

use App\Models\Customer;
use App\Models\CustomerRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CustomerObserver
{
    /**
     * Handle the Customer "created" event.
     */
    public function created(Customer $customer): void
    {
        CustomerRecord::create([
            'customer_id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => $customer->phone,
            'address' => $customer->address,
            'synced_at' => now()
        ]);
    }

    /**
     * Handle the Customer "updated" event.
     */
    public function updated(Customer $customer): void
    {
        if ($customer->wasChanged('avatar')) {
            $oldAvatar = $customer->getOriginal('avatar');

            if ($oldAvatar) {
                Storage::disk('public')->delete($oldAvatar);
            }            
        }

        $customerRecord = CustomerRecord::where('customer_id', $customer->id)->first();
        $customerRecord->update([
            'customer_id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => $customer->phone,
            'address' => $customer->address,
            'synced_at' => now()
        ]);
    }

    /**
     * Handle the Customer "deleted" event.
     */
    public function deleted(Customer $customer): void
    {
        if ($customer->avatar) {
            Storage::disk('public')->delete($customer->avatar);
        }
    }

    /**
     * Handle the Customer "restored" event.
     */
    public function restored(Customer $customer): void
    {
        //
    }

    /**
     * Handle the Customer "force deleted" event.
     */
    public function forceDeleted(Customer $customer): void
    {
        //
    }
}
