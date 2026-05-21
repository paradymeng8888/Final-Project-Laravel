<?php

namespace App\Filament\Resources\Categories\RelationManagers;

use App\Filament\Resources\MenuItems\Schemas\MenuItemForm;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MenuItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'menuItems';

    public function form(Schema $schema): Schema
    {
        return MenuItemForm::configure($schema);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name_en')
            ->columns([
                TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name_kh')
                    ->label('Name (KH)')
                    ->searchable(),
                TextColumn::make('kitchenStation.name')
                    ->label('Kitchen Station')
                    ->badge()
                    ->color('warning')
                    ->placeholder('—'),
                TextColumn::make('base_price_usd')
                    ->label('Price (USD)')
                    ->money('USD')
                    ->sortable(),
                TextColumn::make('prep_time_minutes')
                    ->label('Prep Time')
                    ->suffix(' min')
                    ->sortable(),
                IconColumn::make('is_available')
                    ->boolean()
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
