<?php

namespace App\Notifications;

use App\Models\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification
{
    use Queueable;

    public function __construct(public Company $company) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to ' . config('app.name') . '!')
            ->greeting('Welcome, ' . $this->company->name . '!')
            ->line('Your account has been successfully created on ' . config('app.name') . '.')
            ->line('You are now on a **' . ($this->company->subscriptionPlan?->trial_days ?? 14) . '-day free trial** of the ' . ($this->company->subscriptionPlan?->name ?? 'Starter') . ' plan.')
            ->line('Explore all features and enjoy your trial period.')
            ->action('Go to Dashboard', route('company.dashboard'))
            ->line('If you have any questions, please contact our support team.')
            ->salutation('Best regards, The ' . config('app.name') . ' Team');
    }
}
