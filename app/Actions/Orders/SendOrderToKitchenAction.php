<?php

namespace App\Actions\Orders;

use App\Models\KitchenTicket;
use App\Models\KitchenTicketItem;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class SendOrderToKitchenAction
{
    /**
     * Confirm an order and dispatch kitchen tickets grouped by station.
     *
     * Items with no kitchen station assigned are skipped — they don't need
     * kitchen preparation (e.g. bottled drinks served directly by staff).
     * Each station gets one ticket containing only its items.
     *
     * @return KitchenTicket[] tickets created, keyed by station ID
     */
    public function execute(Order $order): array
    {
        return DB::transaction(function () use ($order): array {
            $order->update(['status' => 'confirmed']);

            $byStation = $order->items()
                ->whereNotIn('status', ['voided'])
                ->with('menuItem')
                ->get()
                ->groupBy(fn ($item) => $item->menuItem?->kitchen_station_id);

            $tickets = [];

            foreach ($byStation as $stationId => $stationItems) {
                if (! $stationId) {
                    continue;
                }

                $ticket = KitchenTicket::create([
                    'order_id'           => $order->id,
                    'kitchen_station_id' => $stationId,
                    'status'             => 'pending',
                ]);

                $ticketItems = $stationItems->map(fn ($orderItem) => [
                    'kitchen_ticket_id' => $ticket->id,
                    'order_item_id'     => $orderItem->id,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ])->all();

                KitchenTicketItem::insert($ticketItems);

                $tickets[$stationId] = $ticket;
            }

            return $tickets;
        });
    }
}
