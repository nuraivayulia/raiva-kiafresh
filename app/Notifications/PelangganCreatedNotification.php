<?php

namespace App\Notifications;

use App\Models\Pelanggan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PelangganCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly Pelanggan $pelanggan) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Data pelanggan baru ditambahkan')
            ->greeting('Halo, '.$notifiable->name)
            ->line('Pelanggan baru berhasil ditambahkan ke Kia Fresh.')
            ->line('Nama: '.$this->pelanggan->nama)
            ->line('Nomor HP: '.$this->pelanggan->no_hp)
            ->line('Alamat: '.($this->pelanggan->alamat ?: 'Tidak dicantumkan'));
    }
}
