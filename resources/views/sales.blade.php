<x-layout title="Sales">
    <x-heading title="Sales" description="Search and manage your sales records.">
        <x-add-sale />
    </x-heading>
    <section class="panel">
        <form class="filters" action="{{ route('sales.index') }}">
            <div class="input-icon"><i data-lucide="search"></i><input aria-label="Search products" type="search" name="search" placeholder="Search products" value="{{ request('search') }}" maxlength="100"></div>
            <select name="brand" aria-label="Filter by brand">
                <option value="">All brands</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" @selected(request('brand')==$brand->id)>{{ $brand->name }}</option>
                @endforeach
            </select>
            <button class="btn"><i data-lucide="list-filter"></i>Filter</button>
            @if(request()->filled('brand') || request()->filled('search'))<a class="link" href="{{ route('sales.index') }}">Reset</a>@endif
        </form>
        <x-sales-table :sales="$sales" />
        <x-pagination :items="$sales" />
    </section>
</x-layout>
