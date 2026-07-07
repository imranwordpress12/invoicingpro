<?php

use App\Http\Controllers\Company;
use App\Http\Controllers\SuperAdmin;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/super-admin/login');

// ─── Super Admin ─────────────────────────────────────────────────────────────
Route::prefix('super-admin')->name('super-admin.')->group(function () {
    Route::middleware('guest:super_admin')->group(function () {
        Route::get('login', [SuperAdmin\AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [SuperAdmin\AuthController::class, 'login']);
    });

    Route::middleware(['super_admin', 'audit'])->group(function () {
        Route::post('logout', [SuperAdmin\AuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', [SuperAdmin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('companies', SuperAdmin\CompanyController::class)->except(['show']);

        Route::get('payments', [SuperAdmin\PaymentController::class, 'index'])->name('payments.index');
        Route::patch('payments/{payment}/status', [SuperAdmin\PaymentController::class, 'updateStatus'])->name('payments.update-status');

        Route::get('notifications', [SuperAdmin\NotificationSettingsController::class, 'index'])->name('notifications.index');
        Route::put('notifications', [SuperAdmin\NotificationSettingsController::class, 'update'])->name('notifications.update');

        Route::get('settings/password', [SuperAdmin\PasswordController::class, 'edit'])->name('settings.password');
        Route::put('settings/password', [SuperAdmin\PasswordController::class, 'update'])->name('settings.password.update');

        Route::get('audit-logs', [SuperAdmin\AuditLogController::class, 'index'])->name('audit-logs.index');
    });
});

// ─── Company ───────────────────────────────────────────────────────────────────
Route::prefix('company')->name('company.')->group(function () {
    Route::middleware('guest:company')->group(function () {
        Route::get('login', [Company\AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [Company\AuthController::class, 'login']);
    });

    Route::middleware(['company', 'company.suspended', 'audit'])->group(function () {
        Route::post('logout', [Company\AuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', [Company\DashboardController::class, 'index'])->name('dashboard');

        // FBR Sales Invoices
        Route::get('invoices/submitted', [Company\SalesInvoiceController::class, 'submitted'])->name('invoices.submitted');
        Route::get('invoices/drafts', [Company\SalesInvoiceController::class, 'drafts'])->name('invoices.drafts');
        Route::get('invoices/create', [Company\SalesInvoiceController::class, 'create'])->name('invoices.create');
        Route::post('invoices', [Company\SalesInvoiceController::class, 'store'])->name('invoices.store');
        Route::get('invoices/bulk', [Company\SalesInvoiceController::class, 'bulk'])->name('invoices.bulk');
        Route::post('invoices/bulk', [Company\SalesInvoiceController::class, 'bulkProcess'])->name('invoices.bulk.process');
        Route::get('invoices/template', [Company\SalesInvoiceController::class, 'downloadTemplate'])->name('invoices.template');
        Route::get('invoices/{salesInvoice}', [Company\SalesInvoiceController::class, 'show'])->name('invoices.show');

        // Master Data
        Route::resource('customers', Company\CustomerController::class)->except(['show']);
        Route::resource('items', Company\ItemController::class)->except(['show']);

        // System Settings
        Route::get('settings/password', [Company\PasswordController::class, 'edit'])->name('settings.password');
        Route::put('settings/password', [Company\PasswordController::class, 'update'])->name('settings.password.update');
        Route::get('compliance', [Company\ComplianceController::class, 'index'])->name('compliance');

        // Account & Subscription Billing
        Route::get('account/billing', [Company\AccountController::class, 'billing'])->name('account.billing');
        Route::get('profile', [Company\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [Company\ProfileController::class, 'update'])->name('profile.update');
        Route::get('subscription', [Company\SubscriptionController::class, 'index'])->name('subscription.index');
        Route::post('subscription/upgrade', [Company\SubscriptionController::class, 'upgrade'])->name('subscription.upgrade');
        Route::get('account/invoices', [Company\InvoiceController::class, 'index'])->name('account.invoices.index');
        Route::get('account/invoices/{invoice}', [Company\InvoiceController::class, 'show'])->name('account.invoices.show');
        Route::get('account/invoices/{invoice}/download', [Company\InvoiceController::class, 'download'])->name('account.invoices.download');
        Route::get('payments', [Company\PaymentController::class, 'index'])->name('payments.index');
        Route::get('payments/export', [Company\PaymentController::class, 'export'])->name('payments.export');
        Route::get('payments/create/{invoice}', [Company\PaymentController::class, 'create'])->name('payments.create');
        Route::post('payments/{invoice}', [Company\PaymentController::class, 'store'])->name('payments.store');
        Route::get('notifications', [Company\NotificationController::class, 'index'])->name('notifications.index');
        Route::patch('notifications/{notification}/read', [Company\NotificationController::class, 'markRead'])->name('notifications.read');
        Route::patch('notifications/read-all', [Company\NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    });
});
