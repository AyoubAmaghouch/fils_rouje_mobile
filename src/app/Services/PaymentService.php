<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function record(
        User $user,
        int $invoiceId,
        string $amount,
        string $paidAt,
        ?string $method = null,
        ?string $reference = null,
    ): Payment {
        $paymentCents = $this->toMinorUnits($amount);

        if ($paymentCents <= 0) {
            throw ValidationException::withMessages([
                'amount' => 'Le montant du paiement doit être supérieur à zéro.',
            ]);
        }

        return DB::transaction(function () use ($user, $invoiceId, $amount, $paidAt, $method, $reference, $paymentCents) {
            $invoice = Invoice::query()
                ->where('user_id', $user->getKey())
                ->lockForUpdate()
                ->findOrFail($invoiceId);

            if (! in_array($invoice->status, ['sent', 'partial', 'overdue'], true)) {
                throw ValidationException::withMessages([
                    'invoice' => 'Cette facture ne peut pas recevoir de paiement.',
                ]);
            }

            $paidCents = $invoice->payments()
                ->get(['amount'])
                ->sum(fn (Payment $payment) => $this->toMinorUnits($payment->amount));
            $totalCents = $this->toMinorUnits($invoice->total_amount);
            $remainingCents = $totalCents - $paidCents;

            if ($paymentCents > $remainingCents) {
                throw ValidationException::withMessages([
                    'amount' => 'Le paiement dépasse le solde restant de la facture.',
                ]);
            }

            $payment = $invoice->payments()->create([
                'user_id' => $user->getKey(),
                'amount' => $amount,
                'paid_at' => $paidAt,
                'method' => $method,
                'reference' => $reference,
            ]);

            $invoice->status = $paymentCents === $remainingCents ? 'paid' : 'partial';
            $invoice->save();

            return $payment;
        });
    }

    private function toMinorUnits(string $amount): int
    {
        if (! preg_match('/^\d{1,10}(?:\.\d{1,2})?$/D', $amount)) {
            throw ValidationException::withMessages([
                'amount' => 'Le montant doit être un nombre positif avec au maximum deux décimales.',
            ]);
        }

        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '0');

        return ((int) $whole * 100) + (int) str_pad($fraction, 2, '0');
    }
}
