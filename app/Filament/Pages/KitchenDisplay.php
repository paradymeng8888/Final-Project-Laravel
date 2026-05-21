<?php

namespace App\Filament\Pages;

use App\Models\KitchenStation;
use App\Models\KitchenTicket;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;

class KitchenDisplay extends Page
{
    protected string $view = 'filament.pages.kitchen-display';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFire;

    protected static ?string $navigationLabel = 'Kitchen Display';

    protected static string|\UnitEnum|null $navigationGroup = 'Operations';

    protected static ?int $navigationSort = 10;

    protected ?string $heading = 'Kitchen Display';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user?->hasAnyRole(['super_admin', 'owner', 'store_admin', 'kitchen'])
            || $user?->storeStaff()
                ->where('is_active', true)
                ->where('role', 'manager')
                ->exists();
    }

    public static function getNavigationBadge(): ?string
    {
        $storeIds = auth()->user()?->accessibleStoreIds() ?? collect();

        $count = KitchenTicket::whereIn('status', ['pending', 'preparing'])
            ->whereHas('order', fn ($q) => $q->whereIn('store_id', $storeIds))
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): string
    {
        return 'Active kitchen tickets';
    }

    public function getStations(): Collection
    {
        $storeIds = auth()->user()->accessibleStoreIds();

        return KitchenStation::whereIn('store_id', $storeIds)
            ->with(['kitchenTickets' => function ($query): void {
                $query->whereIn('status', ['pending', 'preparing'])
                    ->with(['order.session.table', 'items.orderItem'])
                    ->orderBy('created_at');
            }])
            ->get();
    }

    private function findAccessibleTicket(int $ticketId): ?KitchenTicket
    {
        $storeIds = auth()->user()->accessibleStoreIds();

        return KitchenTicket::whereHas('order', fn ($q) => $q->whereIn('store_id', $storeIds))
            ->find($ticketId);
    }

    public function startPreparing(int $ticketId): void
    {
        $ticket = $this->findAccessibleTicket($ticketId);

        if ($ticket && $ticket->status === 'pending') {
            $ticket->update(['status' => 'preparing']);
        }
    }

    public function markReady(int $ticketId): void
    {
        $ticket = $this->findAccessibleTicket($ticketId);

        if (! $ticket || $ticket->status !== 'preparing') {
            return;
        }

        $ticket->update(['status' => 'ready', 'ready_at' => now()]);

        $order = $ticket->order;
        $allReady = $order->kitchenTickets()
            ->whereNotIn('status', ['ready'])
            ->doesntExist();

        if ($allReady) {
            $order->update(['status' => 'ready']);
        }
    }
}
