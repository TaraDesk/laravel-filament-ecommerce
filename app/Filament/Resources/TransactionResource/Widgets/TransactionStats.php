<?php

namespace App\Filament\Resources\TransactionResource\Widgets;

use App\Models\Transaction;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TransactionStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Transaction Paid', Transaction::where('status', 'paid')->get()->count())
                ->icon('heroicon-m-shopping-cart'),
            Stat::make('Transaction Completed', Transaction::where('status', 'completed')->get()->count())
                ->icon('heroicon-m-check-badge'),
            Stat::make('Transaction Rejected', Transaction::where('status', 'rejected')->get()->count())
                ->icon('heroicon-m-minus-circle'),
        ];
    }
}
