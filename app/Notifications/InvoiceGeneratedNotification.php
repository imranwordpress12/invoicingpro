<?php

namespace App\Notifications;

use App\Models\Company;
use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InvoiceGeneratedNotification extends Notification
{
    use Queueable;

    public function __construct(public Company $company, public Invoice $invoice) {}

    public function via(object $notifiable): array { return ['mail']; }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Invoice ' . $this->invoice->invoice_number . ' Generated')
            ->greeting('Hi ' . $this->company->name . ',')
            ->line('A new invoice has been generated for your account.')
            ->line('**Invoice Number:** ' . $this->invoice->invoice_number)
            ->line('**Amount:** $' . number_format($this->invoice->total, 2) . ' ' . $this->invoice->currency)
            ->line('**Due Date:** ' . $this->invoice->due_date?->format('F j, Y'))
            ->action('View Invoice', route('company.account.invoices.show', $this->invoice))
            ->line('Please ensure timely payment to avoid service interruption.')
            ->salutation('The ' . config('app.name') . ' Team');
    }
}
