<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Payment\PaymentService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class PaymentCallbackController extends Controller
{
    public function __construct(private PaymentService $paymentService)
    {
    }

    public function callback(Request $request, string $method)
    {
        $method = strtolower($method);
        if (!in_array($method, ['paymob', 'fawry', 'cod'], true)) {
            return response()->json(['success' => false, 'message' => 'Unsupported payment method'], 400);
        }

        $payload = $request->all();

        $verification = $this->paymentService->verifyCallback($method, $payload);
        $orderNumber = $this->extractOrderNumber($method, $payload, $verification);

        if (!$orderNumber) {
            Log::warning('Payment callback missing order identifier', [
                'method' => $method,
                'payload' => $payload,
            ]);

            return response()->json(['success' => false, 'message' => 'Order identifier is missing'], 422);
        }

        $order = Order::where('order_number', $orderNumber)->first();
        if (!$order) {
            Log::warning('Payment callback order not found', [
                'method' => $method,
                'order_number' => $orderNumber,
            ]);

            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        // Prevent race conditions and duplicate status updates from repeated callbacks.
        $lockKey = sprintf('payment-callback:%s:%s', $method, $orderNumber);
        $lock = Cache::lock($lockKey, 10);

        if ($lock->get()) {
            try {
                if (($verification['success'] ?? false) && ($verification['status'] ?? null) === 'paid') {
                    if ($order->payment_status !== 'paid') {
                        $order->payment_status = 'paid';
                        $statusChanged = false;
                        if ($order->status === 'pending') {
                            $order->status = 'confirmed';
                            $order->confirmed_at = now();
                            $statusChanged = true;
                        }
                        $order->save();

                        if ($statusChanged && $order->phone) {
                            try {
                                app(WhatsAppService::class)->sendByEvent('order.confirmed', $order->phone, [
                                    'customer_name' => $order->first_name . ' ' . $order->last_name,
                                    'order_number' => $order->order_number,
                                    'total' => number_format((float) $order->total, 2),
                                ]);
                            } catch (\Throwable $e) {
                                Log::channel('whatsapp')->warning('Failed to send WhatsApp payment confirmation', [
                                    'order_id' => $order->id,
                                    'error' => $e->getMessage(),
                                ]);
                            }
                        }
                    }
                } else {
                    if ($order->payment_status === 'pending') {
                        $order->payment_status = 'failed';
                        $order->save();
                    }
                }
            } finally {
                $lock->release();
            }
        } else {
            return response()->json(['success' => true, 'status' => $order->payment_status]);
        }

        return response()->json([
            'success' => (bool) ($verification['success'] ?? false),
            'status' => $verification['status'] ?? 'failed',
        ]);
    }

    private function extractOrderNumber(string $method, array $payload, array $verification): ?string
    {
        if ($method === 'paymob') {
            return $payload['merchant_order_id']
                ?? data_get($payload, 'obj.order.merchant_order_id')
                ?? data_get($verification, 'order_number');
        }

        if ($method === 'fawry') {
            return $payload['merchantRefNum'] ?? data_get($verification, 'order_number');
        }

        return null;
    }
}
