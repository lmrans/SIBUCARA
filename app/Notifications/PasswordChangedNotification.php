<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordChangedNotification extends Notification
{
    use Queueable;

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
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Password Akun SIBUCARA PRO Telah Diubah')
            ->greeting('Halo, '.$notifiable->name.'!')
            ->line('Password akun SIBUCARA PRO Anda baru saja berhasil diubah.')
            ->line('Jika Anda merasa tidak melakukan perubahan ini, segera hubungi administrator dan amankan akun Anda.')
            ->action('Masuk ke SIBUCARA PRO', route('login'))
            ->line('Waktu perubahan: '.$notifiable->updated_at?->format('d M Y, H:i').' UTC.');
    }
}
