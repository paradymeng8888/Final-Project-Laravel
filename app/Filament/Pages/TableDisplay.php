<?php

namespace App\Filament\Pages;

use App\Actions\Orders\ProcessPaymentAction;
use App\Actions\Orders\SendOrderToKitchenAction;
use App\Filament\Resources\Invoices\InvoiceResource;
use App\Models\ExchangeRate;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Models\Shift;
use App\Models\Store;
use App\Models\TableSession;
use App\Models\User;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class TableDisplay extends Page
{
    protected string $view = 'filament.pages.table-display';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTableCells;

    protected static ?string $navigationLabel = 'Table Display';

    protected static string|\UnitEnum|null $navigationGroup = 'Operations';

    protected static ?int $navigationSort = 9;

    protected ?string $heading = 'Table Display';

    /** Cached per-request so every method reuses the same result. */
    private ?Collection $cachedStoreIds = null;

    private function storeIds(): Collection
    {
        if ($this->cachedStoreIds === null) {
            /** @var User $user */
            $user = Auth::user();
            $this->cachedStoreIds = $user->accessibleStoreIds();
        }

        return $this->cachedStoreIds;
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole([
            'super_admin', 'owner', 'store_admin', 'staff',
        ]);
    }

    public static function getNavigationBadge(): ?string
    {
        /** @var User|null $user */
        $user = Auth::user();
        $storeIds = $user?->accessibleStoreIds() ?? collect();

        $count = TableSession::where('status', 'open')
            ->whereIn('store_id', $storeIds)
            ->whereHas('invoice', fn ($q) => $q->where('status', 'issued'))
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): string
    {
        return 'Tables awaiting payment';
    }

    // ── Shift actions ────────────────────────────────────────────────────────

    public function openShift(int $storeId): void
    {
        $existing = Shift::where('store_id', $storeId)->whereNull('closed_at')->exists();

        if ($existing) {
            Notification::make()->title('Shift already open for this store.')->warning()->send();

            return;
        }

        $store = Store::find($storeId);

        Shift::create([
            'store_id' => $storeId,
            'opened_by' => Auth::id(),
            'opened_at' => now(),
        ]);

        Notification::make()
            ->title('Shift opened — '.$store?->name)
            ->body('Good luck! The floor is live.')
            ->success()
            ->send();
    }

    public function closeShift(int $storeId, string $notes = ''): void
    {
        $shift = Shift::where('store_id', $storeId)
            ->whereNull('closed_at')
            ->latest('opened_at')
            ->first();

        if (! $shift) {
            return;
        }

        $revenue = Invoice::where('store_id', $storeId)
            ->where('status', 'paid')
            ->where('paid_at', '>=', $shift->opened_at)
            ->sum('total_usd');

        $orders = Order::where('store_id', $storeId)
            ->where('created_at', '>=', $shift->opened_at)
            ->count();

        $shift->update([
            'closed_by' => Auth::id(),
            'closed_at' => now(),
            'total_revenue_usd' => $revenue,
            'total_orders' => $orders,
            'notes' => $notes,
        ]);

        $store = Store::find($storeId);

        Notification::make()
            ->title('Shift closed — '.$store?->name)
            ->body(sprintf('Revenue: $%s · Orders: %d', number_format((float) $revenue, 2), $orders))
            ->success()
            ->send();
    }

    // ── Table sessions ───────────────────────────────────────────────────────

    public function openTable(int $tableId): void
    {
        $table = RestaurantTable::whereIn('store_id', $this->storeIds())
            ->where('id', $tableId)
            ->first();

        if (! $table) {
            return;
        }

        $alreadyOpen = TableSession::where('table_id', $tableId)
            ->where('status', 'open')
            ->exists();

        if ($alreadyOpen) {
            Notification::make()->title('Table is already open.')->warning()->send();

            return;
        }

        TableSession::create([
            'store_id'  => $table->store_id,
            'table_id'  => $tableId,
            'status'    => 'open',
            'opened_at' => now(),
        ]);

        Notification::make()
            ->title('Table '.$table->number.' is now open')
            ->body('Customers can scan the QR code to order.')
            ->success()
            ->send();
    }

    // ── Kitchen ──────────────────────────────────────────────────────────────

    public function updateOrderStatus(int $orderId, string $status): void
    {
        $allowed = ['confirmed', 'ready', 'served', 'voided'];

        if (! in_array($status, $allowed)) {
            return;
        }

        $order = Order::whereIn('store_id', $this->storeIds())
            ->where('id', $orderId)
            ->first();

        if (! $order) {
            return;
        }

        $order->update(['status' => $status]);

        Notification::make()
            ->title("Order #{$order->order_number} marked as {$status}")
            ->success()
            ->send();
    }

    public function sendOrderToKitchen(int $orderId): void
    {
        $order = Order::whereIn('store_id', $this->storeIds())
            ->where('id', $orderId)
            ->where('status', 'pending')
            ->first();

        if (! $order) {
            return;
        }

        app(SendOrderToKitchenAction::class)->execute($order);

        Notification::make()
            ->title("Order #{$order->order_number} sent to kitchen")
            ->success()
            ->send();
    }

    // ── Payment ──────────────────────────────────────────────────────────────

    public function processTablePayment(
        int $sessionId,
        string $method,
        string $amountUsd = '0',
        string $amountKhr = '0',
        string $amountOther = '0',
    ): void {
        $session = TableSession::with('table')->find($sessionId);

        if (! $session) {
            return;
        }

        $order = Order::where('session_id', $sessionId)
            ->whereNotIn('status', ['voided'])
            ->first();

        if (! $order) {
            Notification::make()->title('No orders found for this table.')->warning()->send();

            return;
        }

        $subtotal = Order::where('session_id', $sessionId)
            ->whereNotIn('status', ['voided'])
            ->with('items')
            ->get()
            ->flatMap->items
            ->sum(fn ($i) => $i->unit_price_usd * $i->quantity);

        $rate = ExchangeRate::where('owner_id', $order->store->owner_id)
            ->latest('effective_from')
            ->value('rate') ?? 4100;

        app(ProcessPaymentAction::class)->execute($order, [
            'subtotal_usd'        => (string) $subtotal,
            'exchange_rate'       => $rate,
            'method'              => $method,
            'amount_received_usd' => $amountUsd,
            'amount_received_khr' => $amountKhr,
            'amount_received'     => $amountOther,
        ]);

        Notification::make()
            ->title('Payment processed')
            ->body('Table '.$session->table->number.' has been closed.')
            ->success()
            ->send();
    }

    // ── Data builders ────────────────────────────────────────────────────────

    /** @return array<int, array<string, mixed>> */
    public function getShiftData(): array
    {
        $storeIds = $this->storeIds();

        $stores = Store::whereIn('id', $storeIds)->get();

        // Single query for all active shifts keyed by store_id
        $shifts = Shift::whereIn('store_id', $storeIds)
            ->whereNull('closed_at')
            ->get()
            ->keyBy('store_id');

        // Single query for open table session counts per store
        $openCounts = TableSession::whereIn('store_id', $storeIds)
            ->where('status', 'open')
            ->selectRaw('store_id, count(*) as cnt')
            ->groupBy('store_id')
            ->pluck('cnt', 'store_id');

        // Single query for unpaid table counts per store
        $unpaidCounts = TableSession::whereIn('store_id', $storeIds)
            ->where('status', 'open')
            ->whereHas('invoice', fn ($q) => $q->where('status', 'issued'))
            ->selectRaw('store_id, count(*) as cnt')
            ->groupBy('store_id')
            ->pluck('cnt', 'store_id');

        return $stores->map(function (Store $store) use ($shifts, $openCounts, $unpaidCounts): array {
            $shift = $shifts->get($store->id);

            $revenueToday = $shift
                ? Invoice::where('store_id', $store->id)
                    ->where('status', 'paid')
                    ->where('paid_at', '>=', $shift->opened_at)
                    ->sum('total_usd')
                : 0;

            return [
                'store_id'       => $store->id,
                'store_name'     => $store->name,
                'is_open'        => $shift !== null,
                'opened_at'      => $shift?->opened_at?->diffForHumans(),
                'opened_at_full' => $shift?->opened_at?->format('g:i A'),
                'revenue_today'  => round((float) $revenueToday, 2),
                'open_tables'    => (int) $openCounts->get($store->id, 0),
                'unpaid_tables'  => (int) $unpaidCounts->get($store->id, 0),
            ];
        })->values()->all();
    }

    public function getTables(): Collection
    {
        $storeIds = $this->storeIds();

        return RestaurantTable::whereIn('store_id', $storeIds)
            ->with([
                'zone',
                'store',
                'sessions' => fn ($q) => $q->where('status', 'open')
                    ->with([
                        'orders' => fn ($q) => $q->with(['items', 'kitchenTickets']),
                        'invoice.payments',
                    ]),
            ])
            ->where('is_active', true)
            ->orderBy('zone_id')
            ->orderBy('number')
            ->get()
            ->map(fn (RestaurantTable $table) => $this->buildTableData($table));
    }

    /** @return array<string, mixed> */
    private function buildTableData(RestaurantTable $table): array
    {
        $session = $table->sessions->first();

        return [
            'id'       => $table->id,
            'number'   => $table->number,
            'zone'     => $table->zone?->name,
            'store'    => $table->store->name,
            'store_id' => $table->store_id,
            'status'   => $this->resolveStatus($session),
            'session'  => $session ? $this->buildSessionData($session) : null,
        ];
    }

    /** @return array<string, mixed> */
    private function buildSessionData(TableSession $session): array
    {
        $itemsTotal = $session->orders
            ->flatMap->items
            ->sum(fn ($i) => $i->unit_price_usd * $i->quantity);

        $totalUsd = $session->invoice?->total_usd ?? $itemsTotal;

        $invoice = $session->invoice;
        $invoiceUrl = $invoice
            ? InvoiceResource::getUrl('view', ['record' => $invoice->id])
            : null;

        return [
            'id'          => $session->id,
            'duration'    => $session->opened_at->diffForHumans(short: true),
            'order_count' => $session->orders->count(),
            'total_usd'   => round((float) $totalUsd, 2),
            'invoice'     => $invoice ? [
                'id'     => $invoice->id,
                'status' => $invoice->status,
                'url'    => $invoiceUrl,
            ] : null,
            'orders' => $session->orders->map(fn ($o) => [
                'id'           => $o->id,
                'order_number' => $o->order_number,
                'status'       => $o->status,
                'placed_at'    => $o->placed_at->diffForHumans(),
                'items'        => $o->items->map(fn ($i) => [
                    'name_en'       => $i->name_en,
                    'size_label'    => $i->size_label,
                    'quantity'      => $i->quantity,
                    'unit_price_usd' => (float) $i->unit_price_usd,
                    'notes'         => $i->notes,
                ])->values()->all(),
            ])->values()->all(),
        ];
    }

    private function resolveStatus(?TableSession $session): string
    {
        if (! $session) {
            return 'available';
        }

        $invoice = $session->invoice;

        if ($invoice && in_array($invoice->status, ['issued', 'paid'])) {
            return 'invoiced';
        }

        $allTickets = $session->orders->flatMap(fn ($o) => $o->kitchenTickets);

        if ($allTickets->isNotEmpty() && $allTickets->every(fn ($t) => $t->status === 'ready')) {
            return 'ready';
        }

        return 'occupied';
    }
}
