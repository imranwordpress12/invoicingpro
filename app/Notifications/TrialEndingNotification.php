<?php

namespace App\Notifications;

use App\Models\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TrialEndingNotification extends Notification
{
    use Queueable;

    public function __construct(public Company $company, public int $daysLeft) {}

    public function via(object $notifiable): array { return ['mail']; }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("⏰ Your Trial Ends in {$this->daysLeft} Days")
            ->greeting('Hi ' . $this->company->name . ',')
            ->line("Your free trial for **" . config('app.name') . "** ends in **{$this->daysLeft} days**.")
            ->line('To continue using all features without interruption, please upgrade your subscription plan.')
            ->action('Upgrade Now', route('company.subscription.index'))
            ->line('If you have any questions, we\'re happy to help!')
            ->salutation('The ' . config('app.name') . ' Team');
    }
}
