<?php

namespace App\Filament\Resources\MenuItems\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class MenuItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->groups([
                Group::make('category.name_en')
                    ->label('Category')
                    ->collapsible(),
            ])
            ->defaultGroup('category.name_en')
            ->groupingSettingsInDropdownOnDesktop()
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
                    ->placeholder('—')
                    ->sortable(),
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
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
