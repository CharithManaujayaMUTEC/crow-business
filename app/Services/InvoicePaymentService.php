<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Services\Sms\NotifySmsService;
use Illuminate\Support\Facades\DB;

class InvoicePaymentService
{
    public function outstanding(Invoice $invoice): float
    {
        $paid = (float) $invoice->payments()->sum('amount');

        return max(0, round((float) $invoice->total - $paid, 2));
    }

    /**
     * Record a payment against an invoice and run the usual follow-ups
     * (balance/status update, payment slip PDF, SMS).
     */
    public function pay(Invoice $invoice, array $data): Payment
    {
        $payment = DB::transaction(fn () => Payment::create([
            'invoice_id' => $invoice->id,
            'customer_id' => $invoice->customer_id,
            'amount' => $data['amount'],
            'paid_at' => $data['paid_at'] ?? now(),
            'method' => $data['method'] ?? null,
            'reference' => $data['reference'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]));

        $this->afterRecorded($payment, ! ($data['skip_sms'] ?? false));

        return $payment;
    }

    /**
     * Shared by the Payments create page and the invoice checkout action.
     */
    public function afterRecorded(Payment $payment, bool $sendSms = true): void
    {
        $invoice = Invoice::with('customer')->findOrFail($payment->invoice_id);

        $balance = $this->outstanding($invoice);

        $invoice->update([
            'balance' => $balance,
            'status' => $balance <= 0 ? 'paid' : 'partially_paid',
        ]);

        app(PdfDocumentService::class)->paymentSlip($payment);

        if (! $sendSms || ! $invoice->customer?->phone) {
            return;
        }

        $paymentAmount = number_format((float) $payment->amount, 2);

        $message = "Crow.lk: We received your payment of LKR {$paymentAmount} for invoice {$invoice->number}.";

        $message .= $balance <= 0
            ? ' Your invoice has been fully paid. Thank you.'
            : ' Remaining balance: LKR ' . number_format($balance, 2) . '.';

        app(NotifySmsService::class)->send(
            customer: $invoice->customer,
            message: $message,
            type: 'payment_received',
            referenceType: 'payment',
            referenceId: $payment->id,
        );
    }
}
