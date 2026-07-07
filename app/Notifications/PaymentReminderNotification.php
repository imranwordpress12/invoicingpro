<?php

namespace App\Notifications;

use App\Models\Company;
use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentReminderNotification extends Notification
{
    use Queueable;

    public function __construct(public Company $company, public ?Invoice $invoice = null) {}

    public function via(object $notifiable): array { return ['mail']; }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject('⚠️ Payment Reminder - Action Required')
            ->greeting('Hi ' . $this->company->name . ',')
            ->line('This is a reminder that you have an outstanding payment due.');

        if ($this->invoice) {
            $message->line('**Invoice:** ' . $this->invoice->invoice_number)
                ->line('**Amount Due:** $' . number_format($this->invoice->total, 2))
                ->line('**Due Date:** ' . $this->invoice->due_date?->format('F j, Y'));
        }

        return $message
            ->line('Failure to pay may result in account suspension.')
            ->action('Pay Now', route('company.payments.index'))
            ->salutation('The ' . config('app.name') . ' Team');
    }
}
