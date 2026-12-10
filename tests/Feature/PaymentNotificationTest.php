<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_paid_order_survives_a_late_notification(): void
    {
        config(['midtrans.signature_key' => 'fixture-signature-key']);
        $order = Order::create([
            'invoice_number' => 'WEB-TEST-1234',
            'status' => 'pending',
            'subtotal' => 10000,
            'tax_amount' => 1000,
            'total' => 11000,
            'payment_method' => 'gateway',
            'payment_status' => 'unpaid',
        ]);

        $payload = [
            'order_id' => $order->invoice_number,
            'status_code' => '200',
            'gross_amount' => '11000.00',
            'transaction_id' => 'test-payment',
            'transaction_status' => 'settlement',
        ];
        $payload['signature_key'] = hash('sha512', $order->invoice_number.'20011000.00fixture-signature-key');

        $this->postJson('/api/midtrans-webhook', $payload)->assertOk();
        $this->assertSame('paid', $order->fresh()->payment_status);

        $payload['status_code'] = '201';
        $payload['transaction_status'] = 'pending';
        $payload['signature_key'] = hash('sha512', $order->invoice_number.'20111000.00fixture-signature-key');
        $this->postJson('/api/midtrans-webhook', $payload)->assertOk();
        $this->assertSame('completed', $order->fresh()->status);
    }
}
