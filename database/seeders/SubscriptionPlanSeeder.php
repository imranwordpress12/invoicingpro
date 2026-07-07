<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name'          => 'Starter',
                'slug'          => 'starter',
                'description'   => 'Perfect for small businesses getting started.',
                'monthly_price' => 19.00,
                'yearly_price'  => 190.00,
                'trial_days'    => 14,
                'storage_limit' => 1 * 1024 * 1024 * 1024, // 1 GB
                'user_limit'    => 5,
                'branch_limit'  => 1,
                'invoice_limit' => 100,
                'api_limit'     => 1000,
                'features'      => [
                    'Basic Invoice Management',
                    'Customer Management',
                    'Basic Reports',
                    'Email Support',
                ],
                'is_active'     => true,
                'is_custom'     => false,
                'sort_order'    => 1,
            ],
            [
                'name'          => 'Professional',
                'slug'          => 'professional',
                'description'   => 'For growing businesses that need more power.',
                'monthly_price' => 49.00,
                'yearly_price'  => 490.00,
                'trial_days'    => 14,
                'storage_limit' => 10 * 1024 * 1024 * 1024, // 10 GB
                'user_limit'    => 25,
                'branch_limit'  => 5,
                'invoice_limit' => 1000,
                'api_limit'     => 10000,
                'features'      => [
                    'Everything in Starter',
                    'Advanced Invoice Management',
                    'Multiple Branches',
                    'Advanced Reports & Analytics',
                    'API Access',
                    'Priority Email Support',
                ],
                'is_active'     => true,
                'is_custom'     => false,
                'sort_order'    => 2,
            ],
            [
                'name'          => 'Enterprise',
                'slug'          => 'enterprise',
                'description'   => 'For large organizations with complex needs.',
                'monthly_price' => 149.00,
                'yearly_price'  => 1490.00,
                'trial_days'    => 30,
                'storage_limit' => 100 * 1024 * 1024 * 1024, // 100 GB
                'user_limit'    => 9999,
                'branch_limit'  => 9999,
                'invoice_limit' => 9999,
                'api_limit'     => 999999,
                'features'      => [
                    'Everything in Professional',
                    'Unlimited Users & Branches',
                    'Unlimited Invoices',
                    'Custom Integrations',
                    'Dedicated Account Manager',
                    '24/7 Priority Support',
                    'SLA Guarantee',
                ],
                'is_active'     => true,
                'is_custom'     => false,
                'sort_order'    => 3,
            ],
            [
                'name'          => 'Custom',
                'slug'          => 'custom',
                'description'   => 'Tailored plan for unique business requirements.',
                'monthly_price' => 0.00,
                'yearly_price'  => 0.00,
                'trial_days'    => 14,
                'storage_limit' => 0,
                'user_limit'    => 0,
                'branch_limit'  => 0,
                'invoice_limit' => 0,
                'api_limit'     => 0,
                'features'      => [
                    'Custom pricing',
                    'Custom features',
                    'Custom limits',
                    'Dedicated support',
                ],
                'is_active'     => true,
                'is_custom'     => true,
                'sort_order'    => 4,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }

        $this->command->info('Subscription plans seeded: Starter, Professional, Enterprise, Custom');
    }
}
