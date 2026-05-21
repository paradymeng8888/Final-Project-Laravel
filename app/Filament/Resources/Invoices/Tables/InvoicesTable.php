<?php

namespace App\Filament\Resources\Invoices\Tables;

use App\Filament\Exports\InvoiceExporter;
use App\Models\Store;
use App\Models\User;
use Filament\Actions\ExportAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class InvoicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns(self::columns())
            ->filters(self::filters())
            ->headerActions(self::headerActions())
            ->recordActions(self::recordActions());
    }

    /** @return array<TextColumn> */
    private static function columns(): array
    {
        return [
            TextColumn::make('id')
                ->label('#')
                ->sortable(),
            TextColumn::make('store.name')
                ->label('Store')
                ->sortable(),
            TextColumn::make('session.table.number')
                ->label('Table')
                ->prefix('Table ')
                ->default('—'),
            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'draft' => 'gray',
                    'issued' => 'warning',
                    'paid' => 'success',
                    'refunded' => 'danger',
                    default => 'gray',
                }),
            TextColumn::make('subtotal_usd')
                ->label('Subtotal (USD)')
                ->money('USD')
                ->sortable(),
            TextColumn::make('discount_usd')
                ->label('Discount (USD)')
                ->money('USD')
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('total_usd')
                ->label('Total (USD)')
                ->money('USD')
                ->sortable(),
            TextColumn::make('total_khr')
                ->label('Total (KHR)')
                ->formatStateUsing(fn ($state) => number_format($state, 0).' ៛')
                ->sortable(),
            TextColumn::make('payments_count')
                ->label('Payments')
                ->counts('payments')
                ->alignCenter(),
            TextColumn::make('issued_at')
                ->label('Issued')
                ->dateTime()
                ->sortable(),
            TextColumn::make('paid_at')
                ->label('Paid At')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /** @return array<SelectFilter|Filter> */
    private static function filters(): array
    {
        return [
            SelectFilter::make('status')
                ->options([
                    'draft' => 'Draft',
                    'issued' => 'Issued',
                    'paid' => 'Paid',
                    'refunded' => 'Refunded',
                ]),
            SelectFilter::make('store_id')
                ->label('Store')
                ->options(function (): array {
                    $query = Store::query();
                    /** @var User|null $user */
                    $user = Auth::user();
                    if (! $user?->hasAnyRole(['administration', 'super_admin'])) {
                        $query->whereIn('id', $user->accessibleStoreIds());
                    }

                    return $query->pluck('name', 'id')->all();
                })
                ->searchable(),
            Filter::make('paid_date')
                ->label('Paid Date')
                ->schema([
                    DatePicker::make('paid_from')->label('Paid From'),
                    DatePicker::make('paid_until')->label('Paid Until'),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when($data['paid_from'], fn ($q) => $q->whereDate('paid_at', '>=', $data['paid_from']))
                        ->when($data['paid_until'], fn ($q) => $q->whereDate('paid_at', '<=', $data['paid_until']));
                })
                ->indicateUsing(function (array $data): array {
                    $indicators = [];
                    if ($data['paid_from'] ?? null) {
                        $indicators[] = 'Paid from '.$data['paid_from'];
                    }
                    if ($data['paid_until'] ?? null) {
                        $indicators[] = 'Paid until '.$data['paid_until'];
                    }

                    return $indicators;
                }),
            Filter::make('issued_date')
                ->label('Issued Date')
                ->schema([
                    DatePicker::make('issued_from')->label('Issued From'),
                    DatePicker::make('issued_until')->label('Issued Until'),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when($data['issued_from'], fn ($q) => $q->whereDate('issued_at', '>=', $data['issued_from']))
                        ->when($data['issued_until'], fn ($q) => $q->whereDate('issued_at', '<=', $data['issued_until']));
                }),
        ];
    }

    /** @return array<ExportAction> */
    private static function headerActions(): array
    {
        return [
            ExportAction::make()
                ->exporter(InvoiceExporter::class)
                ->label('Export'),
        ];
    }

    /** @return array<ViewAction> */
    private static function recordActions(): array
    {
        return [
            ViewAction::make(),
        ];
    }
}
