<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification
{
    use Queueable;

    public function __construct() {}

    public function via(object $notifiable): array
    {
        return ["mail"];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("أهلاً بك في Style Masr!")
            ->greeting("أهلاً {$notifiable->name}!")
            ->line("نرحب بك في Style Masr، متجر الأزياء الأول في مصر.")
            ->line("اكتشفي أحدث صيحات الموضة والأزياء العصرية بأسعار مناسبة.")
            ->action("تسوقي الآن", url(route("home")))
            ->line("نتمنى لك تجربة تسوق رائعة!");
    }
}