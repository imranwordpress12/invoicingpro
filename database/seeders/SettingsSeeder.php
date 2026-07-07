<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'app_name', 'value' => 'Invoice ERP', 'type' => 'string', 'group' => 'general', 'label' => 'Application Name'],
            ['key' => 'default_tax_rate', 'value' => '10', 'type' => 'integer', 'group' => 'billing', 'label' => 'Default Tax Rate (%)'],
            ['key' => 'currency', 'value' => 'USD', 'type' => 'string', 'group' => 'billing', 'label' => 'Default Currency'],
            ['key' => 'grace_period_days', 'value' => '7', 'type' => 'integer', 'group' => 'billing', 'label' => 'Grace Period (days)'],
            ['key' => 'invoice_due_days', 'value' => '7', 'type' => 'integer', 'group' => 'billing', 'label' => 'Invoice Due Days'],
            ['key' => 'trial_reminder_days', 'value' => '3', 'type' => 'integer', 'group' => 'billing', 'label' => 'Trial Reminder Days'],
            ['key' => 'support_email', 'value' => 'support@invoice-erp.com', 'type' => 'string', 'group' => 'general', 'label' => 'Support Email'],
            ['key' => 'company_name', 'value' => 'Invoice ERP Systems', 'type' => 'string', 'group' => 'general', 'label' => 'Company Name'],
            ['key' => 'expiry_email_days_before', 'value' => '3', 'type' => 'integer', 'group' => 'notifications', 'label' => 'Days Before Expiry Email'],
            ['key' => 'expiry_email_on_expiry', 'value' => '1', 'type' => 'boolean', 'group' => 'notifications', 'label' => 'Send On Expiry Date'],
            ['key' => 'expiry_email_days_after', 'value' => '1', 'type' => 'integer', 'group' => 'notifications', 'label' => 'Days After Expiry Email'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        $this->command->info('System settings seeded.');
    }
}
