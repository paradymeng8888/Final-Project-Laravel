<?php

namespace App\Filament\Exports;

use App\Models\Invoice;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class InvoiceExporter extends Exporter
{
    protected static ?string $model = Invoice::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('Invoice #'),
            ExportColumn::make('store.name')->label('Store'),
            ExportColumn::make('session.table.number')->label('Table'),
            ExportColumn::make('status')->label('Status'),
            ExportColumn::make('subtotal_usd')->label('Subtotal (USD)'),
            ExportColumn::make('discount_usd')->label('Discount (USD)'),
            ExportColumn::make('total_usd')->label('Total (USD)'),
            ExportColumn::make('total_khr')->label('Total (KHR)'),
            ExportColumn::make('exchangeRate.usd_to_khr')->label('Exchange Rate'),
            ExportColumn::make('issued_at')->label('Issued At'),
            ExportColumn::make('paid_at')->label('Paid At'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your invoice export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
