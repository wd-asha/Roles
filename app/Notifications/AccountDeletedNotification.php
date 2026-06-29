<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountDeletedNotification extends Notification
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Аккаунт удалён')
            ->greeting('Здравствуйте!')
            ->line('Ваш аккаунт был удалён.')
            ->line('Все связанные данные профиля также удалены.')
            ->line('Если удаление было выполнено не вами — срочно обратитесь в поддержку.')
            ->salutation('С уважением, roles.ru');
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
