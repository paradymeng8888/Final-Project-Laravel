@php
    $invoice  = $record;
    $session  = $invoice->session;
    $store    = $invoice->store;
    $rate     = $invoice->exchangeRate?->usd_to_khr ?? 4100;
    $payments = $invoice->payments;
    $orders   = $session?->orders()->whereNotIn('status', ['voided'])->with('items')->get() ?? collect();

    $statusConfig = match ($invoice->status) {
        'paid'     => ['label' => 'Paid',     'bg' => '#dcfce7', 'color' => '#15803d', 'darkBg' => '#14532d', 'darkColor' => '#86efac'],
        'issued'   => ['label' => 'Issued',   'bg' => '#fef9c3', 'color' => '#a16207', 'darkBg' => '#713f12', 'darkColor' => '#fde047'],
        'refunded' => ['label' => 'Refunded', 'bg' => '#fee2e2', 'color' => '#b91c1c', 'darkBg' => '#7f1d1d', 'darkColor' => '#fca5a5'],
        default    => ['label' => ucfirst($invoice->status), 'bg' => '#f3f4f6', 'color' => '#374151', 'darkBg' => '#374151', 'darkColor' => '#d1d5db'],
    };
@endphp

<style>
    .inv-wrap { padding: 24px 16px; }
    .inv-card {
        max-width: 700px;
        margin: 0 auto;
        border-radius: 16px;
        overflow: hidden;
        font-family: 'Inter', 'Segoe UI', sans-serif;
        border: 1px solid #ddd6fe;
        background: #fff;
    }
    /* ── Header ── */
    .inv-head {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        padding: 32px 36px 24px;
        color: #fff;
    }
    .inv-head-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
    }
    .inv-store-name { font-size: 20px; font-weight: 700; letter-spacing: .01em; }
    .inv-store-city { font-size: 12px; color: #c4b5fd; margin-top: 3px; }
    .inv-badge-wrap { text-align: right; }
    .inv-label { font-size: 11px; color: #c4b5fd; text-transform: uppercase; letter-spacing: .1em; }
    .inv-num { font-size: 28px; font-weight: 800; line-height: 1; margin: 4px 0; }
    .inv-status {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
    }
    .inv-meta {
        display: flex;
        gap: 32px;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid rgba(255,255,255,.15);
        flex-wrap: wrap;
    }
    .inv-meta-item {}
    .inv-meta-label { font-size: 10px; color: #c4b5fd; text-transform: uppercase; letter-spacing: .08em; }
    .inv-meta-value { font-size: 14px; font-weight: 600; margin-top: 3px; color: #fff; }
    /* ── Body ── */
    .inv-body { padding: 28px 36px; }
    .inv-section-title {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .1em;
        color: #7c3aed;
        margin-bottom: 12px;
    }
    /* ── Table ── */
    .inv-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .inv-table thead tr {
        border-bottom: 2px solid #ede9fe;
    }
    .inv-table th {
        padding: 8px 12px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #7c3aed;
    }
    .inv-table th:first-child { text-align: left; }
    .inv-table th:not(:first-child) { text-align: right; }
    .inv-table th.center { text-align: center; }
    .inv-order-row td {
        padding: 10px 12px 4px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #7c3aed;
        background: #f5f3ff;
        border-top: 1px solid #ede9fe;
    }
    .inv-item-row { border-bottom: 1px solid #f5f3ff; }
    .inv-item-row td { padding: 10px 12px; }
    .inv-item-name { font-weight: 600; color: #1e1b4b; font-size: 13px; }
    .inv-item-kh { font-size: 11px; color: #a78bfa; margin-top: 1px; }
    .inv-item-qty { text-align: center; color: #6d28d9; }
    .inv-item-unit { text-align: right; color: #6b7280; }
    .inv-item-usd { text-align: right; font-weight: 600; color: #1e1b4b; }
    .inv-item-khr { text-align: right; color: #a78bfa; font-size: 12px; }
    /* ── Totals ── */
    .inv-totals-wrap { display: flex; justify-content: flex-end; margin-top: 20px; }
    .inv-totals {
        min-width: 260px;
        border-radius: 12px;
        background: #faf5ff;
        border: 1px solid #ddd6fe;
        overflow: hidden;
    }
    .inv-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 16px;
        font-size: 13px;
        color: #6d28d9;
        border-bottom: 1px solid #ede9fe;
    }
    .inv-total-row.discount { color: #ef4444; }
    .inv-total-main {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 16px;
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        color: #fff;
    }
    .inv-total-main .label { font-size: 13px; font-weight: 600; }
    .inv-total-main .amount { font-size: 22px; font-weight: 800; }
    .inv-total-khr {
        display: flex;
        justify-content: space-between;
        padding: 8px 16px;
        font-size: 12px;
        color: #7c3aed;
        background: #f5f3ff;
    }
    /* ── Payments ── */
    .inv-payments { padding: 0 36px 28px; }
    .inv-payment-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 16px;
        border-radius: 10px;
        border: 1px solid #ddd6fe;
        background: #faf5ff;
        margin-bottom: 8px;
    }
    .inv-payment-left { display: flex; align-items: center; gap: 10px; }
    .inv-method-badge {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        background: #ede9fe;
        color: #5b21b6;
    }
    .inv-payment-time { font-size: 11px; color: #a78bfa; }
    .inv-payment-usd { font-size: 14px; font-weight: 700; color: #1e1b4b; text-align: right; }
    .inv-payment-khr { font-size: 11px; color: #a78bfa; text-align: right; }
    /* ── Footer ── */
    .inv-footer {
        background: #f5f3ff;
        border-top: 1px solid #ddd6fe;
        padding: 14px 36px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .inv-footer-brand { font-size: 12px; color: #7c3aed; font-weight: 600; }
    .inv-footer-id { font-size: 11px; color: #a78bfa; font-family: monospace; }

    /* ── Print ── */
    @media print {
        body * { visibility: hidden; }
        .inv-wrap, .inv-wrap * { visibility: visible; }
        .inv-wrap {
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            padding: 0;
        }
        .inv-card {
            max-width: 100%;
            border-radius: 0;
            border: none;
            box-shadow: none;
        }
        .inv-head {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .inv-total-main {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }

    /* ── Dark mode ── */
    .dark .inv-card { background: #1e1b4b; border-color: #3730a3; }
    .dark .inv-head { background: linear-gradient(135deg, #312e81 0%, #4c1d95 100%); }
    .dark .inv-store-city { color: #a5b4fc; }
    .dark .inv-label { color: #a5b4fc; }
    .dark .inv-meta-label { color: #a5b4fc; }
    .dark .inv-meta-value { color: #e0e7ff; }
    .dark .inv-section-title { color: #a78bfa; }
    .dark .inv-table thead tr { border-bottom-color: #3730a3; }
    .dark .inv-table th { color: #a78bfa; }
    .dark .inv-order-row td { background: #312e81; color: #a5b4fc; border-top-color: #3730a3; }
    .dark .inv-item-row { border-bottom-color: #312e81; }
    .dark .inv-item-name { color: #ffffff; }
    .dark .inv-item-kh { color: #a5b4fc; }
    .dark .inv-item-qty { color: #c4b5fd; }
    .dark .inv-item-unit { color: #d1d5db; }
    .dark .inv-item-usd { color: #ffffff; }
    .dark .inv-item-khr { color: #a5b4fc; }
    .dark .inv-totals { background: #312e81; border-color: #3730a3; }
    .dark .inv-total-row { color: #a5b4fc; border-bottom-color: #3730a3; }
    .dark .inv-total-row.discount { color: #f87171; }
    .dark .inv-total-main { background: linear-gradient(135deg, #312e81 0%, #4c1d95 100%); }
    .dark .inv-total-khr { color: #c4b5fd; background: #1e1b4b; }
    .dark .inv-payment-item { background: #312e81; border-color: #3730a3; }
    .dark .inv-method-badge { background: #1e1b4b; color: #a5b4fc; }
    .dark .inv-payment-time { color: #818cf8; }
    .dark .inv-payment-usd { color: #e0e7ff; }
    .dark .inv-payment-khr { color: #818cf8; }
    .dark .inv-footer { background: #312e81; border-top-color: #3730a3; }
    .dark .inv-footer-brand { color: #a5b4fc; }
    .dark .inv-footer-id { color: #818cf8; }
</style>

<div class="inv-wrap">
<div class="inv-card">

    {{-- ── Header ── --}}
    <div class="inv-head">
        <div class="inv-head-top">
            <div>
                <div class="inv-store-name">{{ $store?->name ?? '—' }}</div>
                <div class="inv-store-city">{{ $store?->city ?? '' }}</div>
            </div>
            <div class="inv-badge-wrap">
                <div class="inv-label">Invoice</div>
                <div class="inv-num">#{{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</div>
                <span class="inv-status" style="background:{{ $statusConfig['bg'] }};color:{{ $statusConfig['color'] }}">
                    {{ $statusConfig['label'] }}
                </span>
            </div>
        </div>

        <div class="inv-meta">
            <div class="inv-meta-item">
                <div class="inv-meta-label">Table</div>
                <div class="inv-meta-value">{{ $session?->table?->number ? 'Table '.$session->table->number : '—' }}</div>
            </div>
            <div class="inv-meta-item">
                <div class="inv-meta-label">Session</div>
                <div class="inv-meta-value">#{{ $session?->id ?? '—' }}</div>
            </div>
            <div class="inv-meta-item">
                <div class="inv-meta-label">Issued</div>
                <div class="inv-meta-value">{{ $invoice->issued_at?->format('d M Y · H:i') ?? '—' }}</div>
            </div>
            @if ($invoice->paid_at)
            <div class="inv-meta-item">
                <div class="inv-meta-label">Paid</div>
                <div class="inv-meta-value">{{ $invoice->paid_at->format('d M Y · H:i') }}</div>
            </div>
            @endif
            <div class="inv-meta-item">
                <div class="inv-meta-label">Rate</div>
                <div class="inv-meta-value">{{ number_format($rate, 0) }} ៛</div>
            </div>
        </div>
    </div>

    {{-- ── Order Items ── --}}
    <div class="inv-body">
        <div class="inv-section-title">Order Items</div>

        <table class="inv-table">
            <thead>
                <tr>
                    <th style="text-align:left">Item</th>
                    <th class="center" style="width:48px">Qty</th>
                    <th style="width:80px">Unit</th>
                    <th style="width:100px">Total USD</th>
                    <th style="width:100px">Total KHR</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="inv-order-row">
                        <td colspan="5">Order #{{ $order->order_number }}</td>
                    </tr>
                    @foreach ($order->items as $item)
                        @php $lineUsd = $item->unit_price_usd * $item->quantity; @endphp
                        <tr class="inv-item-row">
                            <td>
                                <div class="inv-item-name">{{ $item->name_en }}</div>
                                @if ($item->name_kh)
                                    <div class="inv-item-kh">{{ $item->name_kh }}</div>
                                @endif
                            </td>
                            <td class="inv-item-qty">{{ $item->quantity }}</td>
                            <td class="inv-item-unit">${{ number_format($item->unit_price_usd, 2) }}</td>
                            <td class="inv-item-usd">${{ number_format($lineUsd, 2) }}</td>
                            <td class="inv-item-khr">{{ number_format($lineUsd * $rate, 0) }} ៛</td>
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="5" style="padding:24px;text-align:center;color:#94a3b8">No items.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Totals --}}
        <div class="inv-totals-wrap">
            <div class="inv-totals">
                @if ($invoice->discount_usd > 0)
                <div class="inv-total-row">
                    <span>Subtotal</span>
                    <span>${{ number_format($invoice->subtotal_usd, 2) }}</span>
                </div>
                <div class="inv-total-row discount">
                    <span>Discount</span>
                    <span>-${{ number_format($invoice->discount_usd, 2) }}</span>
                </div>
                @endif
                <div class="inv-total-main">
                    <span class="label">Total</span>
                    <span class="amount">${{ number_format($invoice->total_usd, 2) }}</span>
                </div>
                <div class="inv-total-khr">
                    <span>KHR Equivalent</span>
                    <span>{{ number_format($invoice->total_khr, 0) }} ៛</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Payments ── --}}
    @if ($payments->isNotEmpty())
    <div class="inv-payments">
        <div class="inv-section-title">Payments</div>
        @foreach ($payments as $payment)
        <div class="inv-payment-item">
            <div class="inv-payment-left">
                <span class="inv-method-badge">{{ str_replace('_', ' ', $payment->method) }}</span>
                <span class="inv-payment-time">{{ $payment->processed_at?->format('d M Y · H:i') }}</span>
            </div>
            <div>
                <div class="inv-payment-usd">${{ number_format($payment->amount_usd, 2) }}</div>
                <div class="inv-payment-khr">{{ number_format($payment->amount_khr, 0) }} ៛</div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- ── Footer ── --}}
    <div class="inv-footer">
        <span class="inv-footer-brand">{{ $store?->name }} · SabaayPOS</span>
        <span class="inv-footer-id">INV-{{ str_pad($invoice->id, 6, '0', STR_PAD_LEFT) }}</span>
    </div>

</div>
</div>
