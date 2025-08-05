<?php

namespace App\Filament\Resources\CustomerRecordResource\Pages;

use App\Filament\Resources\CustomerRecordResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;

class ViewCustomerRecord extends ViewRecord
{
    protected static string $resource = CustomerRecordResource::class;

    public function getTitle(): string|Htmlable
    {
        return $this->record->name;
    }
}
