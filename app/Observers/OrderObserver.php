<?php

namespace App\Observers;

use App\Models\AdminNotification;
use App\Models\Order;

class OrderObserver
{
    public function created(Order $order): void
    {
        try {
            AdminNotification::create([
                'type'    => AdminNotification::TYPE_ORDER,
                'title'   => 'طلب جديد',
                'message' => "تم استلام طلب جديد رقم #{$order->order_number} بقيمة " . number_format($order->total, 2) . " ج.م",
                'data'    => [
                    'order_id'     => $order->id,
                    'order_number' => $order->order_number,
                    'total'        => $order->total,
                ],
                'icon' => 'fas fa-shopping-cart',
                'url'  => route('control-style.orders.show', $order),
            ]);
        } catch (\Throwable $e) {
            // لا نوقف العملية إذا فشل إنشاء الإشعار
        }
    }
}
