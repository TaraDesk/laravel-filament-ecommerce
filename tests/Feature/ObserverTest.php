<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerRecord;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ObserverTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_creation_triggers_mirroring_to_customer_record(): void
    {
        $customer = Customer::factory()->create();
        $customerMirror = CustomerRecord::where('customer_id', $customer->id)->first();

        $this->assertNotNull($customerMirror);
        $this->assertEquals($customer->id, $customerMirror->customer_id);
    }

    public function test_file_is_deleted_when_model_is_deleted()
    {
        $this->seed();

        Storage::fake('public');
        Storage::disk('public')->put('photos/test.jpg', 'dummy content');

        $product = Product::factory()->create([
            'image' => 'photos/test.jpg',
        ]);


        Storage::disk('public')->assertExists('photos/test.jpg');

        $product->delete();

        Storage::disk('public')->assertMissing('photos/test.jpg');
    }

    public function test_preserve_transaction_record_when_real_transaction_deleted()
    {
        $this->seed();

        Storage::fake('public');
        Storage::disk('public')->put('photos/test.jpg', 'dummy content');
        
        $transaction = Transaction::factory()->create([
            'nota' => 'photos/test.jpg',
        ]);
        $transactionMirror = TransactionRecord::where('transaction_id', $transaction->id)->first();

        $this->assertNotNull($transactionMirror);
        $this->assertEquals($transaction->id, $transactionMirror->transaction_id);
        Storage::disk('public')->assertExists('photos/test.jpg');

        $transaction->delete();

        $this->assertDatabaseHas('transaction_records', [
            'transaction_id' => $transactionMirror->id,
        ]);
        Storage::disk('public')->assertExists('photos/test.jpg');
    }
}