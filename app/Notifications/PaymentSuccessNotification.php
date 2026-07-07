<?php

namespace App\Notifications;

use App\Models\Company;
use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentSuccessNotification extends Notification
{
    use Queueable;

    public function __construct(public Company $company, public Payment $payment) {}

    public function via(object $notifiable): array { return ['mail']; }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('✅ Payment Confirmed - ' . $this->payment->reference_number)
            ->greeting('Hi ' . $this->company->name . ',')
            ->line('We have successfully received your payment. Thank you!')
            ->line('**Reference:** ' . $this->payment->reference_number)
            ->line('**Amount Paid:** $' . number_format($this->payment->amount, 2) . ' ' . $this->payment->currency)
            ->line('**Date:** ' . $this->payment->paid_at?->format('F j, Y H:i'))
            ->action('View Receipt', route('company.payments.index'))
            ->line('Your subscription is now active.')
            ->salutation('The ' . config('app.name') . ' Team');
    }
}
