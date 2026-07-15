<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = auth('company')->user()->customers()
            ->when($request->search, fn ($q) => $q->where('business_name', 'like', "%{$request->search}%")
                ->orWhere('email', 'like', "%{$request->search}%")
                ->orWhere('ntn_cnic', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(15);

        $breadcrumbs = [['label' => 'Customer'], ['label' => 'Listing']];

        return view('company.customers.index', compact('customers', 'breadcrumbs'));
    }

    public function create()
    {
        $breadcrumbs = [['label' => 'Customer'], ['label' => 'Create']];
        return view('company.customers.form', ['customer' => new Customer(), 'breadcrumbs' => $breadcrumbs]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        auth('company')->user()->customers()->create($data);

        return redirect()->route('company.customers.index')->with('success', 'Customer created.');
    }

    public function edit(Customer $customer)
    {
        $this->authorizeCustomer($customer);
        $breadcrumbs = [['label' => 'Customer'], ['label' => 'Edit']];
        return view('company.customers.form', compact('customer', 'breadcrumbs'));
    }

    public function update(Request $request, Customer $customer)
    {
        $this->authorizeCustomer($customer);
        $customer->update($this->validated($request));

        return redirect()->route('company.customers.index')->with('success', 'Customer updated.');
    }

    public function destroy(Customer $customer)
    {
        $this->authorizeCustomer($customer);
        $customer->delete();

        return redirect()->route('company.customers.index')->with('success', 'Customer deleted.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'ntn_cnic' => ['nullable', 'string', 'max:255'],
            'strn' => ['nullable', 'string', 'max:255'],
            'registration_type' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }

    protected function authorizeCustomer(Customer $customer): void
    {
        if ($customer->company_id !== auth('company')->id()) {
            abort(403);
        }
    }
}
