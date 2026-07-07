<?php

namespace App\Notifications;

use App\Models\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CompanyReactivatedNotification extends Notification
{
    use Queueable;

    public function __construct(public Company $company) {}

    public function via(object $notifiable): array { return ['mail']; }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('🎉 Account Reactivated - ' . config('app.name'))
            ->greeting('Great news, ' . $this->company->name . '!')
            ->line('Your account has been **successfully reactivated**. All features are now available.')
            ->line('Thank you for settling your outstanding balance.')
            ->action('Go to Dashboard', route('company.dashboard'))
            ->line('Welcome back!')
            ->salutation('The ' . config('app.name') . ' Team');
    }
}
