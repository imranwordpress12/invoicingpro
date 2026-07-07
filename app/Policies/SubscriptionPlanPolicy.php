<?php

namespace App\Policies;

use App\Models\SubscriptionPlan;
use App\Models\SuperAdmin;

class SubscriptionPlanPolicy
{
    public function viewAny($user): bool
    {
        return true;
    }

    public function create(SuperAdmin $user): bool
    {
        return true;
    }

    public function update(SuperAdmin $user, SubscriptionPlan $plan): bool
    {
        return true;
    }

    public function delete(SuperAdmin $user, SubscriptionPlan $plan): bool
    {
        return !$plan->companies()->exists();
    }
}
