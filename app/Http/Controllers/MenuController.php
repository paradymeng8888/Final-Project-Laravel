<?php

namespace App\Http\Controllers;

use App\Actions\Orders\PlaceOrderAction;
use App\Models\Category;
use App\Models\ExchangeRate;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Models\TableSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class MenuController extends Controller
{
    public function show(string $qrToken): View|RedirectResponse
    {
        $table = RestaurantTable::with('store')
            ->where('qr_token', $qrToken)
            ->where('is_active', true)
            ->firstOrFail();

        // Find or auto-create a session when a shift is open
        $session = TableSession::where('table_id', $table->id)
            ->where('status', 'open')
            ->first();

        if (! $session) {
            $shiftOpen = \App\Models\Shift::where('store_id', $table->store_id)
                ->whereNull('closed_at')
                ->exists();

            if (! $shiftOpen) {
                return view('menu.table-closed', ['table' => $table, 'store' => $table->store]);
            }

            $session = TableSession::create([
                'store_id'  => $table->store_id,
                'table_id'  => $table->id,
                'status'    => 'open',
                'opened_at' => now(),
            ]);
        }

        $store = $table->store;

        $categories = Category::with(['menuItems' => function ($q): void {
            $q->where('is_available', true)
                ->whereNull('deleted_at')
                ->with('sizes')
                ->orderBy('name_en');
        }])
            ->where('owner_id', $store->owner_id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->filter(fn ($cat) => $cat->menuItems->isNotEmpty());

        $exchangeRate = ExchangeRate::where('owner_id', $store->owner_id)
            ->whereNull('effective_to')
            ->orderByDesc('effective_from')
            ->value('usd_to_khr') ?? 4100;

        return view('menu.show', compact('table', 'store', 'categories', 'exchangeRate'));
    }

    public function order(string $qrToken, Request $request): JsonResponse
    {
        $table = RestaurantTable::with('store')
            ->where('qr_token', $qrToken)
            ->where('is_active', true)
            ->firstOrFail();

        // Ensure an open session exists — auto-create if a shift is running
        $sessionExists = TableSession::where('table_id', $table->id)
            ->where('status', 'open')
            ->exists();

        if (! $sessionExists) {
            $shiftOpen = \App\Models\Shift::where('store_id', $table->store_id)
                ->whereNull('closed_at')
                ->exists();

            if (! $shiftOpen) {
                return response()->json(
                    ['message' => 'This table is not open for ordering. Please ask your server.'],
                    Response::HTTP_FORBIDDEN
                );
            }

            TableSession::create([
                'store_id'  => $table->store_id,
                'table_id'  => $table->id,
                'status'    => 'open',
                'opened_at' => now(),
            ]);
        }

        $validated = $request->validate([
            'items'                  => ['required', 'array', 'min:1'],
            'items.*.menu_item_id'   => ['required', 'integer', 'exists:menu_items,id'],
            'items.*.qty'            => ['required', 'integer', 'min:1', 'max:50'],
            'items.*.unit_price_usd' => ['required', 'numeric', 'min:0'],
            'items.*.name_en'        => ['required', 'string', 'max:200'],
            'items.*.name_kh'        => ['nullable', 'string', 'max:200'],
            'items.*.size'           => ['nullable', 'string', 'max:10'],
            'items.*.notes'          => ['nullable', 'string', 'max:500'],
            'notes'                  => ['nullable', 'string', 'max:1000'],
            'lat'                    => ['nullable', 'numeric', 'between:-90,90'],
            'lng'                    => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        // GPS distance gate — only enforced when store has coordinates AND client provided GPS
        if ($table->store->latitude && $table->store->longitude
            && ! empty($validated['lat']) && ! empty($validated['lng'])) {
            $distanceMeters = $this->haversineMeters(
                (float) $validated['lat'],
                (float) $validated['lng'],
                (float) $table->store->latitude,
                (float) $table->store->longitude,
            );

            if ($distanceMeters > 500) {
                return response()->json(
                    ['message' => 'You must be within the restaurant to place an order.'],
                    Response::HTTP_FORBIDDEN
                );
            }
        }

        app(PlaceOrderAction::class)->execute($table, $validated);

        return response()->json(['message' => 'Order placed successfully.'], Response::HTTP_CREATED);
    }

    private function haversineMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $R = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return $R * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    public function printOrder(Order $order): View
    {
        $order->load(['items', 'store', 'session.table']);

        return view('orders.print', compact('order'));
    }
}
