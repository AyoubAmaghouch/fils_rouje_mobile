<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PaymentServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_partial_payment_updates_invoice_and_overpayment_is_rejected(): void
    {
        $user = User::factory()->create();
        $client = Client::factory()->for($user)->create(['name' => 'Client A']);
        $invoice = Invoice::factory()->for($user)->for($client)->create([
            'number' => 'INV-001',
            'status' => 'sent',
            'currency' => 'MAD',
            'subtotal' => '100.00',
            'tax_amount' => '0.00',
            'total_amount' => '100.00',
        ]);
        $service = app(PaymentService::class);

        $service->record($user, $invoice->id, '40.00', '2026-12-21', 'transfer');

        $this->assertDatabaseHas('payments', [
            'invoice_id' => $invoice->id,
            'user_id' => $user->id,
            'amount' => '40.00',
        ]);
        $this->assertDatabaseHas('invoices', ['id' => $invoice->id, 'status' => 'partial']);

        try {
            $service->record($user, $invoice->id, '60.01', '2026-12-21', 'transfer');
            $this->fail('A payment greater than the outstanding balance should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('amount', $exception->errors());
        }

        $this->assertDatabaseCount('payments', 1);
        $this->assertDatabaseHas('invoices', ['id' => $invoice->id, 'status' => 'partial']);
    }

    public function test_payment_is_scoped_to_the_invoice_owner(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $client = Client::factory()->for($owner)->create(['name' => 'Client A']);
        $invoice = Invoice::factory()->for($owner)->for($client)->create([
            'number' => 'INV-002',
            'status' => 'sent',
            'currency' => 'MAD',
            'total_amount' => '100.00',
        ]);

        $this->expectException(ModelNotFoundException::class);

        app(PaymentService::class)->record($otherUser, $invoice->id, '10.00', '2026-12-21');
    }

    public function test_payment_is_rejected_for_a_draft_invoice(): void
    {
        $user = User::factory()->create();
        $client = Client::factory()->for($user)->create();
        $invoice = Invoice::factory()->for($user)->for($client)->create([
            'status' => 'draft',
            'total_amount' => '100.00',
        ]);

        try {
            app(PaymentService::class)->record($user, $invoice->id, '10.00', '2026-12-21');
            $this->fail('A draft invoice should not accept a payment.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('invoice', $exception->errors());
        }

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_payment_rejects_an_amount_with_more_than_two_decimal_places(): void
    {
        $user = User::factory()->create();
        $client = Client::factory()->for($user)->create();
        $invoice = Invoice::factory()->for($user)->for($client)->create([
            'status' => 'sent',
            'total_amount' => '100.00',
        ]);

        try {
            app(PaymentService::class)->record($user, $invoice->id, '10.001', '2026-12-21');
            $this->fail('An amount with unsupported precision should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('amount', $exception->errors());
        }

        $this->assertDatabaseCount('payments', 0);
    }
}
