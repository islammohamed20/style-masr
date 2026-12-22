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
    public function __construct(private PaymentService $paymentService) {}

    /**
     * Paymob calls this twice: from its server (POST), and by sending the customer's browser back (GET).
     */
    public function callback(Request $request, string $method)
    {
        $method = strtolower($method);
        $verification = $method === 'paymob' ? $this->paymentService->verifyCallback($method, $request->all()) : [];

        // Nothing changes for a callback that can't be proven genuine.
        if (! ($verification['valid'] ?? false)) {
            Log::warning('Payment callback refused', ['method' => $method, 'reason' => $verification['message'] ?? 'unsupported']);

            return $this->respond($request, null, 'failed', 400);
        }

        $order = Order::where('order_number', $verification['order_number'])->where('payment_method', $method)->first();

        if (! $order) {
            Log::warning('Payment callback order not found', ['method' => $method, 'order_number' => $verification['order_number']]);

            return $this->respond($request, null, 'failed', 404);
        }

        $status = $verification['status'];

        if ($status === 'paid' && round($verification['amount'], 2) < round((float) $order->total, 2)) {
            Log::error('Payment callback amount is less than the order total', ['order_number' => $order->order_number, 'amount' => $verification['amount']]);
            $status = 'failed';
        }

        // Both calls can arrive together: let one of them make the change.
        Cache::lock("payment-callback:{$order->id}", 10)->get(fn () => $this->record($order->refresh(), $status));

        return $this->respond($request, $order->refresh(), $status);
    }

    private function record(Order $order, string $status): void
    {
        if ($order->payment_status === 'paid' || $status === 'pending') {
            return;
        }

        if ($status !== 'paid') {
            $order->update(['payment_status' => 'failed']);

            return;
        }

        $confirmed = $order->status === 'pending';
        $order->payment_status = 'paid';
        if ($confirmed) {
            $order->status = 'confirmed';
            $order->confirmed_at = now();
        }
        $order->save();

        if ($confirmed && $order->phone) {
            try {
                app(WhatsAppService::class)->sendByEvent('order.confirmed', $order->phone, [
                    'customer_name' => $order->first_name.' '.$order->last_name,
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

    private function respond(Request $request, ?Order $order, string $status, int $code = 200)
    {
        if ($request->isMethod('GET')) {
            return $order
                ? redirect()->route('checkout.success', $order)
                : redirect()->route('home')->with('error', __('messages.ui.pay_not_confirmed'));
        }

        return response()->json(['success' => $status === 'paid', 'status' => $order?->payment_status ?? $status], $code);
    }
}
