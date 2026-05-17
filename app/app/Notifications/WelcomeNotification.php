<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification
{
    use Queueable;

    public function __construct() {}

    // Kirim via email DAN database
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    // Isi notifikasi EMAIL
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Selamat Datang di ' . config('app.name'))
            ->greeting('Halo, ' . $notifiable->name . '! 👋')
            ->line('Selamat datang! Akun kamu berhasil dibuat.')
            ->line('Kami senang kamu bergabung bersama kami.')
            ->action('Mulai Sekarang', url('/'))
            ->line('Terima kasih telah mendaftar!');
    }

    // Isi notifikasi DATABASE
    public function toDatabase(object $notifiable): array
    {
        return [
            'message' => 'Selamat datang, ' . $notifiable->name . '! Akun kamu berhasil dibuat.',
        ];
    }
}
