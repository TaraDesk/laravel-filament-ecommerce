<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerRecordResource\Pages;
use App\Filament\Resources\CustomerRecordResource\RelationManagers;
use App\Models\CustomerRecord;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CustomerRecordResource extends Resource
{
    protected static ?string $model = CustomerRecord::class;

    protected static ?string $navigationLabel = 'Customers';

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Management';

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
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email'),
                TextColumn::make('phone')
                    ->default(fn ($record) => $record?->phone ?? '-'),
                TextColumn::make('address')
                    ->default(fn ($record) => $record?->address ?? '-'),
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
                Section::make()
                    ->columns([
                        'sm' => 1
                    ])
                ->schema([
                    TextEntry::make('name'),
                    TextEntry::make('email'),
                    TextEntry::make('phone')
                        ->default(fn ($record) => $record?->phone ?? '-'),
                    TextEntry::make('address')
                        ->default(fn ($record) => $record?->address ?? '-')
                ])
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
            'index' => Pages\ListCustomerRecords::route('/'),
            'view' => Pages\ViewCustomerRecord::route('/{record}'),
        ];
    }
}
