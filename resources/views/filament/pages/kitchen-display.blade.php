<x-filament-panels::page>
<style>
    .kd-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
        align-items: start;
    }
    .kd-station {
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #e5e7eb;
        background: #fff;
    }
    .dark .kd-station { background: #1e293b; border-color: #334155; }

    .kd-station-head {
        padding: 12px 16px;
        background: #f97316;
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .kd-station-name { font-size: 14px; font-weight: 700; letter-spacing: .02em; }
    .kd-station-count {
        font-size: 11px;
        background: rgba(255,255,255,.25);
        padding: 2px 8px;
        border-radius: 999px;
        font-weight: 600;
    }

    .kd-ticket {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        transition: background .15s;
    }
    .dark .kd-ticket { border-bottom-color: #334155; }
    .kd-ticket.preparing { background: #fefce8; }
    .dark .kd-ticket.preparing { background: rgba(234,179,8,.08); }

    .kd-ticket-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 8px;
    }
    .kd-order-num { font-size: 15px; font-weight: 800; color: #0f172a; }
    .dark .kd-order-num { color: #f1f5f9; }
    .kd-table-num { font-size: 11px; color: #64748b; margin-top: 1px; }
    .dark .kd-table-num { color: #94a3b8; }
    .kd-elapsed { font-size: 11px; color: #94a3b8; }

    .kd-status-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
    }
    .kd-status-badge.pending { background: #fef3c7; color: #92400e; }
    .kd-status-badge.preparing { background: #fde68a; color: #78350f; }

    .kd-items { list-style: none; padding: 0; margin: 0 0 12px; }
    .kd-item {
        display: flex;
        gap: 8px;
        align-items: baseline;
        padding: 3px 0;
        font-size: 13px;
        color: #1e293b;
        border-bottom: 1px dashed #f1f5f9;
    }
    .dark .kd-item { color: #e2e8f0; border-bottom-color: #1e293b; }
    .kd-item:last-child { border-bottom: none; }
    .kd-item-qty {
        font-weight: 700;
        color: #f97316;
        min-width: 20px;
        font-size: 14px;
    }
    .kd-item-note { font-size: 11px; color: #94a3b8; display: block; padding-left: 28px; }

    .kd-btn {
        display: block;
        width: 100%;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
        cursor: pointer;
        border: none;
        transition: opacity .15s;
    }
    .kd-btn:hover { opacity: .85; }
    .kd-btn.start { background: #f97316; color: #fff; }
    .kd-btn.ready { background: #22c55e; color: #fff; }

    .kd-empty {
        padding: 24px 16px;
        text-align: center;
        font-size: 13px;
        color: #94a3b8;
    }

    .kd-refresh {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: #94a3b8;
        margin-bottom: 16px;
    }
    .kd-refresh-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        background: #22c55e;
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: .3; }
    }
</style>

<div wire:poll.10s>
    <div class="kd-refresh">
        <span class="kd-refresh-dot"></span>
        Auto-refreshes every 10 seconds
    </div>

    @php $stations = $this->getStations(); @endphp

    @if ($stations->isEmpty())
        <div style="padding:48px;text-align:center;color:#94a3b8">
            No kitchen stations configured for your stores.
        </div>
    @else
    <div class="kd-grid">
        @foreach ($stations as $station)
        <div class="kd-station">
            <div class="kd-station-head" style="background: {{ ['#f97316','#8b5cf6','#0ea5e9','#ef4444','#10b981'][$loop->index % 5] }}">
                <div>
                    <div class="kd-station-name">{{ $station->name }}</div>
                    @if ($station->name_kh)
                    <div style="font-size:11px;opacity:.75">{{ $station->name_kh }}</div>
                    @endif
                </div>
                <span class="kd-station-count">{{ $station->kitchenTickets->count() }} tickets</span>
            </div>

            @forelse ($station->kitchenTickets as $ticket)
            <div wire:key="ticket-{{ $ticket->id }}"
                 x-data="{ status: '{{ $ticket->status }}' }"
                 x-show="status !== 'ready'"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="kd-ticket"
                 :class="status">
                <div class="kd-ticket-top">
                    <div>
                        <div class="kd-order-num">#{{ $ticket->order->order_number }}</div>
                        <div class="kd-table-num">
                            Table {{ $ticket->order->session?->table?->number ?? '—' }}
                        </div>
                    </div>
                    <div style="text-align:right">
                        <span class="kd-status-badge" :class="status" x-text="status"></span>
                        <div class="kd-elapsed">{{ $ticket->created_at->diffForHumans(short: true) }}</div>
                    </div>
                </div>

                <ul class="kd-items">
                    @foreach ($ticket->items as $ticketItem)
                    @php $oi = $ticketItem->orderItem; @endphp
                    <li class="kd-item">
                        <span class="kd-item-qty">{{ $oi->quantity }}×</span>
                        <span>
                            {{ $oi->name_en }}
                            @if ($oi->size_label)
                                <span style="font-size:11px;color:#94a3b8">({{ $oi->size_label }})</span>
                            @endif
                        </span>
                    </li>
                    @if ($oi->notes)
                    <li><span class="kd-item-note">📝 {{ $oi->notes }}</span></li>
                    @endif
                    @endforeach
                </ul>

                <template x-if="status === 'pending'">
                    <button class="kd-btn start"
                        @click="status = 'preparing'; $wire.startPreparing({{ $ticket->id }})">
                        🔥 Start Preparing
                    </button>
                </template>
                <template x-if="status === 'preparing'">
                    <button class="kd-btn ready"
                        @click="status = 'ready'; $wire.markReady({{ $ticket->id }})">
                        ✓ Mark Ready
                    </button>
                </template>
            </div>
            @empty
            <div class="kd-empty">No active tickets</div>
            @endforelse
        </div>
        @endforeach
    </div>
    @endif
</div>
</x-filament-panels::page>
