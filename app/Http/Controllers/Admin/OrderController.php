<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;
use App\Services\NotificationService;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService,
        protected WhatsAppService $whatsappService,
    ) {}

    public function index()
    {
        $orders = Order::query()
            ->with("user:id,name")
            ->when(request("search"), function ($query, $search) {
                $query->where("order_number", "like", "%{$search}%")
                    ->orWhere("shipping_first_name", "like", "%{$search}%")
                    ->orWhere("shipping_last_name", "like", "%{$search}%")
                    ->orWhere("shipping_phone", "like", "%{$search}%");
            })
            ->when(request("status"), fn($query, $status) => $query->where("status", $status))
            ->when(request("payment_status"), fn($query, $ps) => $query->where("payment_status", $ps))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view("admin.orders.index", compact("orders"));
    }

    public function create()
    {
        return redirect()->route("control-style.orders.index")->with("warning", "يتم إنشاء الطلبات تلقائيًا من المتجر");
    }

    public function store(Request $request)
    {
        return redirect()->route("control-style.orders.index")->with("warning", "يتم إنشاء الطلبات تلقائيًا من المتجر");
    }

    public function show(Order $order)
    {
        $order->load([
            "user:id,name,email",
            "items.product:id,name_ar,slug,stock_quantity,stock_status,manage_stock,shein_product_id,extra_data",
            "items.variant:id,name_ar,stock_quantity,stock_status",
        ]);
        return view("admin.orders.show", compact("order"));
    }

    public function edit(Order $order)
    {
        return view("admin.orders.edit", compact("order"));
    }

    public function update(UpdateOrderRequest $request, Order $order)
    {
        $validated = $request->validated();

        $timestamps = [];
        if ($validated["status"] === "confirmed" && !$order->confirmed_at) {
            $timestamps["confirmed_at"] = now();
        }
        if ($validated["status"] === "shipped" && !$order->shipped_at) {
            $timestamps["shipped_at"] = now();
        }
        if ($validated["status"] === "delivered" && !$order->delivered_at) {
            $timestamps["delivered_at"] = now();
        }
        if ($validated["status"] === "cancelled" && !$order->cancelled_at) {
            $timestamps["cancelled_at"] = now();
        }

        $oldStatus = $order->getOriginal('status');
        $order->update(array_merge($validated, $timestamps));

        $this->notificationService->sendOrderStatusUpdate($order);

        $eventMap = [
            'confirmed' => 'order.confirmed',
            'shipped' => 'order.shipped',
            'delivered' => 'order.delivered',
            'cancelled' => 'order.cancelled',
        ];

        $newStatus = $validated['status'];
        if ($newStatus !== $oldStatus && isset($eventMap[$newStatus]) && $order->phone) {
            try {
                $this->whatsappService->sendByEvent($eventMap[$newStatus], $order->phone, [
                    'customer_name' => $order->first_name . ' ' . $order->last_name,
                    'order_number' => $order->order_number,
                    'total' => number_format((float) $order->total, 2),
                    'tracking_number' => $validated['tracking_number'] ?? $order->tracking_number ?? '',
                ]);
            } catch (\Throwable $e) {
                Log::channel('whatsapp')->warning('Failed to send WhatsApp order status update', [
                    'order_id' => $order->id,
                    'status' => $newStatus,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return redirect()->route("control-style.orders.show", $order)->with("success", "تم تحديث حالة الطلب بنجاح");
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route("control-style.orders.index")->with("success", "تم حذف الطلب بنجاح");
    }
}