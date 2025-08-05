<?php

namespace App\Filament\Resources\TransactionRecordResource\Pages;

use App\Filament\Resources\TransactionRecordResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;

class ViewTransactionRecord extends ViewRecord
{
    protected static string $resource = TransactionRecordResource::class;

    public function getTitle(): string|Htmlable
    {
        return 'History #' . $this->record->transaction_id;
    }
}
