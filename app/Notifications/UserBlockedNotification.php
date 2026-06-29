<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserBlockedNotification extends Notification
{
    use Queueable;

    public string $reason;
    public \DateTime $blockedUntil;

    /**
     * Create a new notification instance.
     */
    public function __construct(\DateTime $blockedUntil, string $reason)
    {
        $this->blockedUntil = $blockedUntil;
        $this->reason = $reason;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->greeting('Добрый день')
            ->salutation('с уважением roles.ru')
            ->subject('Ваша анкета заблокирована')
            ->line('Ваша анкета заблокирована администратором до '
                . $this->blockedUntil->format('d.m.Y')
                . ' по причине: ' . $this->reason . '. '
                . 'Разблокировка произойдет автоматически, когда войдете в аккаунт после указанной даты. '
                . 'Если вы считаете это ошибкой — обратитесь в поддержку.')
            ->line($this->reason);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray($notifiable)
    {
        return [
            'message' => 'Ваша анкета заблокирована администратором до '
                . $this->blockedUntil->format('d.m.Y')
                . ' по причине: ' . $this->reason . '. '
                    . 'Разблокировка произойдет автоматически, когда войдете в аккаунт после указанной даты. '
                . 'Если вы считаете это ошибкой — обратитесь в поддержку.',
            'type' => 'block',
        ];
    }
}
