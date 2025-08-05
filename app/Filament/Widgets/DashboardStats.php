<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class DashboardStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Customer', Customer::all()->count())
                ->icon('heroicon-m-user-group'),
            Stat::make('Unique Product', Product::all()->count())
                ->icon('heroicon-m-shopping-bag'),
            Stat::make('Total Unit Products', DB::table('sizes')->sum('unit'))
                ->icon('heroicon-m-building-storefront'),
            Stat::make('Total Transactions', Transaction::all()->count())
                ->icon('heroicon-m-check-badge'),
        ];
    }
}
