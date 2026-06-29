<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Event;
use App\Listeners\CreateProfileAfterEmailVerified;
use Illuminate\Pagination\Paginator;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        VerifyEmail::toMailUsing(function ($notifiable, $url) {
            return (new MailMessage)
                ->subject('Подтверждение адреса электронной почты')
                ->greeting('Здравствуйте!')
                ->line('Пожалуйста, подтвердите ваш email.')
                ->action('Подтвердить Email', $url)
                ->line('Если кнопка не работает, перейдите по ссылке:')
                ->line($url)
                ->salutation('С уважением, ' . config('app.name'));
        });

        Event::listen(Verified::class, CreateProfileAfterEmailVerified::class);
        Paginator::useBootstrapFour();
    }
}
