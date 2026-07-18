<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ["mail", "database"];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $statusLabels = [
            "confirmed" => "تم تأكيد الطلب",
            "processing" => "قيد التجهيز",
            "shipped" => "تم الشحن",
            "delivered" => "تم التسليم",
            "cancelled" => "تم الإلغاء",
            "returned" => "تم الإرجاع",
        ];

        $statusLabel = $statusLabels[$this->order->status] ?? $this->order->status;

        return (new MailMessage)
            ->subject("تحديث حالة الطلب #{$this->order->order_number} - Style Masr")
            ->greeting("أهلاً {$this->order->first_name}!")
            ->line("تم تحديث حالة طلبك رقم {$this->order->order_number} إلى: {$statusLabel}")
            ->action("متابعة الطلب", url(route("orders.show", $this->order)))
            ->line("نشكرك على ثقتك في Style Masr.");
    }

    public function toArray(object $notifiable): array
    {
        return [
            "order_id" => $this->order->id,
            "order_number" => $this->order->order_number,
            "status" => $this->order->status,
            "message" => "تم تحديث حالة الطلب رقم {$this->order->order_number}",
        ];
    }
}