<?php

namespace App\Filament\Resources\Stores\RelationManagers;

use App\Filament\Resources\MenuItems\MenuItemResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ViewAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class MenuItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'menuItems';

    protected static ?string $title = 'Menu Items';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name_en')
            ->groups([
                Group::make('category.name_en')
                    ->label('Category')
                    ->collapsible(),
            ])
            ->defaultGroup('category.name_en')
            ->columns([
                TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name_kh')
                    ->label('Name (KH)')
                    ->searchable(),
                TextColumn::make('category.name_en')
                    ->label('Category')
                    ->sortable(),
                TextColumn::make('kitchenStation.name')
                    ->label('Kitchen Station')
                    ->badge()
                    ->color('warning')
                    ->placeholder('—'),
                TextColumn::make('base_price_usd')
                    ->label('Price (USD)')
                    ->money('USD')
                    ->sortable(),
                IconColumn::make('is_available')
                    ->label('Available')
                    ->boolean()
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->url(fn ($record) => MenuItemResource::getUrl('edit', ['record' => $record])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([]),
            ]);
    }
}
