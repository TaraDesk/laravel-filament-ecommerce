<?php

use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Customer::class);
            $table->foreignIdFor(Product::class);
            $table->decimal('price');
            $table->string('size');
            $table->unsignedInteger('quantity');
            $table->decimal('total');
            $table->enum('status', ['paid', 'completed', 'rejected']);
            $table->string('method');
            $table->string('nota');
            $table->timestamps();
        });

        Schema::create('transaction_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id');
            $table->foreignId('customer_id');
            $table->foreignId('product_id');
            $table->decimal('price');
            $table->string('size');
            $table->unsignedInteger('quantity');
            $table->decimal('total');
            $table->enum('status', ['paid', 'completed', 'rejected']);
            $table->string('method');
            $table->string('nota');
            $table->date('synced_at');
            $table->date('deleted_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('transaction_records');
    }
};
