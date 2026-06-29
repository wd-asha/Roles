<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class SupportReplyNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $supportMessage
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Ответ службы поддержки')
            ->greeting('Здравствуйте!')
            ->line('Вы получили новый ответ от службы поддержки:')
            ->line(Str::limit($this->supportMessage, 500))
            ->line('Спасибо, что пользуетесь нашим сервисом.');
    }
}
