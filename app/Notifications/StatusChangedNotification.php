<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StatusChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public string $type, public ?string $reason = null)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return match ($this->type) {
            'approved' => (new MailMessage)
                ->greeting('Добрый день')
                ->salutation('с уважением roles.ru')
                ->subject('Ваша анкета одобрена')
                ->line('Ваша анкета прошла модерацию.'),

            'rejected' => (new MailMessage)
                ->greeting('Добрый день')
                ->salutation('с уважением roles.ru')
                ->subject('Ваша анкета отклонена')
                ->line('Ваша анкета была отклонена.')
                ->line("Причина: {$this->reason}"),

            'block' => (new MailMessage)
                ->greeting('Добрый день')
                ->salutation('с уважением roles.ru')
                ->subject('Ваш аккаунт заблокирован')
                ->line('Ваша анкета заблокирована администратором. Если вы считаете это ошибкой — обратитесь в поддержку.')
                ->line($this->reason),

            'unblock' => (new MailMessage)
                ->greeting('Добрый день')
                ->salutation('с уважением roles.ru')
                ->subject('Блокировка аккаунта снята')
                ->line('Ваш аккаунт снова активен.'),

            default => (new MailMessage)
                ->greeting('Добрый день')
                ->salutation('с уважением roles.ru')
                ->subject('Статус аккаунта обновлен')
                ->line('Статус вашего аккаунта изменился.'),
        };
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
