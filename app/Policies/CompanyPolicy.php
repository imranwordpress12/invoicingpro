<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\SuperAdmin;

class CompanyPolicy
{
    public function viewAny(SuperAdmin $user): bool
    {
        return true;
    }

    public function view(SuperAdmin $user, Company $company): bool
    {
        return true;
    }

    public function create(SuperAdmin $user): bool
    {
        return true;
    }

    public function update(SuperAdmin $user, Company $company): bool
    {
        return true;
    }

    public function delete(SuperAdmin $user, Company $company): bool
    {
        return true;
    }
}
