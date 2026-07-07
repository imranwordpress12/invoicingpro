<?php

namespace App\Notifications;

use App\Models\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CompanySuspendedNotification extends Notification
{
    use Queueable;

    public function __construct(public Company $company) {}

    public function via(object $notifiable): array { return ['mail']; }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('🚫 Account Suspended - ' . config('app.name'))
            ->greeting('Hi ' . $this->company->name . ',')
            ->line('Unfortunately, your account has been **suspended** due to non-payment of outstanding invoices.')
            ->line('**Reason:** ' . ($this->company->suspension_reason ?? 'Non-payment'))
            ->line('**What you can still access:** Login, Profile, Billing, Payment Screen, and Invoice History.')
            ->line('To restore full access, please pay all outstanding invoices.')
            ->action('Pay Outstanding Invoices', route('company.payments.index'))
            ->line('If you believe this is an error, please contact our support team.')
            ->salutation('The ' . config('app.name') . ' Team');
    }
}
