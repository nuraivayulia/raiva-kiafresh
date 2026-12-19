<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeUser extends Notification
{
    use Queueable;

    public function __construct(public readonly string $resetUrl) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Selamat datang di Kia Fresh')
            ->greeting('Halo, '.$notifiable->name)
            ->line('Akun Anda telah terdaftar dengan email '.$notifiable->email.'.')
            ->line('Gunakan tombol berikut untuk membuat atau mengatur ulang password akun Anda.')
            ->action('Reset Password', $this->resetUrl);
    }
}
