<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountLockedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected User $lockedUser,
        protected string $ipAddress
    ) {}

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Build the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Account Locked — EHCA-SMS')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('A user account has been locked due to too many failed login attempts.')
            ->line('**User Name:** ' . $this->lockedUser->name)
            ->line('**Email:** ' . $this->lockedUser->email)
            ->line('**Locked At:** ' . ($this->lockedUser->locked_at?->format('Y-m-d H:i:s') ?? now()->format('Y-m-d H:i:s')))
            ->line('**IP Address:** ' . $this->ipAddress)
            ->action('Manage Users', url('/admin/users'))
            ->line('Please review this account and unlock it if appropriate.')
            ->salutation('EHCA-SMS Security System');
    }
}
