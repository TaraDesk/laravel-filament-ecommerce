<?php

namespace App\Filament\Resources\TransactionResource\Pages;

use App\Filament\Resources\TransactionResource;
use App\Models\Message;
use App\Models\Product;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditTransaction extends EditRecord
{
    protected static string $resource = TransactionResource::class;

    public ?string $oldTransactionStatus = null;

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save')
                ->submit('save')
                ->disabled(fn () => !isset($this->record->customerLive))
                ->tooltip(fn () => !isset($this->record->customerLive) ? 'Editing is disabled for live transactions.' : null),
        ];
    }

    protected function beforeSave(): void
    {
        $this->oldTransactionStatus = $this->record->status;

        $product = Product::with('sizes')->findOrFail($this->record->product_id);
        $size = $product->sizes->where('size', $this->record->size)->first();

        if ($this->record->status == 'rejected' && $this->data['status'] != 'rejected') {
            $diff = $size->unit - $this->record->quantity;

            // Ensure there is enough stock available before proceeding
            if ($diff <= 0) {
                Notification::make()
                    ->title('Stock Alert')
                    ->warning()
                    ->body('The product stock is insufficient to process this update.')
                    ->send();

                $this->halt();
            }
        }

    }

    protected function afterSave(): void
    {
        $record = $this->record;
        $product = Product::with('sizes')->findOrFail($record->product_id);
        $size = $product->sizes->where('size', $record->size)->first();

        // Reduce the product stock
        if ($this->oldTransactionStatus == 'rejected' && $record->status != 'rejected') {
            $size->unit -= $record->quantity;
        }
        
        // Restore the product stock
        if ($this->oldTransactionStatus != 'rejected' && $record->status == 'rejected') {
            $size->unit += $record->quantity;
        }

        $size->save();

        // Send notification to the customer
        $this->sendMessage(
            $record->customer_id, 
            $record->status, 
            $product->name, 
            $this->data['reason']);
    }


    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->record]);
    }

    protected function sendMessage(int $customer_id, string $status, string $productName, string|null $reason)
    {
        if ($status == 'rejected' && $reason) {
            switch ($reason) {
                case 'stock':
                    $message = 'Your order for ' . $productName . ' has been cancelled due to item(s) being out of stock.';
                    break;
        
                case 'fake':
                    $message = 'Your order for ' . $productName . ' has been cancelled due to invalid or missing payment proof.';
                    break;
        
                case 'user':
                    $message = 'Your order for ' . $productName . ' has been successfully cancelled as per your request.';
                    break;
        
                default:
                    $message = 'Your order for ' . $productName . ' has been cancelled.';
                    break;
            }
        } else {
            switch ($status) {
                case 'paid':
                    $message = 'Your order for ' . $productName . ' has been paid. Please wait for further details.';
                    break;
        
                case 'completed':
                    $message = 'Your order for ' . $productName . ' has been completed.';
                    break;
        
                default:
                    $message = 'The status of your order for ' . $productName . ' has been updated.';
                    break;
            }
        }        
        
        Message::create([
            'customer_id' => $customer_id,
            'message' => $message
        ]); 
    }
}
