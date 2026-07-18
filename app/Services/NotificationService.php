<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use App\Notifications\OrderConfirmation;
use App\Notifications\OrderStatusUpdated;
use Illuminate\Support\Facades\Notification;

class NotificationService extends BaseService
{
    public function sendOrderConfirmation(Order $order): void
    {
        Notification::send($order->user, new OrderConfirmation($order));
    }

    public function sendOrderStatusUpdate(Order $order): void
    {
        Notification::send($order->user, new OrderStatusUpdated($order));
    }

    public function sendOrderConfirmationSms(Order $order): void
    {
        // Integration with SMS provider (e.g., Twilio, OTPLess)
        $message = "شكراً لطلبك من Style Masr! رقم طلبك: {$order->order_number} - إجمالي: " . number_format($order->total) . " ج.م";
        $this->sendSms($order->phone, $message);
    }

    public function sendAdminNotification(Order $order): void
    {
        $admins = User::where("is_admin", true)->get();
        Notification::send($admins, new OrderConfirmation($order));
    }

    public function sendWelcomeMessage(User $user): void
    {
        $message = "أهلاً بك في Style Masr! 🎉 اكتشفي أحدث صيحات الموضة";
        $this->sendSms($user->phone, $message);
    }

    public function sendShippingUpdate(Order $order): void
    {
        $message = "تم شحن طلبك رقم {$order->order_number} من Style Masr 📦";
        if ($order->tracking_number) {
            $message .= " - رقم التتبع: {$order->tracking_number}";
        }
        $this->sendSms($order->phone, $message);
    }

    public function sendSms(string $phone, string $message): bool
    {
        if (empty($phone)) return false;
        // TODO: Implement SMS provider integration
        \Illuminate\Support\Facades\Log::info("SMS to {$phone}: {$message}");
        return true;
    }
}