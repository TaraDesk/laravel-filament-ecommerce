<?php

namespace App\Filament\Resources\ProductResource\Widgets;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class ProductStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Unique Products', Product::all()->count())
                ->icon('heroicon-m-shopping-bag'),
            Stat::make('Total Unit Products', DB::table('sizes')->sum('unit'))
                ->icon('heroicon-m-building-storefront'),
        ];
    }
}
