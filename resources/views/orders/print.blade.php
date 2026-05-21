<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #{{ $order->order_number }} — {{ $order->store->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 13px;
            color: #111;
            background: #fff;
            display: flex;
            justify-content: center;
            padding: 24px 16px;
        }

        .receipt {
            width: 320px;
        }

        /* ── Brand ── */
        .brand {
            text-align: center;
            padding-bottom: 12px;
            border-bottom: 2px solid #111;
        }
        .brand-name {
            font-size: 22px;
            font-weight: 900;
            letter-spacing: 4px;
            text-transform: uppercase;
        }
        .brand-sub {
            font-size: 10px;
            letter-spacing: 2px;
            color: #555;
            margin-top: 2px;
            text-transform: uppercase;
        }

        /* ── Meta ── */
        .meta {
            padding: 10px 0;
            border-bottom: 1px dashed #bbb;
            font-size: 11px;
            color: #444;
        }
        .meta-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }
        .meta-row:last-child { margin-bottom: 0; }
        .meta-label { color: #888; }
        .meta-value { font-weight: 700; color: #111; }

        /* ── Section label ── */
        .section-label {
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #aaa;
            padding: 8px 0 4px;
        }

        /* ── Items ── */
        .items { border-bottom: 1px dashed #bbb; padding-bottom: 8px; }

        .item { padding: 6px 0; border-bottom: 1px dotted #e5e5e5; }
        .item:last-child { border-bottom: none; }

        .item-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
        }
        .item-name {
            flex: 1;
            font-weight: 700;
            font-size: 12px;
            line-height: 1.4;
        }
        .item-name .size {
            font-weight: 400;
            font-size: 10px;
            color: #777;
        }
        .item-subtotal {
            font-weight: 700;
            font-size: 13px;
            white-space: nowrap;
        }
        .item-detail {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #777;
            margin-top: 2px;
        }
        .item-status {
            display: inline-block;
            font-size: 9px;
            letter-spacing: 1px;
            text-transform: uppercase;
            border: 1px solid currentColor;
            border-radius: 99px;
            padding: 0 5px;
            line-height: 1.6;
        }
        .item-notes {
            font-size: 10px;
            color: #777;
            font-style: italic;
            margin-top: 2px;
        }
        .item-kh {
            font-size: 10px;
            color: #999;
            margin-top: 1px;
        }

        /* ── Totals ── */
        .totals { padding: 10px 0; }
        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #555;
            margin-bottom: 3px;
        }
        .total-main {
            display: flex;
            justify-content: space-between;
            font-size: 16px;
            font-weight: 900;
            color: #111;
            border-top: 2px solid #111;
            padding-top: 8px;
            margin-top: 4px;
        }
        .total-khr {
            text-align: right;
            font-size: 10px;
            color: #888;
            margin-top: 3px;
        }

        /* ── Notes ── */
        .order-notes {
            border-top: 1px dashed #bbb;
            padding-top: 8px;
            margin-top: 2px;
            font-size: 10px;
            color: #666;
        }
        .order-notes .label { font-weight: 700; color: #333; margin-bottom: 2px; }

        /* ── Footer ── */
        .footer {
            border-top: 2px solid #111;
            margin-top: 12px;
            padding-top: 10px;
            text-align: center;
            font-size: 10px;
            color: #888;
            letter-spacing: 1px;
        }
        .footer .thank-you {
            font-size: 13px;
            font-weight: 700;
            color: #111;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        /* ── Print button (hidden when printing) ── */
        .print-btn {
            display: block;
            width: 100%;
            margin-top: 20px;
            padding: 10px;
            background: #111;
            color: #fff;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            border: none;
            cursor: pointer;
        }
        .print-btn:hover { background: #333; }

        @media print {
            body { padding: 0; }
            .print-btn { display: none; }
        }
    </style>
</head>
<body>
<div class="receipt">

    {{-- Brand --}}
    <div class="brand">
        <div class="brand-name">SabaayPOS</div>
        <div class="brand-sub">{{ $order->store->name }}</div>
    </div>

    {{-- Meta --}}
    <div class="meta">
        <div class="meta-row">
            <span class="meta-label">Order</span>
            <span class="meta-value">#{{ str_pad($order->order_number, 4, '0', STR_PAD_LEFT) }}</span>
        </div>
        <div class="meta-row">
            <span class="meta-label">Table</span>
            <span class="meta-value">{{ $order->session?->table?->number ?? '—' }}</span>
        </div>
        <div class="meta-row">
            <span class="meta-label">Date</span>
            <span class="meta-value">{{ $order->placed_at?->format('d M Y') }}</span>
        </div>
        <div class="meta-row">
            <span class="meta-label">Time</span>
            <span class="meta-value">{{ $order->placed_at?->format('H:i') }}</span>
        </div>
        <div class="meta-row">
            <span class="meta-label">Placed by</span>
            <span class="meta-value" style="text-transform:capitalize">{{ $order->placed_by }}</span>
        </div>
    </div>

    {{-- Items --}}
    <div class="section-label">Items</div>
    <div class="items">
        @foreach ($order->items as $item)
            <div class="item">
                <div class="item-top">
                    <div class="item-name">
                        {{ $item->name_en }}
                        @if ($item->size_label)
                            <span class="size">({{ $item->size_label }})</span>
                        @endif
                    </div>
                    <div class="item-subtotal">${{ number_format($item->unit_price_usd * $item->quantity, 2) }}</div>
                </div>
                @if ($item->name_kh && $item->name_kh !== $item->name_en)
                    <div class="item-kh">{{ $item->name_kh }}</div>
                @endif
                <div class="item-detail">
                    <span>{{ $item->quantity }} × ${{ number_format($item->unit_price_usd, 2) }}</span>
                    <span class="item-status">{{ $item->status }}</span>
                </div>
                @if ($item->notes)
                    <div class="item-notes">📝 {{ $item->notes }}</div>
                @endif
            </div>
        @endforeach
    </div>

    {{-- Totals --}}
    @php
        $subtotal = $order->items->sum(fn ($i) => $i->unit_price_usd * $i->quantity);
    @endphp
    <div class="totals">
        <div class="total-row">
            <span>Subtotal</span>
            <span>${{ number_format($subtotal, 2) }}</span>
        </div>
        <div class="total-row">
            <span>Tax</span>
            <span>—</span>
        </div>
        <div class="total-main">
            <span>TOTAL</span>
            <span>${{ number_format($subtotal, 2) }}</span>
        </div>
        <div class="total-khr">≈ ៛{{ number_format($subtotal * 4100, 0) }}</div>
    </div>

    {{-- Order Notes --}}
    @if ($order->notes)
        <div class="order-notes">
            <div class="label">Notes</div>
            {{ $order->notes }}
        </div>
    @endif

    {{-- Footer --}}
    <div class="footer">
        <div class="thank-you">Thank You!</div>
        <div>Please come again</div>
        <div style="margin-top:6px">* * * * * * * * * * * * * *</div>
    </div>

    <button class="print-btn" onclick="window.print()">🖨 Print Receipt</button>

</div>
</body>
</html>
