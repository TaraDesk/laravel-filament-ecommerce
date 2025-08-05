<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionRecordResource\Pages;
use App\Filament\Resources\TransactionRecordResource\RelationManagers;
use App\Models\TransactionRecord;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists\Components\Fieldset;
use Filament\Infolists\Components\Group;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;


class TransactionRecordResource extends Resource
{
    protected static ?string $model = TransactionRecord::class;

    protected static ?string $navigationLabel = 'History';

    protected static ?string $navigationGroup = 'Report';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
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
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Transaction Overview')
                    ->description('View detailed information about the selected transaction.')
                    ->columns(3)
                    ->schema([
                        ViewEntry::make('nota')
                            ->view('infolists.components.image-preview'),
                        Group::make()
                            ->columnSpan(2)
                            ->schema([
                                Fieldset::make('Transaction Details')
                                    ->schema([
                                        TextEntry::make('synced_at')
                                            ->date()
                                            ->icon('heroicon-m-calendar'),
                                        TextEntry::make('deleted_at')
                                            ->date()
                                            ->icon('heroicon-m-calendar'),
                                        TextEntry::make('customer.name')
                                            ->label('Customer Name')
                                            ->weight(FontWeight::Bold)
                                            ->icon('heroicon-m-user'),
                                        TextEntry::make('product.name')
                                            ->label('Product Name')
                                            ->weight(FontWeight::Bold)
                                            ->icon('heroicon-m-shopping-bag'),
                                        TextEntry::make('status')
                                            ->label('Transaction Status')
                                            ->formatStateUsing(fn (string $state): string => Str::title($state))
                                            ->weight(FontWeight::Bold)
                                            ->icon('heroicon-m-book-open'),
                                        TextEntry::make('method')
                                            ->label('Payment Method')
                                            ->weight(FontWeight::Bold)
                                            ->formatStateUsing(fn (string $state): string => Str::title($state))
                                            ->icon('heroicon-m-banknotes'),
                                    ]),
                            ])
                        
                    ]),
                Section::make('Product Details')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('size')
                            ->label('Product Size'),
                        TextEntry::make('quantity')
                            ->label('Order Quantity')
                            ->suffix(' Unit'),
                        TextEntry::make('price')
                            ->prefix('€ ')
                            ->label('Product Price'),
                        TextEntry::make('total')
                            ->prefix('€ ')
                            ->label('Total Price'),
                    ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTransactionRecords::route('/'),
            'view' => Pages\ViewTransactionRecord::route('/{record}'),
        ];
    }
}
