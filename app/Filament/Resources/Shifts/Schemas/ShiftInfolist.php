<?php

namespace App\Filament\Resources\Shifts\Schemas;

use App\Filament\Resources\Invoices\InvoiceResource;
use App\Models\Invoice;
use App\Models\OrderItem;
use App\Models\Shift;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class ShiftInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            self::overviewSection(),
            self::timingSection(),
            self::summarySection(),
            self::invoicesSection(),
            self::productsSoldSection(),
        ]);
    }

    // ── Sections ─────────────────────────────────────────────────────────────

    private static function overviewSection(): Section
    {
        return Section::make('Shift Overview')
            ->columns(2)
            ->schema([
                IconEntry::make('is_open')
                    ->label('Status')
                    ->state(fn (Shift $record): bool => $record->isOpen())
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-lock-closed')
                    ->trueColor('success')
                    ->falseColor('gray'),
                TextEntry::make('store.name')
                    ->label('Store'),
                TextEntry::make('total_revenue_usd')
                    ->label('Total Revenue')
                    ->money('USD')
                    ->placeholder('—'),
            ]);
    }

    private static function timingSection(): Section
    {
        return Section::make('Timing')
            ->columns(2)
            ->schema([
                TextEntry::make('opened_at')
                    ->label('Opened At')
                    ->dateTime('d M Y, g:i A'),
                TextEntry::make('closed_at')
                    ->label('Closed At')
                    ->dateTime('d M Y, g:i A')
                    ->placeholder('Still open'),
                TextEntry::make('openedBy.name')
                    ->label('Opened By'),
                TextEntry::make('closedBy.name')
                    ->label('Closed By')
                    ->placeholder('—'),
            ]);
    }

    private static function summarySection(): Section
    {
        return Section::make('Summary')
            ->columnSpanFull()
            ->columns(2)
            ->schema([
                TextEntry::make('total_orders')
                    ->label('Total Orders')
                    ->placeholder('—'),
                TextEntry::make('notes')
                    ->label('Closing Notes')
                    ->placeholder('No notes')
                    ->columnSpanFull(),
            ]);
    }

    private static function invoicesSection(): Section
    {
        return Section::make('Invoices')
            ->columnSpanFull()
            ->schema([
                TextEntry::make('invoices_list')
                    ->label('')
                    ->state(function (Shift $record): HtmlString {
                        $end = $record->closed_at ?? now();

                        $invoices = Invoice::where('store_id', $record->store_id)
                            ->where('status', 'paid')
                            ->where('paid_at', '>=', $record->opened_at)
                            ->where('paid_at', '<=', $end)
                            ->with(['session.table', 'payments'])
                            ->orderBy('paid_at')
                            ->get();

                        if ($invoices->isEmpty()) {
                            return new HtmlString('<p class="sft-empty">No invoices paid during this shift.</p>');
                        }

                        $rows = $invoices->map(function (Invoice $invoice): string {
                            $table = $invoice->session?->table?->number ?? '—';
                            $method = $invoice->payments->first()?->method ?? '';
                            $badgeClass = match ($method) {
                                'cash'    => 'sft-badge sft-badge-cash',
                                'card'    => 'sft-badge sft-badge-card',
                                'aba_pay' => 'sft-badge sft-badge-aba',
                                default   => 'sft-badge sft-badge-other',
                            };
                            $label = match ($method) {
                                'cash'    => 'Cash',
                                'card'    => 'Card',
                                'aba_pay' => 'QR / ABA',
                                default   => $method ?: '—',
                            };
                            $paidAt = $invoice->paid_at?->format('g:i A') ?? '—';
                            $url = InvoiceResource::getUrl('view', ['record' => $invoice->id]);

                            return '<tr>'
                                .'<td class="sft-td" style="font-weight:700"><a href="'.e($url).'" class="sft-link">#'.$invoice->id.'</a></td>'
                                .'<td class="sft-td" style="text-align:center;font-weight:600">'.e($table).'</td>'
                                .'<td class="sft-td" style="text-align:right;font-weight:700">$'.number_format((float) $invoice->total_usd, 2).'</td>'
                                .'<td class="sft-td" style="text-align:center"><span class="'.$badgeClass.'">'.e($label).'</span></td>'
                                .'<td class="sft-td sft-muted" style="text-align:right">'.e($paidAt).'</td>'
                                .'</tr>';
                        })->implode('');

                        $grandTotal = $invoices->sum('total_usd');

                        $tfoot = '<tr>'
                            .'<td class="sft-td sft-foot" colspan="2">'.$invoices->count().' invoices</td>'
                            .'<td class="sft-td sft-foot" style="text-align:right">$'.number_format((float) $grandTotal, 2).'</td>'
                            .'<td colspan="2"></td>'
                            .'</tr>';

                        return new HtmlString(
                            self::tableStyles()
                            .'<div class="sft-wrap">'
                            .'<table class="sft">'
                            .'<thead><tr>'
                            .'<th class="sft-th" style="text-align:left">Invoice</th>'
                            .'<th class="sft-th" style="text-align:center">Table</th>'
                            .'<th class="sft-th" style="text-align:right">Total</th>'
                            .'<th class="sft-th" style="text-align:center">Method</th>'
                            .'<th class="sft-th" style="text-align:right">Paid At</th>'
                            .'</tr></thead>'
                            .'<tbody>'.$rows.'</tbody>'
                            .'<tfoot>'.$tfoot.'</tfoot>'
                            .'</table></div>'
                        );
                    })
                    ->html()
                    ->columnSpanFull(),
            ]);
    }

    private static function productsSoldSection(): Section
    {
        return Section::make('Products Sold')
            ->columnSpanFull()
            ->schema([
                TextEntry::make('products_sold')
                    ->label('')
                    ->state(function (Shift $record): HtmlString {
                        $end = $record->closed_at ?? now();

                        $items = OrderItem::whereHas('order', fn ($q) => $q
                            ->where('store_id', $record->store_id)
                            ->whereNotIn('status', ['voided'])
                            ->whereBetween('created_at', [$record->opened_at, $end])
                        )
                            ->selectRaw('name_en, SUM(quantity) as total_qty, SUM(unit_price_usd * quantity) as total_revenue')
                            ->groupBy('name_en')
                            ->orderByDesc('total_revenue')
                            ->get();

                        if ($items->isEmpty()) {
                            return new HtmlString('<p class="sft-empty">No sales recorded for this shift.</p>');
                        }

                        $grandTotal = $items->sum('total_revenue');
                        $grandQty = $items->sum('total_qty');

                        $rows = $items->map(function ($item) use ($grandTotal): string {
                            $pct = $grandTotal > 0 ? round($item->total_revenue / $grandTotal * 100, 1) : 0;

                            return '<tr>'
                                .'<td class="sft-td">'.e($item->name_en).'</td>'
                                .'<td class="sft-td sft-orange" style="text-align:center;font-weight:700">'.(int) $item->total_qty.'</td>'
                                .'<td class="sft-td" style="text-align:right;font-weight:700">$'.number_format((float) $item->total_revenue, 2).'</td>'
                                .'<td class="sft-td" style="min-width:130px">'
                                    .'<div style="display:flex;align-items:center;gap:8px">'
                                        .'<div class="sft-bar-track"><div style="width:'.$pct.'%;height:100%;background:#6366f1;border-radius:999px"></div></div>'
                                        .'<span class="sft-muted" style="font-size:11px;white-space:nowrap">'.$pct.'%</span>'
                                    .'</div>'
                                .'</td>'
                                .'</tr>';
                        })->implode('');

                        $tfoot = '<tr>'
                            .'<td class="sft-td sft-foot">Total</td>'
                            .'<td class="sft-td sft-foot sft-orange" style="text-align:center">'.(int) $grandQty.'</td>'
                            .'<td class="sft-td sft-foot" style="text-align:right">$'.number_format((float) $grandTotal, 2).'</td>'
                            .'<td></td>'
                            .'</tr>';

                        return new HtmlString(
                            self::tableStyles()
                            .'<div class="sft-wrap">'
                            .'<table class="sft">'
                            .'<thead><tr>'
                            .'<th class="sft-th" style="text-align:left">Product</th>'
                            .'<th class="sft-th" style="text-align:center">Qty</th>'
                            .'<th class="sft-th" style="text-align:right">Revenue</th>'
                            .'<th class="sft-th">Share</th>'
                            .'</tr></thead>'
                            .'<tbody>'.$rows.'</tbody>'
                            .'<tfoot>'.$tfoot.'</tfoot>'
                            .'</table></div>'
                        );
                    })
                    ->html()
                    ->columnSpanFull(),
            ]);
    }

    // ── Shared helpers ────────────────────────────────────────────────────────

    private static function tableStyles(): string
    {
        return '<style>
            .sft-wrap{overflow-x:auto;border-radius:10px;border:1px solid #e2e8f0}
            .dark .sft-wrap{border-color:#334155}
            .sft{width:100%;border-collapse:collapse}
            .sft thead tr{background:#f1f5f9}
            .dark .sft thead tr{background:#0f172a}
            .sft-th{padding:10px 14px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#64748b}
            .dark .sft-th{color:#94a3b8}
            .sft tbody tr:nth-child(odd){background:#fff}
            .sft tbody tr:nth-child(even){background:#f8fafc}
            .dark .sft tbody tr:nth-child(odd){background:#1e293b}
            .dark .sft tbody tr:nth-child(even){background:#0f172a}
            .sft tfoot tr{background:#f8fafc;border-top:2px solid #e2e8f0}
            .dark .sft tfoot tr{background:#0f172a;border-top-color:#334155}
            .sft-td{padding:9px 14px;font-size:13px;color:#0f172a}
            .dark .sft-td{color:#e2e8f0}
            .sft-foot{font-size:13px;font-weight:800;color:#0f172a}
            .dark .sft-foot{color:#f1f5f9}
            .sft-muted{color:#64748b}
            .dark .sft-muted{color:#94a3b8}
            .sft-orange{color:#f97316}
            .sft-link{color:#6366f1;text-decoration:none;font-weight:700}
            .dark .sft-link{color:#818cf8}
            .sft-bar-track{flex:1;height:6px;border-radius:999px;background:#e2e8f0;overflow:hidden}
            .dark .sft-bar-track{background:#334155}
            .sft-badge{display:inline-block;padding:2px 10px;border-radius:999px;font-size:10px;font-weight:700}
            .sft-badge-cash{background:#dcfce7;color:#166534}
            .dark .sft-badge-cash{background:rgba(16,185,129,.2);color:#34d399}
            .sft-badge-card{background:#dbeafe;color:#1e40af}
            .dark .sft-badge-card{background:rgba(59,130,246,.2);color:#60a5fa}
            .sft-badge-aba{background:#ede9fe;color:#6d28d9}
            .dark .sft-badge-aba{background:rgba(139,92,246,.2);color:#a78bfa}
            .sft-badge-other{background:#f1f5f9;color:#64748b}
            .dark .sft-badge-other{background:#1e293b;color:#94a3b8}
            .sft-empty{color:#94a3b8;font-size:13px;padding:8px 0}
        </style>';
    }
}
