<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderConfirmation extends Notification
{
    use Queueable;

    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ["mail", "database"];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $itemsList = "";
        foreach ($this->order->items as $item) {
            $itemsList .= "- {$item->product_name} (x{$item->quantity}) - " . number_format($item->subtotal) . " ج.م\n";
        }

        return (new MailMessage)
            ->subject("تأكيد الطلب #{$this->order->order_number} - Style Masr")
            ->greeting("أهلاً {$this->order->first_name}!")
            ->line("شكراً لطلبك من Style Masr. تم استلام طلبك بنجاح.")
            ->line("رقم الطلب: {$this->order->order_number}")
            ->line("إجمالي المبلغ: " . number_format($this->order->total) . " ج.م")
            ->line("المنتجات:")
            ->line($itemsList)
            ->action("متابعة الطلب", url(route("orders.show", $this->order)))
            ->line("سنقوم بإشعارك عند تحديث حالة الطلب.");
    }

    public function toArray(object $notifiable): array
    {
        return [
            "order_id" => $this->order->id,
            "order_number" => $this->order->order_number,
            "total" => $this->order->total,
            "message" => "تم إنشاء الطلب رقم {$this->order->order_number} بنجاح",
        ];
    }
}