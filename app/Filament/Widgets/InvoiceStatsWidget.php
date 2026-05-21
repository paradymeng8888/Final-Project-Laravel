<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;

class InvoiceStatsWidget extends StatsOverviewWidget
{
    protected function query(): Builder
    {
        $query = Invoice::query();

        if (auth()->user()?->hasAnyRole(['administration', 'super_admin'])) {
            return $query;
        }

        return $query->whereIn('store_id', auth()->user()->accessibleStoreIds());
    }

    protected function getStats(): array
    {
        $base = $this->query();

        $paid = (clone $base)->where('status', 'paid')
            ->selectRaw('SUM(total_usd) as revenue_usd, SUM(total_khr) as revenue_khr, COUNT(*) as paid_count')
            ->first();

        $totalRevenue = (float) ($paid->revenue_usd ?? 0);
        $totalKhr     = (float) ($paid->revenue_khr ?? 0);
        $paidCount    = (int) ($paid->paid_count ?? 0);
        $issuedCount  = (clone $base)->where('status', 'issued')->count();
        $todayRevenue = (clone $base)->where('status', 'paid')
            ->whereDate('paid_at', today())
            ->sum('total_usd');

        return [
            Stat::make('Total Revenue (USD)', '$' . number_format($totalRevenue, 2))
                ->description('All paid invoices')
                ->color('success')
                ->icon('heroicon-o-banknotes'),

            Stat::make('Total Revenue (KHR)', number_format($totalKhr, 0) . ' ៛')
                ->description('All paid invoices')
                ->color('success')
                ->icon('heroicon-o-banknotes'),

            Stat::make("Today's Revenue", '$' . number_format($todayRevenue, 2))
                ->description('Paid today')
                ->color('info')
                ->icon('heroicon-o-calendar-days'),

            Stat::make('Paid Invoices', $paidCount)
                ->description('Total closed')
                ->color('success')
                ->icon('heroicon-o-check-circle'),

            Stat::make('Pending Payment', $issuedCount)
                ->description('Issued, not yet paid')
                ->color('warning')
                ->icon('heroicon-o-clock'),
        ];
    }
}
