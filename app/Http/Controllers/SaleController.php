<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaleRequest;
use App\Models\Brand;
use App\Models\Sale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'brand' => ['nullable', 'integer', 'exists:brands,id'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $sales = Sale::with('brand')
            ->when($filters['brand'] ?? null, fn ($query, $brand) => $query->where('brand_id', $brand))
            ->when(filled($filters['search'] ?? null), fn ($query) => $query->where('product', 'like', '%'.$filters['search'].'%'))
            ->latest('sold_on')->latest('id')->paginate(12)->withQueryString();

        return view('sales', ['sales' => $sales, 'brands' => Brand::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return $this->edit(new Sale);
    }

    public function edit(Sale $sale): View
    {
        return view('sale-form', ['sale' => $sale, 'brands' => Brand::orderBy('name')->get()]);
    }

    public function store(SaleRequest $request): RedirectResponse
    {
        Sale::create($request->saleData());

        return to_route('sales.index')->with('status', 'Sale added.');
    }

    public function update(SaleRequest $request, Sale $sale): RedirectResponse
    {
        $sale->update($request->saleData());

        return to_route('sales.index')->with('status', 'Sale updated.');
    }

    public function destroy(Sale $sale): RedirectResponse
    {
        $sale->delete();

        return to_route('sales.index')->with('status', 'Sale deleted.');
    }
}
