<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Actions\Orders\ProcessPaymentAction;
use App\Actions\Orders\SendOrderToKitchenAction;
use App\Models\ExchangeRate;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;

class OrdersTable
{
    private static function resolveExchangeRate(Order $record): float
    {
        return (float) (ExchangeRate::where('owner_id', $record->store->owner_id)
            ->where('effective_from', '<=', now())
            ->where(fn ($q) => $q->whereNull('effective_to')->orWhere('effective_to', '>=', now()))
            ->latest('effective_from')
            ->value('usd_to_khr') ?? 4100);
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->groups([
                Group::make('session_id')
                    ->label('Table')
                    ->getTitleFromRecordUsing(fn (Order $record): string => 'Table ' . ($record->session?->table?->number ?? '—') . '  •  Session #' . $record->session_id)
                    ->orderQueryUsing(fn (Builder $query) => $query->orderBy('session_id', 'desc'))
                    ->collapsible(),
            ])
            ->defaultGroup('session_id')
            ->columns([
                TextColumn::make('order_number')
                    ->label('#')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('store.name')
                    ->label('Store')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending'   => 'warning',
                        'confirmed' => 'info',
                        'ready'     => 'success',
                        'served'    => 'success',
                        'voided'    => 'danger',
                        default     => 'gray',
                    }),
                TextColumn::make('placed_by')
                    ->label('Placed By')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('items_count')
                    ->label('Items')
                    ->counts('items')
                    ->alignCenter(),
                TextColumn::make('notes')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('placed_at')
                    ->label('Placed At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Filter::make('active_only')
                    ->label('Active sessions only')
                    ->query(fn (Builder $query): Builder => $query
                        ->where('status', '!=', 'voided')
                        ->where(fn (Builder $q) => $q
                            ->where('status', '!=', 'served')
                            ->orWhereHas('session', fn (Builder $q2) => $q2->where('status', 'open'))
                        )
                    )
                    ->default(),
                SelectFilter::make('status')
                    ->options([
                        'pending'   => 'Pending',
                        'confirmed' => 'Confirmed',
                        'ready'     => 'Ready',
                        'served'    => 'Served',
                        'voided'    => 'Voided',
                    ]),
                SelectFilter::make('placed_by')
                    ->label('Placed By')
                    ->options([
                        'customer' => 'Customer',
                        'staff'    => 'Staff',
                    ]),
            ])
            ->recordActions([
                Action::make('pay')
                    ->label('Pay')
                    ->icon('heroicon-o-credit-card')
                    ->color('success')
                    ->modalHeading(fn (Order $record): string => 'Payment — Table ' . ($record->session?->table?->number ?? '—'))
                    ->visible(fn (Order $record): bool =>
                        $record->session?->status === 'open'
                        && $record->session?->invoice?->status !== 'paid'
                        && (int) Order::where('session_id', $record->session_id)
                            ->whereNotIn('status', ['voided'])
                            ->min('id') === $record->id
                    )
                    ->mountUsing(function ($form, Order $record): void {
                        $orders = Order::where('session_id', $record->session_id)
                            ->whereNotIn('status', ['voided'])
                            ->with('items')
                            ->get();

                        $subtotal = $orders->sum(
                            fn ($o) => $o->items->sum(fn ($i) => $i->unit_price_usd * $i->quantity)
                        );

                        $rate = self::resolveExchangeRate($record);

                        $form->fill([
                            'subtotal_usd'        => number_format($subtotal, 2),
                            'total_khr'           => number_format($subtotal * $rate, 0),
                            'exchange_rate'       => $rate,
                            'amount_received'     => number_format($subtotal, 2),
                            'amount_received_usd' => number_format($subtotal, 2),
                            'amount_received_khr' => number_format($subtotal * $rate, 0),
                            'method'              => 'cash',
                        ]);
                    })
                    ->schema([
                        TextEntry::make('order_info')
                            ->label('Items')
                            ->columnSpanFull()
                            ->state(function (Order $record): HtmlString {
                                $rate = self::resolveExchangeRate($record);

                                $orders = Order::where('session_id', $record->session_id)
                                    ->whereNotIn('status', ['voided'])
                                    ->with('items')
                                    ->get();

                                $rows = '';
                                foreach ($orders as $order) {
                                    $rows .= "<tr style='background:#f9fafb'><td colspan='4' style='padding:4px 8px;font-weight:600;font-size:12px;color:#6b7280'>Order #{$order->order_number}</td></tr>";
                                    foreach ($order->items as $item) {
                                        $lineUsd = $item->unit_price_usd * $item->quantity;
                                        $lineKhr = $lineUsd * $rate;
                                        $rows .= '<tr>'
                                            . "<td style='padding:4px 8px'>{$item->name_en}</td>"
                                            . "<td style='padding:4px 8px;text-align:center'>{$item->quantity}</td>"
                                            . "<td style='padding:4px 8px;text-align:right'>$" . number_format($item->unit_price_usd, 2) . '</td>'
                                            . "<td style='padding:4px 8px;text-align:right'>" . number_format($lineUsd, 2) . ' USD<br><span style=\'color:#6b7280;font-size:11px\'>' . number_format($lineKhr, 0) . ' ៛</span></td>'
                                            . '</tr>';
                                    }
                                }

                                return new HtmlString(
                                    '<table style="width:100%;border-collapse:collapse;font-size:13px">'
                                    . '<thead><tr style="border-bottom:1px solid #e5e7eb">'
                                    . '<th style="padding:4px 8px;text-align:left">Item</th>'
                                    . '<th style="padding:4px 8px;text-align:center">Qty</th>'
                                    . '<th style="padding:4px 8px;text-align:right">Unit</th>'
                                    . '<th style="padding:4px 8px;text-align:right">Total</th>'
                                    . '</thead><tbody>' . $rows . '</tbody></table>'
                                );
                            }),
                        TextInput::make('subtotal_usd')
                            ->label('Total (USD)')
                            ->prefix('$')
                            ->disabled()
                            ->dehydrated(),
                        TextInput::make('total_khr')
                            ->label('Total (KHR)')
                            ->suffix('៛')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('exchange_rate')
                            ->hidden(),
                        Select::make('method')
                            ->label('Payment Method')
                            ->options([
                                'cash'    => 'Cash',
                                'card'    => 'Card',
                                'aba_pay' => 'QR / ABA',
                            ])
                            ->live()
                            ->required(),
                        TextInput::make('amount_received')
                            ->label('Amount Received (USD)')
                            ->numeric()
                            ->prefix('$')
                            ->visible(fn ($get) => $get('method') !== 'cash')
                            ->requiredUnless('method', 'cash'),
                        TextInput::make('amount_received_usd')
                            ->label('Amount Received (USD)')
                            ->numeric()
                            ->prefix('$')
                            ->visible(fn ($get) => $get('method') === 'cash')
                            ->requiredIf('method', 'cash'),
                        TextInput::make('amount_received_khr')
                            ->label('Amount Received (KHR)')
                            ->numeric()
                            ->suffix('៛')
                            ->visible(fn ($get) => $get('method') === 'cash')
                            ->requiredIf('method', 'cash'),
                    ])
                    ->action(function (array $data, Order $record): void {
                        $invoice = app(ProcessPaymentAction::class)->execute($record, $data);

                        Notification::make()
                            ->title('Payment processed')
                            ->body('Table ' . ($record->session?->table?->number ?? '—') . ' has been closed.')
                            ->success()
                            ->send();
                    })
                    ->modalSubmitActionLabel('Confirm Payment'),

                Action::make('sendToKitchen')
                    ->label('Send to Kitchen')
                    ->icon('heroicon-o-fire')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading(fn (Order $record): string => "Send Order #{$record->order_number} to Kitchen?")
                    ->visible(fn (Order $record): bool => $record->status === 'pending')
                    ->action(function (Order $record): void {
                        app(SendOrderToKitchenAction::class)->execute($record);

                        Notification::make()
                            ->title("Order #{$record->order_number} sent to kitchen")
                            ->success()
                            ->send();
                    }),

                Action::make('markReady')
                    ->label('Mark Ready')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading(fn (Order $record): string => "Mark Order #{$record->order_number} as Ready?")
                    ->visible(fn (Order $record): bool => $record->status === 'confirmed')
                    ->action(function (Order $record): void {
                        $record->update(['status' => 'ready']);

                        Notification::make()
                            ->title("Order #{$record->order_number} is ready")
                            ->success()
                            ->send();
                    }),

                Action::make('serve')
                    ->label('Serve')
                    ->icon('heroicon-o-hand-raised')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading(fn (Order $record): string => "Mark Order #{$record->order_number} as Served?")
                    ->visible(fn (Order $record): bool => $record->status === 'ready')
                    ->action(function (Order $record): void {
                        $record->update(['status' => 'served']);

                        Notification::make()
                            ->title("Order #{$record->order_number} served to customer")
                            ->success()
                            ->send();
                    }),

                Action::make('void')
                    ->label('Cancel')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading(fn (Order $record): string => "Cancel Order #{$record->order_number}?")
                    ->modalDescription('This order will be voided and cannot be undone.')
                    ->visible(fn (Order $record): bool => ! in_array($record->status, ['served', 'voided']))
                    ->action(function (Order $record): void {
                        $record->update(['status' => 'voided']);

                        Notification::make()
                            ->title("Order #{$record->order_number} cancelled")
                            ->danger()
                            ->send();
                    }),

                Action::make('viewItems')
                    ->label('View')
                    ->icon('heroicon-o-eye')
                    ->color('gray')
                    ->modalHeading(fn (Order $record): string => "Order #{$record->order_number} — Items")
                    ->modalContent(fn (Order $record): View => view(
                        'filament.orders.items-modal',
                        ['order' => $record->load(['items', 'store', 'session.table'])]
                    ))
                    ->schema([
                        Textarea::make('notes')
                            ->label('Order Notes')
                            ->placeholder('Add a note for this order…')
                            ->rows(3),
                    ])
                    ->fillForm(fn (Order $record): array => [
                        'notes' => $record->notes,
                    ])
                    ->action(function (Order $record, array $data): void {
                        $record->update(['notes' => $data['notes']]);

                        Notification::make()
                            ->title('Note saved')
                            ->success()
                            ->send();
                    })
                    ->modalSubmitActionLabel('Save Note')
                    ->modalCancelActionLabel('Close'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
