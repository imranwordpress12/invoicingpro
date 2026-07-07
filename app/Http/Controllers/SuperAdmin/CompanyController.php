<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Role;
use App\Models\SubscriptionPlan;
use App\Services\BillingService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{
    public function __construct(
        protected BillingService $billingService,
        protected NotificationService $notificationService
    ) {}

    public function index(Request $request)
    {
        $companies = Company::query()
            ->when($request->search, fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%")
                    ->orWhere('business_name', 'like', "%{$request->search}%");
            }))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        $breadcrumbs = [['label' => 'Company Management']];

        return view('super-admin.companies.index', compact('companies', 'breadcrumbs'));
    }

    public function create()
    {
        $breadcrumbs = [['label' => 'Company Management'], ['label' => 'Create']];

        return view('super-admin.companies.form', ['company' => new Company(), 'breadcrumbs' => $breadcrumbs]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $plan = SubscriptionPlan::active()->orderBy('sort_order')->firstOrFail();

        $company = Company::create([
            ...$this->companyAttributes($data),
            'subscription_plan_id' => $plan->id,
            'slug' => Str::slug($data['name']) . '-' . Str::random(4),
            'status' => 'trial',
        ]);

        $this->billingService->createSubscription($company, $plan, $data['billing_cycle']);

        if ($role = Role::where('slug', 'owner')->first()) {
            $company->roles()->sync([$role->id]);
        }

        $this->notificationService->notifyWelcome($company);

        return redirect()->route('super-admin.companies.index')->with('success', 'Company created successfully.');
    }

    public function edit(Company $company)
    {
        $breadcrumbs = [['label' => 'Company Management'], ['label' => 'Edit']];

        return view('super-admin.companies.form', compact('company', 'breadcrumbs'));
    }

    public function update(Request $request, Company $company)
    {
        $data = $this->validated($request, $company);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        if (empty($data['fbr_secret_key'])) {
            unset($data['fbr_secret_key']);
        }

        $company->update($this->companyAttributes($data));

        return redirect()->route('super-admin.companies.index')->with('success', 'Company updated successfully.');
    }

    public function destroy(Company $company)
    {
        $company->delete();

        return redirect()->route('super-admin.companies.index')->with('success', 'Company deleted.');
    }

    protected function validated(Request $request, ?Company $company = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'business_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string'],
            'state' => ['nullable', 'string'],
            'country' => ['nullable', 'string'],
            'owner_name' => ['nullable', 'string'],
            'owner_email' => ['nullable', 'email'],
            'owner_phone' => ['nullable', 'string'],
            'email' => ['required', 'email', Rule::unique('companies')->ignore($company?->id)],
            'password' => [$company ? 'nullable' : 'required', 'min:8', 'confirmed'],
            'billing_cycle' => ['required', 'in:monthly,yearly'],
            'fbr_secret_key' => ['nullable', 'string'],
            'fbr_token_id' => ['nullable', 'string'],
            'fbr_ntn_number' => ['nullable', 'string'],
            'fbr_id_card' => ['nullable', 'string'],
        ]);
    }

    protected function companyAttributes(array $data): array
    {
        return [
            'name' => $data['name'],
            'business_name' => $data['business_name'] ?? $data['name'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'city' => $data['city'] ?? null,
            'state' => $data['state'] ?? null,
            'country' => $data['country'] ?? 'PK',
            'owner_name' => $data['owner_name'] ?? $data['name'],
            'owner_email' => $data['owner_email'] ?? $data['email'],
            'owner_phone' => $data['owner_phone'] ?? null,
            'email' => $data['email'],
            'password' => $data['password'] ?? null,
            'billing_cycle' => $data['billing_cycle'],
            'fbr_secret_key' => $data['fbr_secret_key'] ?? null,
            'fbr_token_id' => $data['fbr_token_id'] ?? null,
            'fbr_ntn_number' => $data['fbr_ntn_number'] ?? null,
            'fbr_id_card' => $data['fbr_id_card'] ?? null,
        ];
    }
}
