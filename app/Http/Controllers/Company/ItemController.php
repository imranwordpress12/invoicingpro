<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\SaleType;
use App\Models\HsCode;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $items = auth('company')->user()->items()
            ->when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('item_code', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(15);

        $breadcrumbs = [['label' => 'Item'], ['label' => 'Listing']];

        return view('company.items.index', compact('items', 'breadcrumbs'));
    }

    public function create()
    {
        $saleTypes = SaleType::all();
        $hsCodes = HsCode::all();
        $breadcrumbs = [['label' => 'Item'], ['label' => 'Create']];
        return view('company.items.form', ['item' => new Item(), 'breadcrumbs' => $breadcrumbs, 'saleTypes' => $saleTypes, 'hsCodes' => $hsCodes]);
    }

    public function store(Request $request)
    {
        auth('company')->user()->items()->create($this->validated($request));

        return redirect()->route('company.items.index')->with('success', 'Item created.');
    }

    public function edit(Item $item)
    {
        $this->authorizeItem($item);
        $saleTypes = SaleType::all();
        $hsCodes = HsCode::all();
        $breadcrumbs = [['label' => 'Item'], ['label' => 'Edit']];
        return view('company.items.form', compact('item', 'breadcrumbs', 'saleTypes', 'hsCodes'));
    }

    public function update(Request $request, Item $item)
    {
        $this->authorizeItem($item);
        $item->update($this->validated($request));

        return redirect()->route('company.items.index')->with('success', 'Item updated.');
    }

    public function destroy(Item $item)
    {
        $this->authorizeItem($item);
        $item->delete();

        return redirect()->route('company.items.index')->with('success', 'Item deleted.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'item_code' => ['nullable', 'string'],
            'name' => ['required', 'string'],
            'item_type' => ['required', 'string'],
            'sale_type' => ['nullable', 'string'],
            'hs_code' => ['nullable', 'string'],
            'uom' => ['nullable', 'string'],
            'rate' => ['nullable', 'numeric', 'min:0'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'reorder_level' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }

    protected function authorizeItem(Item $item): void
    {
        if ($item->company_id !== auth('company')->id()) {
            abort(403);
        }
    }
}
