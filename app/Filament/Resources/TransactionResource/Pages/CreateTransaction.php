<?php

namespace App\Filament\Resources\TransactionResource\Pages;

use App\Filament\Resources\TransactionResource;
use App\Models\Product;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateTransaction extends CreateRecord
{
    protected static string $resource = TransactionResource::class;

    public function beforeCreate(): void
    {
        $productId = $this->data['product_id'];
        $sizeValue = $this->data['size'];
        $quantity = $this->data['quantity'];

        $product = Product::with('sizes')->findOrFail($productId);
        $size = $product->sizes->where('size', $sizeValue)->first();
        $diff = $size->unit - $quantity;

        if ($diff <= 0) {
            Notification::make()
                ->title('Stock Alert')
                ->warning()
                ->body('The product stock is insufficient to process this action.')
                ->send();

            $this->halt();
        } else {
            $size->unit = $diff;
            $size->save();
        }
    }
}
