<?php

namespace App\Actions\Orders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RestaurantTable;
use App\Models\Store;
use App\Models\TableSession;
use Illuminate\Support\Facades\DB;

class PlaceOrderAction
{
    /**
     * Open (or reuse) a table session and place a new order with its items.
     *
     * Order numbers are scoped per store and generated inside the transaction
     * to prevent gaps under concurrent requests.
     *
     * @param  array{
     *     items: array<array{
     *         menu_item_id: int,
     *         qty: int,
     *         unit_price_usd: float,
     *         name_en: string,
     *         name_kh?: string|null,
     *         size?: string|null,
     *         notes?: string|null,
     *     }>,
     *     notes?: string|null,
     *     lat?: float|null,
     *     lng?: float|null,
     * } $validated
     */
    public function execute(RestaurantTable $table, array $validated): Order
    {
        return DB::transaction(function () use ($table, $validated): Order {
            $store = $table->store;

            $session = TableSession::firstOrCreate(
                ['table_id' => $table->id, 'status' => 'open'],
                ['store_id' => $store->id, 'opened_at' => now()]
            );

            $distanceM = $this->computeDistance($store, $validated);

            $order = Order::create([
                'session_id'          => $session->id,
                'store_id'            => $store->id,
                'order_number'        => $this->nextOrderNumber($store->id),
                'status'              => 'pending',
                'placed_by'           => 'customer',
                'notes'               => $validated['notes'] ?? null,
                'placed_at'           => now(),
                'customer_lat'        => $validated['lat'] ?? null,
                'customer_lng'        => $validated['lng'] ?? null,
                'customer_distance_m' => $distanceM,
            ]);

            foreach ($validated['items'] as $item) {
                OrderItem::create([
                    'order_id'       => $order->id,
                    'menu_item_id'   => $item['menu_item_id'],
                    'name_en'        => $item['name_en'],
                    'name_kh'        => $item['name_kh'] ?? $item['name_en'],
                    'size_label'     => $item['size'] ?? null,
                    'unit_price_usd' => $item['unit_price_usd'],
                    'quantity'       => $item['qty'],
                    'status'         => 'pending',
                    'notes'          => $item['notes'] ?? null,
                ]);
            }

            return $order;
        });
    }

    /**
     * Compute distance in metres between the store and the customer.
     * Returns null if either side has no coordinates.
     */
    private function computeDistance(Store $store, array $validated): ?int
    {
        if (
            blank($store->latitude) || blank($store->longitude) ||
            blank($validated['lat'] ?? null) || blank($validated['lng'] ?? null)
        ) {
            return null;
        }

        $lat1 = (float) $store->latitude;
        $lng1 = (float) $store->longitude;
        $lat2 = (float) $validated['lat'];
        $lng2 = (float) $validated['lng'];

        $r    = 6371000; // Earth radius in metres
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a    = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return (int) round($r * 2 * atan2(sqrt($a), sqrt(1 - $a)));
    }

    private function nextOrderNumber(int $storeId): int
    {
        // Lock the max row to prevent duplicate order numbers under concurrent requests
        return (int) Order::where('store_id', $storeId)
            ->lockForUpdate()
            ->max('order_number') + 1;
    }
}
