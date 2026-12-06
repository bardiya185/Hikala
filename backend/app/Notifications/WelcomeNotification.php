<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification
{
    use Queueable;

    public function __construct() {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type'    => 'success',
            'title'   => 'خوش آمدید! 🎉',
            'message' => 'به فروشگاه ما خوش آمدید. از حضور شما بسیار خوشحالیم!',
            'url'     => '/profile',
        ];
    }
}