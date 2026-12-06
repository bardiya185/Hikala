<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderPlacedNotification extends Notification
{
    use Queueable;

    public function __construct(public Order $order) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type'    => 'info',
            'title'   => 'سفارش شما ثبت شد 🛍️',
            'message' => "سفارش شما با شماره {$this->order->id} با موفقیت ثبت شد.",
            'url'     => "/orders/{$this->order->id}",
        ];
    }
}