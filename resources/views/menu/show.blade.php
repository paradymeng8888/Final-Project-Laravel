@extends('layouts.guest')

@section('title', $store->name . ' — Menu')

@section('content')
<div
    x-data="menuApp()"
    x-init="init()"
    class="min-h-full bg-gray-50"
    style="--brand: {{ $store->brand_color ?? '#f59e0b' }}; --brand-light: {{ $store->brand_color ?? '#f59e0b' }}1a"
>
<style>
    .bg-brand   { background-color: var(--brand) !important; }
    .text-brand { color: var(--brand) !important; }
    .border-brand { border-color: var(--brand) !important; }
    .ring-brand { --tw-ring-color: var(--brand) !important; }
    .hover-brand:hover { background-color: var(--brand); filter: brightness(0.9); }
    .bg-brand-light { background-color: color-mix(in srgb, var(--brand) 10%, white) !important; }
    .text-brand-dark { color: color-mix(in srgb, var(--brand) 80%, black) !important; }
</style>
    {{-- Sticky Header --}}
    <header class="sticky top-0 z-40 bg-white border-b border-gray-100 shadow-sm">
        <div class="mx-auto max-w-2xl px-4">
            <div class="flex h-14 items-center justify-between gap-3">
                <div class="flex items-center gap-2 min-w-0">
                    @if ($store->logo)
                        <img src="{{ Storage::url($store->logo) }}" alt="{{ $store->name }}"
                             class="h-8 w-8 shrink-0 rounded-lg object-cover shadow-sm">
                    @else
                        <div class="bg-brand flex h-8 w-8 shrink-0 items-center justify-center rounded-lg">
                            <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-8-6h16"/>
                            </svg>
                        </div>
                    @endif
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-gray-900">{{ $store->name }}</p>
                        <p class="text-xs text-gray-500">Table {{ $table->number }}</p>
                    </div>
                </div>
                <button
                    @click="cartOpen = true"
                    class="bg-brand hover-brand relative flex items-center gap-2 rounded-xl px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition-colors"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
                    </svg>
                    <span x-text="totalQuantity()"></span>
                    <template x-if="totalQuantity() > 0">
                        <span class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-xs font-bold text-white" x-text="totalQuantity()"></span>
                    </template>
                </button>
            </div>
        </div>

        {{-- Category tabs --}}
        <div class="border-t border-gray-50">
            <div class="mx-auto max-w-2xl px-4">
                <div class="flex gap-1 overflow-x-auto py-2 scrollbar-hide">
                    @foreach ($categories as $category)
                        <button
                            @click="activeCategory = {{ $category->id }}"
                            :class="activeCategory === {{ $category->id }}
                                ? 'text-white shadow-sm'
                                : 'text-gray-600 hover:bg-gray-100'"
                            :style="activeCategory === {{ $category->id }} ? 'background-color: var(--brand)' : ''"
                            class="shrink-0 rounded-lg px-3.5 py-1.5 text-xs font-semibold transition-all"
                        >
                            {{ app()->getLocale() === 'kh' ? $category->name_kh : $category->name_en }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </header>

    {{-- Location status banner (only visible when store has GPS set) --}}
    @if ($store->latitude && $store->longitude)
    <div
        x-show="locationStatus !== 'ok'"
        x-transition
        class="mx-auto max-w-2xl px-4 pt-3"
        x-cloak
    >
        {{-- Checking --}}
        <template x-if="locationStatus === null">
            <div class="flex items-center gap-2.5 rounded-xl bg-blue-50 px-4 py-2.5 text-xs font-semibold text-blue-700 ring-1 ring-blue-100">
                <svg class="h-3.5 w-3.5 animate-spin shrink-0" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                </svg>
                Checking your location…
            </div>
        </template>
        {{-- Too far --}}
        <template x-if="locationStatus === 'far'">
            <div class="flex items-center gap-2.5 rounded-xl bg-red-50 px-4 py-2.5 text-xs font-semibold text-red-700 ring-1 ring-red-100">
                <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                </svg>
                You appear to be too far from the restaurant. Please order at the table.
            </div>
        </template>
        {{-- GPS denied --}}
        <template x-if="locationStatus === 'denied'">
            <div class="rounded-xl bg-orange-50 px-4 py-3 ring-1 ring-orange-100">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="h-4 w-4 shrink-0 text-orange-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                    </svg>
                    <span class="text-xs font-bold text-orange-700">Location access required</span>
                </div>
                <p class="text-xs text-orange-600 leading-relaxed mb-2">
                    To order, please enable location:
                </p>
                <ul class="text-xs text-orange-600 space-y-0.5 mb-3 pl-3 list-disc">
                    <li><strong>Android:</strong> tap the lock icon in the address bar → Location → Allow</li>
                    <li><strong>iPhone:</strong> Settings → Safari → Location → Allow</li>
                </ul>
                <button
                    @click="locationStatus = null; _captureGps()"
                    class="w-full rounded-lg bg-orange-500 py-2 text-xs font-bold text-white"
                >
                    Tap here after allowing, then retry
                </button>
            </div>
        </template>
    </div>
    @endif

    {{-- Menu Items --}}
    <main class="mx-auto max-w-2xl px-4 py-6">
        @foreach ($categories as $category)
            <div
                x-show="activeCategory === {{ $category->id }}"
                x-transition:enter="transition-opacity duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
            >
                <h2 class="mb-4 text-base font-bold text-gray-900">
                    {{ $category->name_en }}
                    @if ($category->name_kh)
                        <span class="ml-1 font-normal text-gray-400">/ {{ $category->name_kh }}</span>
                    @endif
                </h2>

                <div class="grid grid-cols-1 gap-3">
                    @foreach ($category->menuItems->where('is_available', true) as $item)
                        <div class="flex gap-4 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-100">
                            @if ($item->image_url)
                                <img src="{{ $item->image_url }}" alt="{{ $item->name_en }}"
                                     class="h-20 w-20 rounded-xl object-cover shrink-0">
                            @else
                                <div class="bg-brand-light flex h-20 w-20 shrink-0 items-center justify-center rounded-xl">
                                    <svg class="text-brand h-8 w-8 opacity-40" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.871c1.355 0 2.697.056 4.024.166C17.155 8.51 18 9.473 18 10.608v2.513M15 8.25v-1.5m-6 1.5v-1.5m12 9.75-1.5.75a3.354 3.354 0 0 1-3 0 3.354 3.354 0 0 1-3 0 3.354 3.354 0 0 1-3 0 3.354 3.354 0 0 1-3 0L3 18m0-10.125c0-.621.504-1.125 1.125-1.125h16.5c.621 0 1.125.504 1.125 1.125v2.25c0 .621-.504 1.125-1.125 1.125H4.125A1.125 1.125 0 0 1 3 10.125v-2.25Z"/>
                                    </svg>
                                </div>
                            @endif

                            <div class="flex flex-1 flex-col justify-between min-w-0">
                                <div>
                                    <h3 class="text-sm font-semibold text-gray-900 leading-tight">{{ $item->name_en }}</h3>
                                    @if ($item->name_kh)
                                        <p class="text-xs text-gray-400">{{ $item->name_kh }}</p>
                                    @endif
                                    @if ($item->description_en)
                                        <p class="mt-1 text-xs text-gray-500 leading-relaxed line-clamp-2">{{ $item->description_en }}</p>
                                    @endif
                                    @if ($item->prep_time_minutes > 0)
                                        <div class="mt-1 flex items-center gap-1 text-xs text-gray-400">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                            </svg>
                                            ~{{ $item->prep_time_minutes }} min
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-2 flex items-center justify-between">
                                    @if ($item->sizes->count() > 0)
                                        {{-- Item with sizes --}}
                                        <div class="flex flex-wrap gap-1">
                                            @foreach ($item->sizes->sortBy('sort_order') as $size)
                                                <button
                                                    @click="addToCart({{ $item->id }}, '{{ e($item->name_en) }}', '{{ e($item->name_kh ?? '') }}', {{ $size->base_price_usd }}, '{{ e($size->label) }}')"
                                                    class="bg-brand-light border-brand text-brand-dark rounded-lg border px-2.5 py-1 text-xs font-semibold transition-colors hover:opacity-80"
                                                >
                                                    {{ $size->label }} ${{ number_format($size->base_price_usd, 2) }}
                                                </button>
                                            @endforeach
                                        </div>
                                    @else
                                        {{-- Item without sizes --}}
                                        <span class="text-brand text-sm font-bold">${{ number_format($item->base_price_usd, 2) }}</span>
                                        <button
                                            @click="addToCart({{ $item->id }}, '{{ e($item->name_en) }}', '{{ e($item->name_kh ?? '') }}', {{ $item->base_price_usd }}, null)"
                                            class="bg-brand hover-brand flex h-8 w-8 items-center justify-center rounded-full text-white shadow-sm transition-colors"
                                        >
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </main>

    {{-- Cart Drawer --}}
    <div x-show="cartOpen" class="fixed inset-0 z-50 flex flex-col justify-end" x-cloak>
        {{-- Backdrop --}}
        <div
            x-show="cartOpen"
            x-transition:enter="transition-opacity duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="cartOpen = false"
            class="absolute inset-0 bg-black/40 backdrop-blur-sm"
        ></div>

        {{-- Sheet --}}
        <div
            x-show="cartOpen"
            x-transition:enter="transition-transform duration-300 ease-out"
            x-transition:enter-start="translate-y-full"
            x-transition:enter-end="translate-y-0"
            x-transition:leave="transition-transform duration-200 ease-in"
            x-transition:leave-start="translate-y-0"
            x-transition:leave-end="translate-y-full"
            class="relative mx-auto w-full max-w-2xl rounded-t-3xl bg-white shadow-2xl max-h-[85vh] flex flex-col"
        >
            {{-- Handle --}}
            <div class="flex justify-center pt-3 pb-1">
                <div class="h-1 w-10 rounded-full bg-gray-200"></div>
            </div>

            <div class="flex items-center justify-between px-5 pt-2 pb-4 border-b border-gray-100">
                <h2 class="text-lg font-bold text-gray-900">Your Order</h2>
                <button @click="cartOpen = false" class="rounded-full p-1.5 text-gray-400 hover:bg-gray-100 transition-colors">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Empty state --}}
            <template x-if="cart.length === 0">
                <div class="flex flex-col items-center justify-center py-16 text-center">
                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 mb-4">
                        <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-gray-700">Your cart is empty</p>
                    <p class="text-xs text-gray-400 mt-1">Add items from the menu above.</p>
                </div>
            </template>

            {{-- Cart Items --}}
            <template x-if="cart.length > 0">
                <div class="flex flex-col flex-1 overflow-hidden">
                    <div class="flex-1 overflow-y-auto px-5 py-3 space-y-3">
                        <template x-for="(item, i) in cart" :key="i">
                            <div class="flex items-start gap-3">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-gray-900" x-text="item.name"></p>
                                    <p class="text-xs text-gray-400" x-text="item.nameKh || ''"></p>
                                    <template x-if="item.size">
                                        <span class="inline-block mt-0.5 rounded-md bg-gray-100 px-1.5 py-0.5 text-xs font-medium text-gray-600" x-text="'Size: ' + item.size"></span>
                                    </template>
                                    <template x-if="item.notes !== undefined">
                                        <input
                                            type="text"
                                            x-model="item.notes"
                                            placeholder="Add a note..."
                                            class="ring-brand border-brand mt-1.5 w-full rounded-lg border border-gray-200 bg-gray-50 px-2.5 py-1.5 text-xs text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-1"
                                        >
                                    </template>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <p class="text-brand text-sm font-bold" x-text="'$' + (item.price * item.qty).toFixed(2)"></p>
                                    <div class="flex items-center gap-1">
                                        <button @click="decrement(i)" class="flex h-7 w-7 items-center justify-center rounded-full border border-gray-200 text-gray-500 hover:bg-gray-50 transition-colors">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/>
                                            </svg>
                                        </button>
                                        <span class="w-5 text-center text-sm font-semibold text-gray-900" x-text="item.qty"></span>
                                        <button @click="increment(i)" class="bg-brand hover-brand flex h-7 w-7 items-center justify-center rounded-full text-white transition-colors">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Order summary + submit --}}
                    <div class="border-t border-gray-100 px-5 pt-4 pb-6">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm text-gray-500">Subtotal</span>
                            <span class="text-sm font-semibold text-gray-900" x-text="'$' + cartTotal().toFixed(2)"></span>
                        </div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs text-gray-400">≈ KHR</span>
                            <span class="text-xs text-gray-400" x-text="(cartTotal() * {{ $exchangeRate }}).toLocaleString() + ' ៛'"></span>
                        </div>
                        <textarea
                            x-model="orderNotes"
                            rows="2"
                            placeholder="Order notes (optional)..."
                            class="ring-brand border-brand w-full resize-none rounded-xl border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-1 mb-3"
                        ></textarea>
                        <template x-if="locationStatus === 'far' || locationStatus === 'denied'">
                            <div class="w-full rounded-xl bg-gray-100 py-3.5 text-center text-sm font-bold text-gray-400 select-none">
                                <span x-text="locationStatus === 'far' ? 'Too far from restaurant' : 'Location access required'"></span>
                            </div>
                        </template>
                        <template x-if="locationStatus !== 'far' && locationStatus !== 'denied'">
                            <button
                                @click="placeOrder"
                                :disabled="isSubmitting || cart.length === 0 || locationStatus === null"
                                :class="isSubmitting || locationStatus === null ? 'opacity-60 cursor-not-allowed' : ''"
                                class="bg-brand hover-brand w-full rounded-xl py-3.5 text-sm font-bold text-white shadow-sm transition-colors disabled:opacity-60"
                            >
                                <template x-if="!isSubmitting && locationStatus !== null">
                                    <span x-text="'Place Order · $' + cartTotal().toFixed(2)"></span>
                                </template>
                                <template x-if="!isSubmitting && locationStatus === null">
                                    <span class="flex items-center justify-center gap-2">
                                        <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                                        </svg>
                                        Checking location…
                                    </span>
                                </template>
                                <template x-if="isSubmitting">
                                    <span class="flex items-center justify-center gap-2">
                                        <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                                        </svg>
                                        Placing order…
                                    </span>
                                </template>
                            </button>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Success Toast --}}
    <div
        x-show="successMsg"
        x-transition:enter="transition-all duration-300"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition-all duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed bottom-6 left-1/2 z-50 -translate-x-1/2 flex items-center gap-3 rounded-2xl bg-gray-900 px-5 py-3.5 text-white shadow-xl"
        x-cloak
    >
        <div class="flex h-7 w-7 items-center justify-center rounded-full bg-green-500">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
            </svg>
        </div>
        <p class="text-sm font-semibold" x-text="successMsg"></p>
    </div>
</div>

@push('scripts')
<script>
function menuApp() {
    return {
        activeCategory: {{ $categories->first()?->id ?? 'null' }},
        cart: [],
        cartOpen: false,
        orderNotes: '',
        isSubmitting: false,
        successMsg: null,
        _gps: null, // cached GPS coords, null = not yet captured, false = denied/unavailable
        // null = checking, 'ok' = in range (or no store GPS), 'far' = too far, 'denied' = GPS denied
        locationStatus: {{ $store->latitude && $store->longitude ? 'null' : "'ok'" }},
        _storeLat: {{ $store->latitude ?? 'null' }},
        _storeLng: {{ $store->longitude ?? 'null' }},

        init() {
            this.activeCategory = {{ $categories->first()?->id ?? 'null' }};
            this._captureGps();
        },

        _haversineMeters(lat1, lon1, lat2, lon2) {
            const R = 6371000;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) ** 2
                + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180)
                * Math.sin(dLon / 2) ** 2;
            return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        },

        _captureGps() {
            // No store GPS configured — skip check entirely
            if (this._storeLat === null || this._storeLng === null) {
                this.locationStatus = 'ok';
                return;
            }
            // Geolocation requires HTTPS — skip check on plain HTTP (e.g. local network)
            if (! window.isSecureContext) {
                this.locationStatus = 'ok';
                return;
            }
            if (! ('geolocation' in navigator)) {
                this._gps = false;
                this.locationStatus = 'denied';
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    this._gps = { lat: pos.coords.latitude, lng: pos.coords.longitude };
                    const dist = this._haversineMeters(
                        this._gps.lat, this._gps.lng,
                        this._storeLat, this._storeLng
                    );
                    this.locationStatus = dist <= 500 ? 'ok' : 'far';
                },
                () => {
                    this._gps = false;
                    this.locationStatus = 'denied';
                },
                { timeout: 10000, maximumAge: 60000, enableHighAccuracy: true }
            );
        },

        addToCart(itemId, name, nameKh, price, size) {
            const key = `${itemId}-${size ?? 'default'}`;
            const existing = this.cart.find(i => i.key === key);
            if (existing) {
                existing.qty++;
            } else {
                this.cart.push({ key, itemId, name, nameKh, price, size, qty: 1, notes: '' });
            }
        },

        increment(i) {
            this.cart[i].qty++;
        },

        decrement(i) {
            if (this.cart[i].qty > 1) {
                this.cart[i].qty--;
            } else {
                this.cart.splice(i, 1);
            }
        },

        totalQuantity() {
            return this.cart.reduce((sum, i) => sum + i.qty, 0);
        },

        cartTotal() {
            return this.cart.reduce((sum, i) => sum + (i.price * i.qty), 0);
        },

        async placeOrder() {
            if (this.cart.length === 0 || this.isSubmitting) return;
            this.isSubmitting = true;
            try {
                const payload = {
                    items: this.cart.map(i => ({
                        menu_item_id: i.itemId,
                        size: i.size,
                        qty: i.qty,
                        notes: i.notes,
                        unit_price_usd: i.price,
                        name_en: i.name,
                        name_kh: i.nameKh,
                    })),
                    notes: this.orderNotes,
                    lat: this._gps ? this._gps.lat : null,
                    lng: this._gps ? this._gps.lng : null,
                };
                const response = await window.axios.post('{{ route('menu.order', $table->qr_token) }}', payload);
                this.cart = [];
                this.orderNotes = '';
                this.cartOpen = false;
                this.showSuccess('Order placed! We\'ll bring it to your table shortly.');
            } catch (e) {
                const msg = e?.response?.data?.message ?? 'Something went wrong. Please try again.';
                this.showSuccess(msg);
            } finally {
                this.isSubmitting = false;
            }
        },

        showSuccess(msg) {
            this.successMsg = msg;
            setTimeout(() => { this.successMsg = null; }, 3500);
        },
    };
}
</script>
@endpush
@endsection
