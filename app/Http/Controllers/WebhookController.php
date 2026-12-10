<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class WebhookController extends Controller
{
    public function webhook(Request $request)
    {
        $signatureKey = config('midtrans.signature_key') ?: config('midtrans.server_key');
        if (! $signatureKey) {
            return response()->json(['error' => 'Payment gateway unavailable'], 503);
        }

        $validator = Validator::make($request->all(), [
            'order_id' => ['required', 'string', 'max:100'],
            'status_code' => ['required', 'digits:3'],
            'gross_amount' => ['required', 'numeric', 'min:0'],
            'signature_key' => ['required', 'string', 'size:128'],
            'transaction_status' => ['required', 'string', 'max:30'],
            'transaction_id' => ['required', 'string', 'max:100'],
            'fraud_status' => ['nullable', 'string', 'max:30'],
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => 'Invalid notification'], 422);
        }

        $payload = $validator->validated();
        $signature = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].$signatureKey);
        if (! hash_equals($signature, $payload['signature_key'])) {
            return response()->json(['error' => 'Invalid signature'], 403);
        }

        return DB::transaction(function () use ($payload) {
            $invoice = $payload['order_id'];
            $orders = Order::where('payment_method', 'gateway')->lockForUpdate();
            $order = (clone $orders)->where('invoice_number', $invoice)->first();

            if (! $order && preg_match('/^(.+)-\d{10}$/', $invoice, $matches)) {
                $order = $orders->where('invoice_number', $matches[1])->first();
            }
            if (! $order) {
                return response()->json(['error' => 'Order not found'], 404);
            }
            if ((float) $payload['gross_amount'] !== (float) (int) $order->total) {
                return response()->json(['error' => 'Amount mismatch'], 422);
            }
            if ($order->payment_status === 'paid') {
                return response()->json(['message' => 'Order already paid']);
            }

            $status = $payload['transaction_status'];
            $successful = (int) $payload['status_code'] === 200
                && ($payload['fraud_status'] ?? 'accept') === 'accept';

            if (in_array($status, ['settlement', 'capture'], true) && $successful) {
                $order->reduceStock();
                $order->update([
                    'status' => 'completed',
                    'payment_status' => 'paid',
                    'payment_gateway_ref' => $payload['transaction_id'],
                ]);
            } elseif (in_array($status, ['deny', 'cancel', 'expire'], true)) {
                $order->update(['status' => 'cancelled']);
            }

            return response()->json(['message' => 'Webhook processed']);
        }, attempts: 3);
    }
}
