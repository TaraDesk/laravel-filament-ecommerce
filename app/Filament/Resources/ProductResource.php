<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Group;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section as ComponentsSection;
use Filament\Infolists\Components\Split;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\QueryBuilder;
use Filament\Tables\Filters\QueryBuilder\Constraints\NumberConstraint;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationGroup = 'Management';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('sizes');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Product')
                    ->columns(1)
                    ->schema([
                        Fieldset::make()
                            ->columns(1)
                            ->schema([
                                TextInput::make('name')
                                    ->required(),
                                TextInput::make('description')
                                    ->required(),
                                Select::make('category_id')
                                    ->relationship('category', 'name')
                                    ->createOptionForm([
                                        TextInput::make('name')
                                            ->unique()
                                            ->required(),
                                    ])
                                    ->required(),
                            ]),
                        Fieldset::make()
                            ->columns(1)
                            ->schema([
                                FileUpload::make('image')
                                    ->image()
                                    ->disk('public')
                                    ->visibility('public')
                                    ->directory('products')
                                    ->required(),
                            ]),
                        Fieldset::make()
                            ->columns(1)
                            ->schema([
                                Repeater::make('sizes')
                                    ->grid(2)
                                    ->relationship()
                                    ->schema([
                                        TextInput::make('price')
                                            ->prefix('€')
                                            ->numeric()
                                            ->rules(['decimal:2'])
                                            ->step(0.01)
                                            ->required(),
                                        TextInput::make('size')
                                            ->required(),
                                        TextInput::make('unit')
                                            ->numeric()
                                            ->required(),
                                    ])
                                    ->addActionLabel('Add a new size')
                                    ->defaultItems(2),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ViewColumn::make('image')
                    ->view('tables.columns.image-preview'),
                TextColumn::make('name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('category.name')
                    ->label('Category'),
                TextColumn::make('start_price')
                    ->label('Minimum Price')
                    ->numeric()
                    ->prefix('€ ')
                    ->getStateUsing(fn ($record) => $record->sizes->min('price')),                
                TextColumn::make('sizes_sum')
                    ->label('Total Units')
                    ->getStateUsing(fn ($record) => $record->sizes->sum('unit')),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->relationship('category', 'name'),
                QueryBuilder::make()
                    ->constraints([
                        NumberConstraint::make('start_price')
                            ->relationship('sizes', 'price'),
                    ]),
            ])->filtersFormWidth(MaxWidth::Large)
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                ComponentsSection::make('Product Overview')
                    ->description('View detailed information about the selected product.')
                    ->columns(2)
                    ->schema([
                        ViewEntry::make('image')
                            ->view('infolists.components.image-preview'),
                        Group::make()
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Product Name')
                                    ->weight(FontWeight::Bold),
                                TextEntry::make('description')
                                    ->label('Description'),
                                TextEntry::make('category.name')
                                    ->label('Category'),
                            ]),
                    ]),

                ComponentsSection::make('Additional Info')
                    ->schema([
                        RepeatableEntry::make('sizes')
                            ->schema([
                                TextEntry::make('size')
                                    ->weight(FontWeight::Bold),
                                TextEntry::make('price')
                                    ->numeric()
                                    ->prefix('€ '),
                                TextEntry::make('unit')
                                    ->suffix(' Unit')
                            ])
                            ->grid(2)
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'view' => Pages\ViewProduct::route('/{record}'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
