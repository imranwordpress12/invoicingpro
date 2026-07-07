<?php

use App\Jobs\CleanupLogsJob;
use App\Jobs\GenerateMonthlyInvoicesJob;
use App\Jobs\SendPaymentReminderJob;
use App\Jobs\SendTrialEndingReminderJob;
use App\Jobs\SuspendOverdueCompaniesJob;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new GenerateMonthlyInvoicesJob)->monthlyOn(1, '00:00')
    ->name('generate-monthly-invoices')
    ->withoutOverlapping();

Schedule::job(new SendTrialEndingReminderJob)->daily()
    ->name('send-trial-reminders')
    ->withoutOverlapping();

Schedule::job(new SuspendOverdueCompaniesJob)->dailyAt('01:00')
    ->name('suspend-overdue-companies')
    ->withoutOverlapping();

Schedule::job(new SendPaymentReminderJob)->dailyAt('09:00')
    ->name('send-payment-reminders')
    ->withoutOverlapping();

Schedule::job(new CleanupLogsJob)->weekly()
    ->name('cleanup-logs')
    ->withoutOverlapping();

// Mark overdue invoices daily
Schedule::call(function () {
    app(\App\Services\InvoiceService::class)->markOverdueInvoices();
})->daily()->name('mark-overdue-invoices');
