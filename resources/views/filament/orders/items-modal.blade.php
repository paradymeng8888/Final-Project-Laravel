<div x-data>

    {{-- Print Button --}}
    <div class="mb-3 flex justify-end">
        <button
            type="button"
            x-on:click="window.open('{{ route('orders.print', $order) }}', '_blank', 'width=440,height=700')"
            class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.75 19.817m.001 0H17.25m-10.5 0 .36-5.988m10.14 5.988-.36-5.988m0 0c.24.03.48.062.72.096M6.75 19.817H3.75a.75.75 0 0 1-.75-.75V8.25a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 .75.75v10.817a.75.75 0 0 1-.75.75H17.25" />
            </svg>
            Print
        </button>
    </div>

    {{-- Receipt (also used as print source) --}}
    <div x-ref="receipt" class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700">

        {{-- Receipt Header --}}
        <div class="bg-gray-50 px-4 py-3 dark:bg-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-widest text-gray-400 dark:text-gray-500">Order</p>
                    <p class="text-lg font-bold text-gray-900 dark:text-white">#{{ $order->order_number }}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs font-medium uppercase tracking-widest text-gray-400 dark:text-gray-500">Table</p>
                    <p class="text-lg font-bold text-gray-900 dark:text-white">
                        {{ $order->session?->table?->number ?? '—' }}
                    </p>
                </div>
            </div>
            <div class="mt-2 flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                <span>{{ $order->store->name }}</span>
                <span>{{ $order->placed_at?->format('d M Y, H:i') }}</span>
            </div>
        </div>

        <div class="border-t border-dashed border-gray-200 dark:border-gray-700"></div>

        {{-- Items --}}
        @forelse ($order->items as $item)
            <div class="px-4 py-3 {{ !$loop->last ? 'border-b border-gray-100 dark:border-gray-700/60' : '' }}">
                <div class="flex items-start gap-3">
                    <div class="mt-0.5 shrink-0">
                        @php
                            $statusColor = match($item->status) {
                                'pending'   => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-400',
                                'preparing' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-400',
                                'ready'     => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-400',
                                'served'    => 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400',
                                'cancelled' => 'bg-red-100 text-red-600 dark:bg-red-900/40 dark:text-red-400',
                                default     => 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400',
                            };
                        @endphp
                        <span class="inline-block rounded-full px-2 py-0.5 text-xs font-medium capitalize {{ $statusColor }}">
                            {{ $item->status }}
                        </span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="font-medium leading-tight text-gray-900 dark:text-white">
                            {{ $item->name_en }}
                            @if ($item->size_label)
                                <span class="text-xs font-normal text-gray-400">({{ $item->size_label }})</span>
                            @endif
                        </p>
                        @if ($item->name_kh && $item->name_kh !== $item->name_en)
                            <p class="text-xs text-gray-400 dark:text-gray-500">{{ $item->name_kh }}</p>
                        @endif
                        @if ($item->notes)
                            <p class="mt-0.5 text-xs italic text-gray-400">📝 {{ $item->notes }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 text-right">
                        <p class="text-xs text-gray-400 dark:text-gray-500">
                            {{ $item->quantity }} × ${{ number_format($item->unit_price_usd, 2) }}
                        </p>
                        <p class="font-semibold text-gray-900 dark:text-white">
                            ${{ number_format($item->unit_price_usd * $item->quantity, 2) }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="px-4 py-8 text-center text-sm text-gray-400">No items found.</div>
        @endforelse

        <div class="border-t border-dashed border-gray-200 dark:border-gray-700"></div>

        {{-- Total --}}
        @if ($order->items->isNotEmpty())
            @php $total = $order->items->sum(fn ($i) => $i->unit_price_usd * $i->quantity); @endphp
            <div class="bg-gray-50 px-4 py-3 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Total</span>
                    <span class="text-xl font-bold text-gray-900 dark:text-white">${{ number_format($total, 2) }}</span>
                </div>
                <div class="mt-0.5 flex justify-end">
                    <span class="text-xs text-gray-400 dark:text-gray-500">≈ ៛{{ number_format($total * 4100, 0) }}</span>
                </div>
            </div>
        @endif

        {{-- Order Notes --}}
        @if ($order->notes)
            <div class="border-t border-dashed border-gray-200 px-4 py-3 dark:border-gray-700">
                <p class="text-xs font-medium uppercase tracking-widest text-gray-400 dark:text-gray-500">Order Notes</p>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">{{ $order->notes }}</p>
            </div>
        @endif

    </div>
</div>
