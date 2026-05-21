<?php

namespace App\Actions\Orders;

use App\Models\ExchangeRate;
use App\Models\Invoice;
use App\Models\KitchenTicket;
use App\Models\Order;
use App\Models\Payment;
use App\Models\TableSession;
use Illuminate\Support\Facades\DB;

class ProcessPaymentAction
{
    /**
     * Process payment for all non-voided orders in a session.
     *
     * Creates or updates the Invoice, records the Payment, then closes
     * the session, marks orders as served, and finalises any open kitchen tickets.
     * The entire operation is wrapped in a DB transaction so a partial failure
     * leaves the database unchanged.
     *
     * @param  array{
     *     subtotal_usd: string,
     *     exchange_rate: float|string,
     *     method: 'cash'|'card'|'aba_pay',
     *     amount_received_usd?: string,
     *     amount_received_khr?: string,
     *     amount_received?: string,
     * } $data
     */
    public function execute(Order $order, array $data): Invoice
    {
        return DB::transaction(function () use ($order, $data): Invoice {
            $session  = $order->session;
            $subtotal = (float) str_replace(',', '', $data['subtotal_usd']);
            $rate     = (float) ($data['exchange_rate'] ?? 4100);

            $invoice = $this->createOrFetchInvoice($session, $order, $subtotal, $rate);

            $this->recordPayment($invoice, $data, $rate);

            $this->closeSession($session, $invoice);

            return $invoice;
        });
    }

    private function createOrFetchInvoice(
        TableSession $session,
        Order $order,
        float $subtotal,
        float $rate,
    ): Invoice {
        $exchangeRate = ExchangeRate::where('owner_id', $order->store->owner_id)
            ->latest('effective_from')
            ->first();

        return Invoice::firstOrCreate(
            ['session_id' => $session->id],
            [
                'store_id'         => $order->store_id,
                'exchange_rate_id' => $exchangeRate?->id,
                'subtotal_usd'     => $subtotal,
                'discount_usd'     => 0,
                'total_usd'        => $subtotal,
                'total_khr'        => $subtotal * $rate,
                'status'           => 'issued',
                'issued_at'        => now(),
            ]
        );
    }

    private function recordPayment(Invoice $invoice, array $data, float $rate): void
    {
        [$receivedUsd, $receivedKhr] = $this->resolveAmounts($data, $rate);

        Payment::create([
            'invoice_id'   => $invoice->id,
            'processed_by' => auth()->id(),
            'method'       => $data['method'],
            'amount_usd'   => $receivedUsd,
            'amount_khr'   => $receivedKhr,
            'processed_at' => now(),
        ]);
    }

    private function closeSession(TableSession $session, Invoice $invoice): void
    {
        $orderIds = Order::where('session_id', $session->id)
            ->whereNotIn('status', ['voided'])
            ->pluck('id');

        $invoice->update(['status' => 'paid', 'paid_at' => now()]);
        $session->update(['status' => 'closed', 'closed_at' => now()]);

        Order::whereIn('id', $orderIds)->update(['status' => 'served']);

        KitchenTicket::whereIn('order_id', $orderIds)
            ->whereNotIn('status', ['ready'])
            ->update(['status' => 'ready', 'ready_at' => now()]);
    }

    /**
     * @return array{float, float} [receivedUsd, receivedKhr]
     */
    private function resolveAmounts(array $data, float $rate): array
    {
        if ($data['method'] === 'cash') {
            $receivedUsd = (float) str_replace(',', '', $data['amount_received_usd'] ?? '0');
            $receivedKhr = (float) str_replace(',', '', $data['amount_received_khr'] ?? '0');
        } else {
            $receivedUsd = (float) str_replace(',', '', $data['amount_received'] ?? '0');
            $receivedKhr = $receivedUsd * $rate;
        }

        return [$receivedUsd, $receivedKhr];
    }
}
