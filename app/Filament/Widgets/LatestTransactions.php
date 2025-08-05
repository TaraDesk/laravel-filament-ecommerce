<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Str;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestTransactions extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Transaction::latest()
            )
            ->columns([
                TextColumn::make('created_at')
                    ->date('l, d F Y')
                    ->label('Date'),
                TextColumn::make('customer.name')
                    ->label('Customer Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('product.name')
                    ->label('Product Name'),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Str::title($state))
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'primary',
                        'completed' => 'success',
                        'rejected' => 'danger',
                    }),
                TextColumn::make('quantity')
                    ->suffix(' Unit'),
                TextColumn::make('total')
                    ->prefix('€ '),
            ]);
    }
}
