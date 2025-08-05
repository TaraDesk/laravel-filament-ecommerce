<?php

namespace App\Filament\Resources\TransactionRecordResource\Pages;

use App\Filament\Resources\TransactionRecordResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTransactionRecords extends ListRecords
{
    protected static string $resource = TransactionRecordResource::class;

    protected static ?string $title = 'History';

}
