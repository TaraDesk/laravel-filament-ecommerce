<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $product = Product::with('sizes')->inRandomOrder()->first();
        $sizes = $product->sizes->random();
        $quantity = rand(1, 10);

        return [
            'customer_id' => Customer::factory()->create(),
            'product_id' => $product?->id,
            'price' => $sizes?->price,
            'size' => $sizes?->size,
            'quantity' => $quantity,
            'total' => $sizes?->price * $quantity,
            'status' => 'completed',
            'method' => 'credit',
        ];
    }
}
