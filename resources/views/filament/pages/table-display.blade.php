<x-filament-panels::page>
<style>
    /* ── Grid ───────────────────────────────────────────────── */
    .td-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(150px,1fr)); gap:14px; }

    /* ── Shift bar ──────────────────────────────────────────── */
    .td-shift-bar { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:18px; }
    .td-shift-card {
        display:flex; align-items:center; gap:14px;
        padding:14px 18px; border-radius:14px; flex:1; min-width:240px;
        border:2px solid; position:relative; overflow:hidden;
    }
    .td-shift-card.open  { background:#f0fdf4; border-color:#10b981; }
    .td-shift-card.closed{ background:#f8fafc; border-color:#e2e8f0; }
    .dark .td-shift-card.open  { background:rgba(16,185,129,.08); border-color:#10b981; }
    .dark .td-shift-card.closed{ background:rgba(15,23,42,.4); border-color:#334155; }

    .td-shift-dot { width:10px;height:10px;border-radius:50%;flex-shrink:0; }
    .td-shift-dot.open  { background:#10b981; box-shadow:0 0 0 3px rgba(16,185,129,.25); animation:dot-pulse 2s infinite; }
    .td-shift-dot.closed{ background:#94a3b8; }

    .td-shift-name { font-size:13px;font-weight:800;color:#0f172a; }
    .dark .td-shift-name { color:#f1f5f9; }
    .td-shift-meta { font-size:11px;color:#64748b;margin-top:1px; }
    .dark .td-shift-meta { color:#94a3b8; }
    .td-shift-rev { font-size:16px;font-weight:900;color:#10b981;margin-left:auto;white-space:nowrap; }

    .td-shift-btn {
        padding:7px 14px; border-radius:8px; border:none; cursor:pointer;
        font-size:11px; font-weight:800; letter-spacing:.04em;
        transition:opacity .15s, transform .12s; white-space:nowrap;
    }
    .td-shift-btn:hover { opacity:.85; transform:translateY(-1px); }
    .td-shift-btn.open-btn  { background:#10b981; color:#fff; }
    .td-shift-btn.close-btn { background:#ef4444; color:#fff; }

    /* ── Stats bar ──────────────────────────────────────────── */
    .td-stats { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px; }
    .td-stat {
        display:flex; align-items:center; gap:10px;
        padding:12px 18px; border-radius:12px;
        background:#f8fafc; border:1px solid #e2e8f0;
        flex:1; min-width:100px;
    }
    .dark .td-stat { background:#1e293b; border-color:#334155; }
    .td-stat-num   { font-size:26px;font-weight:900;line-height:1; }
    .td-stat-label { font-size:10px;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.06em;margin-top:2px; }

    /* ── Zone header ────────────────────────────────────────── */
    .td-zone-label {
        font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#94a3b8;
        margin:24px 0 10px; display:flex; align-items:center; gap:10px;
    }
    .td-zone-label::after { content:'';flex:1;height:1px;background:#e2e8f0; }
    .dark .td-zone-label::after { background:#334155; }

    /* ── Table card ─────────────────────────────────────────── */
    .td-card {
        border-radius:16px; border:2px solid; padding:16px 12px 13px; cursor:pointer;
        transition:transform .18s cubic-bezier(.34,1.56,.64,1), box-shadow .18s;
        position:relative; display:flex; flex-direction:column; align-items:center; min-height:142px;
    }
    .td-card:hover { transform:translateY(-4px) scale(1.02); box-shadow:0 12px 32px rgba(0,0,0,.14); z-index:1; }
    .td-card.available { border-color:#10b981; background:#f0fdf4; }
    .td-card.occupied  { border-color:#f59e0b; background:#fffbeb; }
    .td-card.ready     { border-color:#3b82f6; background:#eff6ff; }
    .td-card.invoiced  { border-color:#8b5cf6; background:#faf5ff; }
    .dark .td-card.available { background:rgba(16,185,129,.08); }
    .dark .td-card.occupied  { background:rgba(245,158,11,.08); }
    .dark .td-card.ready     { background:rgba(59,130,246,.08); }
    .dark .td-card.invoiced  { background:rgba(139,92,246,.08); }

    .td-card.ready::before,.td-card.invoiced::before {
        content:''; position:absolute; inset:-4px; border-radius:18px; border:2px solid;
        opacity:0; animation:ring-pulse 2.5s ease-in-out infinite;
    }
    .td-card.ready::before   { border-color:#3b82f6; }
    .td-card.invoiced::before{ border-color:#8b5cf6; }
    @keyframes ring-pulse { 0%,100%{opacity:0;transform:scale(1);} 50%{opacity:.35;transform:scale(1.05);} }

    .td-num  { font-size:40px;font-weight:900;line-height:1;color:#0f172a;margin-bottom:2px; }
    .dark .td-num { color:#f1f5f9; }
    .td-tag  { font-size:10px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px; }

    .td-badge {
        display:inline-flex; align-items:center; gap:4px;
        padding:3px 10px; border-radius:999px;
        font-size:9px; font-weight:800; text-transform:uppercase; letter-spacing:.07em; white-space:nowrap;
    }
    .td-badge.available { background:#dcfce7;color:#166534; }
    .td-badge.occupied  { background:#fef3c7;color:#92400e; }
    .td-badge.ready     { background:#dbeafe;color:#1e40af; }
    .td-badge.invoiced  { background:#ede9fe;color:#6d28d9; }
    .dark .td-badge.available{ background:rgba(16,185,129,.2);color:#34d399; }
    .dark .td-badge.occupied { background:rgba(245,158,11,.2);color:#fbbf24; }
    .dark .td-badge.ready    { background:rgba(59,130,246,.2);color:#60a5fa; }
    .dark .td-badge.invoiced { background:rgba(139,92,246,.2);color:#a78bfa; }

    .td-meta { margin-top:8px;padding-top:8px;border-top:1px solid rgba(0,0,0,.06);font-size:10px;color:#64748b;text-align:center;width:100%; }
    .dark .td-meta { border-top-color:rgba(255,255,255,.06);color:#94a3b8; }
    .td-meta-total { font-size:14px;font-weight:800;color:#0f172a;line-height:1.2; }
    .dark .td-meta-total { color:#f1f5f9; }

    /* ── Overlays ───────────────────────────────────────────── */
    .td-overlay {
        position:fixed; inset:0; background:rgba(2,6,23,.6); backdrop-filter:blur(6px);
        z-index:9999; display:flex; align-items:center; justify-content:center;
        padding:16px; animation:fade-in .15s ease;
    }
    @keyframes fade-in { from{opacity:0;} to{opacity:1;} }

    .td-modal {
        background:#fff; border-radius:22px; width:100%; max-width:500px;
        max-height:88vh; overflow-y:auto;
        box-shadow:0 32px 80px rgba(0,0,0,.3);
        animation:slide-up .2s cubic-bezier(.34,1.56,.64,1);
    }
    @keyframes slide-up { from{transform:translateY(24px);opacity:0;} }
    .dark .td-modal { background:#1e293b; }

    .td-modal-head {
        padding:22px 24px 16px; border-bottom:1px solid #f1f5f9;
        display:flex; align-items:flex-start; justify-content:space-between;
        position:sticky; top:0; z-index:1;
        background:#fff; border-radius:22px 22px 0 0;
    }
    .dark .td-modal-head { background:#1e293b; border-bottom-color:#334155; }
    .td-modal-title { font-size:22px;font-weight:900;color:#0f172a; }
    .dark .td-modal-title { color:#f1f5f9; }
    .td-modal-sub { font-size:12px;color:#94a3b8;margin-top:2px; }

    .td-close-btn {
        width:34px;height:34px;border-radius:50%;background:#f1f5f9;border:none;cursor:pointer;
        display:flex;align-items:center;justify-content:center;
        font-size:14px;color:#64748b;transition:background .12s;flex-shrink:0;
    }
    .td-close-btn:hover { background:#e2e8f0; }
    .dark .td-close-btn { background:#334155;color:#94a3b8; }
    .dark .td-close-btn:hover { background:#475569; }

    .td-modal-body { padding:16px 24px 24px; }

    .td-summary { display:flex;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;margin-bottom:18px; }
    .dark .td-summary { border-color:#334155; }
    .td-summary-cell { flex:1;padding:12px 14px;text-align:center;border-right:1px solid #e2e8f0; }
    .dark .td-summary-cell { border-right-color:#334155; }
    .td-summary-cell:last-child { border-right:none; }
    .td-summary-val { font-size:18px;font-weight:900;color:#0f172a;line-height:1; }
    .dark .td-summary-val { color:#f1f5f9; }
    .td-summary-key { font-size:10px;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.06em;margin-top:3px; }

    .td-order-card { border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;margin-bottom:10px; }
    .dark .td-order-card { border-color:#334155; }
    .td-order-head { padding:9px 14px;background:#f8fafc;display:flex;align-items:center;justify-content:space-between; }
    .dark .td-order-head { background:#0f172a; }
    .td-order-num  { font-size:14px;font-weight:800;color:#0f172a; }
    .dark .td-order-num { color:#f1f5f9; }
    .td-order-time { font-size:11px;color:#94a3b8; }
    .td-order-status { font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;padding:2px 7px;border-radius:999px; }
    .td-order-status.pending   { background:#fef3c7;color:#92400e; }
    .td-order-status.confirmed { background:#dbeafe;color:#1e40af; }
    .td-order-status.ready     { background:#dcfce7;color:#166534; }
    .td-order-status.served    { background:#f1f5f9;color:#64748b; }

    .td-order-items { padding:4px 14px 8px; }
    .td-oi { display:flex;align-items:baseline;gap:8px;padding:5px 0;font-size:12px;color:#334155;border-bottom:1px dashed #f1f5f9; }
    .dark .td-oi { color:#cbd5e1;border-bottom-color:#1e293b; }
    .td-oi:last-child { border-bottom:none; }
    .td-oi-qty   { font-weight:800;color:#f97316;min-width:22px;font-size:13px; }
    .td-oi-price { margin-left:auto;font-size:11px;color:#64748b;white-space:nowrap; }
    .td-oi-note  { font-size:10px;color:#94a3b8;display:block; }

    .td-total { display:flex;justify-content:space-between;align-items:center;padding:14px 0 0;margin-top:4px;border-top:2px solid #e2e8f0; }
    .dark .td-total { border-top-color:#334155; }
    .td-total-label  { font-size:14px;font-weight:700;color:#64748b; }
    .td-total-amount { font-size:22px;font-weight:900;color:#0f172a; }
    .dark .td-total-amount { color:#f1f5f9; }

    .td-btn {
        display:flex;align-items:center;justify-content:center;gap:8px;
        width:100%;padding:13px;border-radius:12px;
        font-size:13px;font-weight:700;border:none;cursor:pointer;margin-top:10px;
        text-decoration:none;transition:opacity .15s,transform .12s;
    }
    .td-btn:hover { opacity:.9;transform:translateY(-1px); }
    .td-btn.pay   { background:#8b5cf6;color:#fff; }
    .td-btn.danger{ background:#ef4444;color:#fff; }

    .td-btn-hint { margin-top:10px;padding:10px 14px;border-radius:10px;background:#f8fafc;font-size:11px;color:#94a3b8;text-align:center; }
    .dark .td-btn-hint { background:#0f172a; }

    /* Close shift modal extras */
    .td-warn { display:flex;align-items:center;gap:10px;padding:12px 14px;border-radius:10px;background:#fef3c7;border:1px solid #fcd34d;margin-bottom:14px; }
    .dark .td-warn { background:rgba(251,191,36,.1);border-color:rgba(251,191,36,.3); }
    .td-warn-text { font-size:12px;font-weight:600;color:#92400e; }
    .dark .td-warn-text { color:#fbbf24; }

    .td-notes { width:100%;padding:10px 12px;border-radius:10px;border:1px solid #e2e8f0;font-size:13px;color:#0f172a;background:#fff;resize:vertical;min-height:72px;font-family:inherit; }
    .dark .td-notes { background:#0f172a;border-color:#334155;color:#f1f5f9; }
    .td-notes:focus { outline:none;border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.15); }
    .td-notes-label { font-size:11px;font-weight:700;color:#64748b;margin-bottom:6px;display:block;text-transform:uppercase;letter-spacing:.05em; }

    /* Refresh dot */
    .td-refresh { display:flex;align-items:center;gap:8px;font-size:12px;color:#94a3b8;margin-bottom:16px; }
    .td-refresh-dot { width:8px;height:8px;border-radius:50%;background:#22c55e;animation:dot-pulse 2s infinite; }
    @keyframes dot-pulse { 0%,100%{opacity:1;} 50%{opacity:.25;} }

    /* Legend */
    .td-legend      { display:flex;gap:16px;flex-wrap:wrap;margin-bottom:20px; }
    .td-legend-item { display:flex;align-items:center;gap:6px;font-size:11px;color:#64748b;font-weight:600; }
    .td-legend-dot  { width:10px;height:10px;border-radius:50%;flex-shrink:0; }

    /* ── Store section ──────────────────────────────────────── */
    .td-store-section { margin-bottom:32px;padding:20px;border-radius:18px;background:#f8fafc;border:1px solid #e2e8f0; }
    .dark .td-store-section { background:#1e293b;border-color:#334155; }
    .td-store-name { font-size:15px;font-weight:900;color:#0f172a; }
    .dark .td-store-name { color:#f1f5f9; }
    .td-store-meta { font-size:11px;color:#94a3b8;font-weight:600; }
</style>

<div wire:poll.15s
     x-data="{
         modal: null,
         closeShift: null,
         closeNotes: '',
         paying: false,
         payMethod: 'cash',
         payUsd: '',
         payKhr: '',
         payOther: '',
         openModal(table) { this.modal = table; this.paying = false; this.payMethod = 'cash'; this.payUsd = ''; this.payKhr = ''; this.payOther = ''; },
         confirmClose(storeId, storeName, openTables) {
             this.closeShift = { storeId, storeName, openTables };
             this.closeNotes = '';
         },
         setOrderStatus(orderId, status) {
             if (this.modal?.session) {
                 const order = this.modal.session.orders.find(o => o.id === orderId);
                 if (order) order.status = status;
             }
         },
         confirmPayment(sessionId, method, usd, khr, other) {
             if (this.modal?.session) {
                 if (this.modal.session.invoice) {
                     this.modal.session.invoice.status = 'paid';
                 } else {
                     this.modal.session.invoice = { status: 'paid' };
                 }
             }
             this.paying = false;
             $wire.processTablePayment(sessionId, method, usd, khr, other);
         }
     }">

    <div class="td-refresh">
        <span class="td-refresh-dot"></span>
        Live &middot; refreshes every 15 seconds
    </div>

    @php
        $shiftData = $this->getShiftData();
        $tables    = $this->getTables();
        $total     = $tables->count();
        $available = $tables->where('status', 'available')->count();
        $occupied  = $tables->whereIn('status', ['occupied', 'ready', 'invoiced'])->count();
        $ready     = $tables->where('status', 'ready')->count();
        $invoiced  = $tables->where('status', 'invoiced')->count();
    @endphp

    {{-- ── Shift Status Bar ─────────────────────────────────── --}}
    @if(count($shiftData) > 0)
    <div class="td-shift-bar">
        @foreach($shiftData as $sd)
        <div class="td-shift-card {{ $sd['is_open'] ? 'open' : 'closed' }}">
            <span class="td-shift-dot {{ $sd['is_open'] ? 'open' : 'closed' }}"></span>
            <div style="flex:1;min-width:0;">
                <div class="td-shift-name">{{ $sd['store_name'] }}</div>
                <div class="td-shift-meta">
                    @if($sd['is_open'])
                        Open since {{ $sd['opened_at_full'] }} &middot; {{ $sd['open_tables'] }} table{{ $sd['open_tables'] !== 1 ? 's' : '' }} active
                    @else
                        Shop is closed
                    @endif
                </div>
            </div>
            @if($sd['is_open'])
                <span class="td-shift-rev">${{ number_format($sd['revenue_today'], 2) }}</span>
                <button class="td-shift-btn close-btn"
                        @click="confirmClose({{ $sd['store_id'] }}, '{{ addslashes($sd['store_name']) }}', {{ $sd['open_tables'] }})">
                    Close Shop
                </button>
            @else
                <button class="td-shift-btn open-btn"
                        wire:click="openShift({{ $sd['store_id'] }})">
                    Open Shop
                </button>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    {{-- ── Stats ───────────────────────────────────────────── --}}
    <div class="td-stats">
        <div class="td-stat">
            <div><div class="td-stat-num" style="color:#0f172a">{{ $total }}</div><div class="td-stat-label">Tables</div></div>
        </div>
        <div class="td-stat">
            <div><div class="td-stat-num" style="color:#10b981">{{ $available }}</div><div class="td-stat-label">Available</div></div>
        </div>
        <div class="td-stat">
            <div><div class="td-stat-num" style="color:#f59e0b">{{ $occupied }}</div><div class="td-stat-label">Occupied</div></div>
        </div>
        <div class="td-stat">
            <div><div class="td-stat-num" style="color:#3b82f6">{{ $ready }}</div><div class="td-stat-label">Food Ready</div></div>
        </div>
        <div class="td-stat">
            <div><div class="td-stat-num" style="color:#8b5cf6">{{ $invoiced }}</div><div class="td-stat-label">Awaiting Pay</div></div>
        </div>
    </div>

    {{-- Legend --}}
    <div class="td-legend">
        <div class="td-legend-item"><span class="td-legend-dot" style="background:#10b981"></span> Available</div>
        <div class="td-legend-item"><span class="td-legend-dot" style="background:#f59e0b"></span> Occupied</div>
        <div class="td-legend-item"><span class="td-legend-dot" style="background:#3b82f6"></span> Food Ready</div>
        <div class="td-legend-item"><span class="td-legend-dot" style="background:#8b5cf6"></span> Awaiting Payment</div>
    </div>

    @if ($tables->isEmpty())
        <div style="padding:64px;text-align:center;color:#94a3b8;font-size:14px">
            No active tables found for your stores.
        </div>
    @else
    @foreach ($tables->groupBy('store') as $storeName => $storeTables)
        <div class="td-store-section">
            @php $storeTotal = $storeTables->count(); $storeAvail = $storeTables->where('status','available')->count(); $storeOcc = $storeTables->whereIn('status',['occupied','ready','invoiced'])->count(); @endphp
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
                <span class="td-store-name">{{ $storeName }}</span>
                <span class="td-store-meta">{{ $storeTotal }} tables &middot; {{ $storeAvail }} free &middot; {{ $storeOcc }} occupied</span>
            </div>
            @foreach ($storeTables->groupBy('zone') as $zone => $zoneTables)
                <div class="td-zone-label" style="margin-top:12px;">{{ $zone ?: 'No Zone' }}</div>
                <div class="td-grid">
                    @foreach ($zoneTables as $table)
                    <div class="td-card {{ $table['status'] }}"
                         @click="openModal({{ \Illuminate\Support\Js::from($table) }})">
                        <div class="td-num">{{ $table['number'] }}</div>
                        <div class="td-tag">{{ $table['zone'] ?? $table['store'] }}</div>
                        <div class="td-badge {{ $table['status'] }}">
                            @switch($table['status'])
                                @case('available') ✓ Available @break
                                @case('occupied')  ● Occupied  @break
                                @case('ready')     ★ Food Ready @break
                                @case('invoiced')  💳 Pay Now   @break
                            @endswitch
                        </div>
                        @if ($table['session'])
                        <div class="td-meta">
                            <div class="td-meta-total">${{ number_format($table['session']['total_usd'], 2) }}</div>
                            <div>{{ $table['session']['order_count'] }} order{{ $table['session']['order_count'] !== 1 ? 's' : '' }} &middot; {{ $table['session']['duration'] }}</div>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    @endforeach
    @endif

    {{-- ── Table Detail Modal ───────────────────────────────── --}}
    <template x-if="modal">
        <div class="td-overlay" @click.self="modal = null" @keydown.escape.window="modal = null">
            <div class="td-modal">
                <div class="td-modal-head">
                    <div>
                        <div class="td-modal-title" x-text="'Table ' + modal.number"></div>
                        <div class="td-modal-sub" x-text="modal.zone ?? modal.store"></div>
                    </div>
                    <button class="td-close-btn" @click="modal = null">✕</button>
                </div>
                <div class="td-modal-body">
                    <template x-if="!modal.session">
                        <div style="text-align:center;padding:32px 0 24px;">
                            <div style="font-size:40px;margin-bottom:12px">🪑</div>
                            <div style="font-size:14px;font-weight:600;color:#94a3b8;margin-bottom:20px">Table is available — no active session.</div>
                            <button
                                wire:click="openTable({{ 'modal.id' }})"
                                x-on:click="$wire.openTable(modal.id); modal = null"
                                style="display:inline-flex;align-items:center;gap:8px;padding:10px 24px;border-radius:10px;background:#10b981;color:#fff;border:none;font-size:13px;font-weight:700;cursor:pointer;box-shadow:0 2px 8px rgba(16,185,129,.3);">
                                <svg style="width:16px;height:16px" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3M13.5 19.5l-.197-3.938A2.25 2.25 0 0 0 11.308 13.5H5.25a2.25 2.25 0 0 0-2.247 2.086L2.5 19.5"/>
                                </svg>
                                Seat Guests & Open Table
                            </button>
                        </div>
                    </template>
                    <template x-if="modal.session">
                        <div>
                            <div class="td-summary">
                                <div class="td-summary-cell">
                                    <div class="td-summary-val" x-text="'$' + modal.session.total_usd.toFixed(2)"></div>
                                    <div class="td-summary-key">Total</div>
                                </div>
                                <div class="td-summary-cell">
                                    <div class="td-summary-val" x-text="modal.session.order_count"></div>
                                    <div class="td-summary-key">Orders</div>
                                </div>
                                <div class="td-summary-cell">
                                    <div class="td-summary-val" x-text="modal.session.duration"></div>
                                    <div class="td-summary-key">Seated</div>
                                </div>
                            </div>
                            <template x-if="modal.session.orders.length === 0">
                                <div style="text-align:center;padding:20px 0;color:#94a3b8;font-size:13px">No orders placed yet.</div>
                            </template>
                            <template x-for="order in modal.session.orders" :key="order.id">
                                <div class="td-order-card">
                                    <div class="td-order-head">
                                        <span class="td-order-num" x-text="'Order #' + order.order_number"></span>
                                        <div style="display:flex;align-items:center;gap:8px">
                                            <span class="td-order-status" :class="order.status" x-text="order.status"></span>
                                            <span class="td-order-time" x-text="order.placed_at"></span>
                                        </div>
                                    </div>
                                    <div class="td-order-items">
                                        <template x-for="item in order.items" :key="item.name_en">
                                            <div class="td-oi">
                                                <span class="td-oi-qty" x-text="item.quantity + '×'"></span>
                                                <div>
                                                    <span x-text="item.name_en + (item.size_label ? ' (' + item.size_label + ')' : '')"></span>
                                                    <span class="td-oi-note" x-show="item.notes" x-text="'📝 ' + item.notes"></span>
                                                </div>
                                                <span class="td-oi-price" x-text="'$' + (item.unit_price_usd * item.quantity).toFixed(2)"></span>
                                            </div>
                                        </template>
                                    </div>
                                    <template x-if="order.status === 'pending'">
                                        <div style="padding:8px 14px 10px;">
                                            <button
                                                style="width:100%;padding:7px;border-radius:8px;background:#f97316;color:#fff;border:none;font-size:12px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;"
                                                @click="setOrderStatus(order.id, 'confirmed'); $wire.sendOrderToKitchen(order.id)">
                                                🔥 Send to Kitchen
                                            </button>
                                        </div>
                                    </template>
                                    <template x-if="order.status === 'confirmed'">
                                        <div style="padding:8px 14px 10px;display:flex;gap:6px;">
                                            <button
                                                style="flex:1;padding:7px;border-radius:8px;background:#3b82f6;color:#fff;border:none;font-size:12px;font-weight:700;cursor:pointer;"
                                                @click="setOrderStatus(order.id, 'ready'); $wire.updateOrderStatus(order.id, 'ready')">
                                                ★ Mark Ready
                                            </button>
                                            <button
                                                style="flex:1;padding:7px;border-radius:8px;background:#f1f5f9;color:#374151;border:none;font-size:12px;font-weight:700;cursor:pointer;"
                                                @click="setOrderStatus(order.id, 'served'); $wire.updateOrderStatus(order.id, 'served')">
                                                ✓ Mark Served
                                            </button>
                                        </div>
                                    </template>
                                    <template x-if="order.status === 'ready'">
                                        <div style="padding:8px 14px 10px;">
                                            <button
                                                style="width:100%;padding:7px;border-radius:8px;background:#10b981;color:#fff;border:none;font-size:12px;font-weight:700;cursor:pointer;"
                                                @click="setOrderStatus(order.id, 'served'); $wire.updateOrderStatus(order.id, 'served')">
                                                ✓ Mark Served
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <div class="td-total">
                                <span class="td-total-label">Grand Total</span>
                                <span class="td-total-amount" x-text="'$' + modal.session.total_usd.toFixed(2)"></span>
                            </div>

                            {{-- Pay form --}}
                            <template x-if="!paying">
                                <div>
                                    <template x-if="modal.session.invoice && modal.session.invoice.status === 'paid'">
                                        <div class="td-btn-hint">✓ Paid</div>
                                    </template>
                                    <template x-if="!modal.session.invoice || modal.session.invoice.status !== 'paid'">
                                        <button class="td-btn pay" @click="paying = true">💳 &nbsp;Pay Now</button>
                                    </template>
                                </div>
                            </template>

                            <template x-if="paying">
                                <div style="margin-top:12px;border:1px solid #e2e8f0;border-radius:12px;padding:16px;">
                                    <div style="font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em;margin-bottom:10px;">Payment Method</div>
                                    <div style="display:flex;gap:8px;margin-bottom:14px;">
                                        <template x-for="m in [{v:'cash',l:'Cash'},{v:'card',l:'Card'},{v:'aba_pay',l:'QR / ABA'}]" :key="m.v">
                                            <button type="button"
                                                :style="payMethod===m.v ? 'background:#8b5cf6;color:#fff;border-color:#8b5cf6;' : 'background:#f8fafc;color:#374151;border-color:#e2e8f0;'"
                                                style="flex:1;padding:8px 4px;border-radius:8px;border:1.5px solid;font-size:12px;font-weight:700;cursor:pointer;transition:all .15s;"
                                                @click="payMethod=m.v; payUsd=''; payKhr=''; payOther='';"
                                                x-text="m.l">
                                            </button>
                                        </template>
                                    </div>

                                    <template x-if="payMethod === 'cash'">
                                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px;">
                                            <div>
                                                <div style="font-size:11px;color:#94a3b8;font-weight:600;margin-bottom:4px;">USD $</div>
                                                <input type="number" step="0.01" placeholder="0.00" x-model="payUsd"
                                                       style="width:100%;padding:8px 10px;border-radius:8px;border:1px solid #e2e8f0;font-size:13px;font-weight:600;outline:none;">
                                            </div>
                                            <div>
                                                <div style="font-size:11px;color:#94a3b8;font-weight:600;margin-bottom:4px;">KHR ៛</div>
                                                <input type="number" placeholder="0" x-model="payKhr"
                                                       style="width:100%;padding:8px 10px;border-radius:8px;border:1px solid #e2e8f0;font-size:13px;font-weight:600;outline:none;">
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="payMethod !== 'cash'">
                                        <div style="margin-bottom:12px;">
                                            <div style="font-size:11px;color:#94a3b8;font-weight:600;margin-bottom:4px;">Amount Received (USD)</div>
                                            <input type="number" step="0.01" placeholder="0.00" x-model="payOther"
                                                   style="width:100%;padding:8px 10px;border-radius:8px;border:1px solid #e2e8f0;font-size:13px;font-weight:600;outline:none;">
                                        </div>
                                    </template>

                                    <div style="display:flex;gap:8px;">
                                        <button class="td-btn pay" style="margin-top:0;"
                                            @click="confirmPayment(modal.session.id, payMethod, payUsd||'0', payKhr||'0', payOther||'0')">
                                            ✓ &nbsp;Confirm Payment
                                        </button>
                                        <button class="td-btn" style="margin-top:0;background:#f1f5f9;color:#374151;flex:0 0 auto;width:auto;padding:13px 16px;"
                                            @click="paying=false">Cancel</button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </template>

    {{-- ── Close Shift Confirmation Modal ──────────────────── --}}
    <template x-if="closeShift">
        <div class="td-overlay" @click.self="closeShift = null" @keydown.escape.window="closeShift = null">
            <div class="td-modal" style="max-width:420px">
                <div class="td-modal-head">
                    <div>
                        <div class="td-modal-title">🔒 Close Shop</div>
                        <div class="td-modal-sub" x-text="closeShift.storeName"></div>
                    </div>
                    <button class="td-close-btn" @click="closeShift = null">✕</button>
                </div>
                <div class="td-modal-body">

                    <template x-if="closeShift.openTables > 0">
                        <div class="td-warn">
                            <span style="font-size:18px">⚠️</span>
                            <span class="td-warn-text" x-text="closeShift.openTables + ' table(s) still active. Please settle all bills before closing.'"></span>
                        </div>
                    </template>

                    <div class="td-summary" style="margin-bottom:18px">
                        <div class="td-summary-cell">
                            <div class="td-summary-val" style="color:#10b981">
                                @foreach($shiftData as $sd)
                                    <span x-show="closeShift && closeShift.storeId === {{ $sd['store_id'] }}">${{ number_format($sd['revenue_today'], 2) }}</span>
                                @endforeach
                            </div>
                            <div class="td-summary-key">Revenue Today</div>
                        </div>
                        <div class="td-summary-cell">
                            <div class="td-summary-val" x-text="closeShift.openTables"></div>
                            <div class="td-summary-key">Open Tables</div>
                        </div>
                    </div>

                    <label class="td-notes-label">Closing notes (optional)</label>
                    <textarea class="td-notes" x-model="closeNotes" placeholder="e.g. Busy Saturday, equipment check done..."></textarea>

                    <button class="td-btn danger"
                            style="margin-top:16px"
                            @click="$wire.closeShift(closeShift.storeId, closeNotes); closeShift = null">
                        Confirm — Close Shop
                    </button>
                    <button class="td-btn" style="background:#f1f5f9;color:#374151;margin-top:8px" @click="closeShift = null">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </template>

</div>
</x-filament-panels::page>
