@php($title = $sale->exists ? 'Edit sale' : 'Add sale')
<x-layout :title="$title">
    <form class="panel editor stack" method="post" action="{{ $sale->exists ? route('sales.update', $sale) : route('sales.store') }}">
        @csrf
        @if($sale->exists) @method('put') @endif
        <h1>{{ $title }}</h1>
        @if($brands->isEmpty())
            <p>Create a brand before recording your first sale.</p>
            <a class="btn primary" href="{{ route('brands.create') }}">Add brand</a>
        @else
            <label>Brand
                <select required name="brand_id">
                    <option value="">Select a brand</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" @selected(old('brand_id',$sale->brand_id)==$brand->id)>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>Product<input name="product" placeholder="Enter product name" required maxlength="100" value="{{ old('product',$sale->product) }}"></label>
            <label>Sale date<input type="date" name="sold_on" required min="1900-01-01" max="{{ today()->toDateString() }}" value="{{ old('sold_on',($sale->sold_on ?? today())->toDateString()) }}"></label>
            <div class="pair">
                <label>Quantity<input type="number" name="quantity" min="1" max="100000" required value="{{ old('quantity',$sale->quantity ?? 1) }}"></label>
                <label>Unit price (USD)<input type="number" step="0.01" name="unit_price" min="0.01" max="999999.99" required placeholder="0.00" value="{{ old('unit_price',$sale->exists ? number_format($sale->unit_price_cents/100,2,'.','') : '') }}"></label>
            </div>
            <div class="subtotal">Sale total <output id="total"></output></div>
            <div class="actions">
                <a class="btn" href="{{ route('sales.index') }}">Cancel</a>
                <button class="btn primary">Save sale</button>
            </div>
        @endif
    </form>
</x-layout>
