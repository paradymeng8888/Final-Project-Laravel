<?php

namespace App\Filament\Resources\Shifts\Tables;

use App\Models\Shift;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ShiftsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('store.name')
                    ->label('Store')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('opened_at')
                    ->label('Opened')
                    ->dateTime('d M Y, g:i A')
                    ->sortable(),
                TextColumn::make('closed_at')
                    ->label('Closed')
                    ->dateTime('d M Y, g:i A')
                    ->sortable()
                    ->placeholder('Still open'),
                IconColumn::make('is_open')
                    ->label('Status')
                    ->state(fn (Shift $record): bool => $record->isOpen())
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-lock-closed'),
                TextColumn::make('total_revenue_usd')
                    ->label('Revenue')
                    ->money('USD')
                    ->sortable()
                    ->placeholder('—'),
                TextColumn::make('total_orders')
                    ->label('Orders')
                    ->sortable()
                    ->placeholder('—'),
                TextColumn::make('openedBy.name')
                    ->label('Opened By')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('closedBy.name')
                    ->label('Closed By')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('opened_at', 'desc')
            ->filters([
                Filter::make('open')
                    ->label('Open shifts only')
                    ->query(fn (Builder $query): Builder => $query->whereNull('closed_at')),
                Filter::make('closed')
                    ->label('Closed shifts only')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('closed_at')),
                SelectFilter::make('store')
                    ->relationship('store', 'name'),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
