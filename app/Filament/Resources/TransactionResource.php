<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Filament\Resources\TransactionResource\RelationManagers;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use Filament\Forms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Infolists\Components\Fieldset as ComponentsFieldset;
use Filament\Infolists\Components\Group;
use Filament\Infolists\Components\Section as ComponentsSection;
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

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationGroup = 'Report';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Transaction')
                    ->columns(2)
                    ->schema([
                        Select::make('customer_id')
                            ->label('Customer')
                            ->options(Customer::all()->pluck('name', 'id'))
                            ->default(fn ($record) => $record?->customer_id ?? null)
                            ->disabled(function (?string $operation) {
                                return $operation == 'edit';
                            })
                            ->required(),
                        Select::make('product_id')
                            ->label('Product')
                            ->options(Product::all()->pluck('name', 'id'))
                            ->default(fn ($record) => $record?->product_id ?? null)
                            ->disabled(function (?string $operation) {
                                return $operation == 'edit';
                            })
                            ->reactive()
                            ->required(),
                        Fieldset::make('Order Details')
                            ->columns(2)
                            ->schema([
                                Select::make('size')
                                    ->label('Product Size')
                                    ->options(function (Get $get) {                            
                                        $productId = $get('product_id');
                                
                                        if (!$productId) {
                                            return [];
                                        }
                                
                                        $product = Product::with('sizes')->find($productId);
                                
                                        if (!$product) {
                                            return [];
                                        }
                                
                                        return $product->sizes()->where('unit', '>', 0)->pluck('size', 'size');
                                    })
                                    ->disabled(function (?string $operation) {
                                        return $operation == 'edit';
                                    })
                                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                        $product = Product::find($get('product_id'));
                                        $stock = $product->sizes->where('size', $state)->first();
                                
                                        if ($stock) {
                                            $set('price', $stock->price);
                                        }
                                
                                        if ($get('quantity')) {
                                            $set('total', round($stock->price * $get('quantity'), precision: 2));
                                        }
                                    })
                                    ->default(fn ($record) => $record?->size ?? null)
                                    ->reactive(),
                                TextInput::make('price')
                                    ->label('Product Price')
                                    ->numeric()
                                    ->reactive()
                                    ->readOnly()
                                    ->required(),
                                TextInput::make('quantity')
                                    ->label('Product Quantity')
                                    ->numeric()
                                    ->reactive()
                                    ->default(fn ($record) => $record?->quantity ?? null)
                                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                        $product = Product::find($get('product_id'));
                                        $stock = $product->sizes->where('size', $get('size'))->first();
                                
                                        if ($stock) {
                                            $set('total', round($stock->price * $state, precision: 2));
                                        }
                                    })
                                    ->disabled(function (?string $operation) {
                                        return $operation == 'edit';
                                    })
                                    ->required(),
                                TextInput::make('total')
                                    ->reactive()
                                    ->label('Total Price')
                                    ->numeric()
                                    ->readOnly()
                                    ->required(),
                                Select::make('status')
                                    ->label('Order Status')
                                    ->options(function (?string $operation) {
                                        $options = [
                                            'paid' => 'Paid',
                                            'completed' => 'Completed'
                                        ];
                    
                                        if ($operation !== 'create') {
                                            $options['rejected'] = 'Rejected';
                                        }
                    
                                        return $options;
                                    })
                                    ->reactive()
                                    ->columnSpan(2)
                                    ->required(),
                                
                            ]),
                        Fieldset::make('Payment Details')
                            ->columns(1)
                            ->schema([
                                Select::make('method')
                                    ->label('Payment Method')
                                    ->options([
                                        'cash' => 'Cash',
                                        'credit' => 'Credit Card',
                                    ])
                                    ->required(),
                                FileUpload::make('nota')
                                    ->label('Payment Nota')
                                    ->image()
                                    ->disk('public')
                                    ->visibility('public')
                                    ->directory('notas')
                                    ->required(),
                            ]),
                        Fieldset::make('Cancellation Reason')
                            ->columns(1)
                            ->schema([
                                Select::make('reason')
                                    ->label('Select a Reason')
                                    ->options([
                                        'stock' => 'Out of Stock',
                                        'fake' => 'Invalid Invoice (Fake NOTA)',
                                        'user' => 'Customer-Initiated Cancellation',
                                    ])
                                    ->required()
                            ])
                            ->visible(fn (Get $get) => $get('status') === 'rejected')
                            ->hiddenOn('create'),
                    ])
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
                ComponentsSection::make('Transaction Overview')
                    ->description('View detailed information about the selected transaction.')
                    ->columns(3)
                    ->schema([
                        ViewEntry::make('nota')
                            ->view('infolists.components.image-preview'),
                        Group::make()
                            ->columnSpan(2)
                            ->schema([
                                ComponentsFieldset::make('Transaction Details')
                                    ->schema([
                                        TextEntry::make('created_at')
                                            ->columnSpan(2)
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
                ComponentsSection::make('Product Details')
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
            'index' => Pages\ListTransactions::route('/'),
            'create' => Pages\CreateTransaction::route('/create'),
            'view' => Pages\ViewTransaction::route('/{record}'),
            'edit' => Pages\EditTransaction::route('/{record}/edit'),
        ];
    }
}
