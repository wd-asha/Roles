<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReportStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private string $status,
        private ?string $reason = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Результат рассмотрения жалобы')
            ->greeting('Здравствуйте!');

        if ($this->status === 'reviewed') {
            $mail
                ->line('Ваша жалоба была рассмотрена администрацией сайта.')
                ->line('Жалоба признана обоснованной.')
                ->line('Пользователь-нарушитель был временно заблокирован.');

            if ($this->reason) {
                $mail->line('Причина жалобы: ' . $this->reason);
            }

            return $mail->line('Спасибо за помощь в поддержании безопасности сервиса.');
        }

        if ($this->status === 'rejected') {
            return $mail
                ->line('Ваша жалоба была рассмотрена администрацией сайта.')
                ->line('По результатам проверки нарушение не подтвердилось.')
                ->line('Жалоба была отклонена.')
                ->line('Спасибо за обращение.');
        }

        return $mail
            ->line('Статус вашей жалобы был обновлён.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'status' => $this->status,
            'reason' => $this->reason,
        ];
    }
}
