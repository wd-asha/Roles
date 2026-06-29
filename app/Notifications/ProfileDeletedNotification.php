<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProfileDeletedNotification extends Notification
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Анкета удалена')
            ->greeting('Здравствуйте!')
            ->line('Ваша анкета на сайте знакомств была успешно удалена.')
            ->line('Все связанные данные анкеты и фотографии удалены.')
            ->salutation('С уважением, roles.ru');
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
