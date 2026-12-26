<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(): View
    {
        $brands = Brand::withCount('sales')->withSum('sales', 'total_cents')->withSum('sales', 'quantity')
            ->orderByDesc('sales_sum_total_cents')->orderBy('name')->paginate(15);

        return view('brands', compact('brands'));
    }

    public function create(): View
    {
        return view('brand-form', ['brand' => new Brand]);
    }

    public function edit(Brand $brand): View
    {
        return view('brand-form', compact('brand'));
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->save($request, new Brand);
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        return $this->save($request, $brand);
    }

    private function save(Request $request, Brand $brand): RedirectResponse
    {
        $brand->fill($request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('brands')->ignore($brand)],
            'color' => ['required', 'string', 'regex:/^#[a-fA-F0-9]{6}$/'],
        ]))->save();

        return to_route('brands.index')->with('status', 'Brand saved.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        if ($brand->sales()->exists()) {
            return back()->withErrors(['brand' => 'Reassign or remove this brand’s sales before deleting it.']);
        }
        $brand->delete();

        return to_route('brands.index')->with('status', 'Brand deleted.');
    }
}
