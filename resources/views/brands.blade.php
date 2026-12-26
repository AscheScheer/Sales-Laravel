<x-layout title="Brands">
    <x-heading title="Brands" description="Manage brands and review their all-time sales.">
        <a class="btn primary" href="{{ route('brands.create') }}"><i data-lucide="plus"></i>Add brand</a>
    </x-heading>
    <section class="panel">
        <div class="scroll">
            <table>
                <thead><tr><th>Brand</th><th>Sales</th><th>Units sold</th><th>Revenue</th><th>Actions</th></tr></thead>
                <tbody>
                @forelse($brands as $brand)
                    <tr>
                        <td><a href="{{ route('sales.index',['brand'=>$brand]) }}"><x-brand :brand="$brand" /></a></td>
                        <td>{{ number_format($brand->sales_count) }}</td>
                        <td>{{ number_format($brand->sales_sum_quantity ?? 0) }}</td>
                        <td><strong>${{ number_format(($brand->sales_sum_total_cents ?? 0)/100,2) }}</strong></td>
                        <td><x-controls :model="$brand" resource="brands" :label="$brand->name" /></td>
                    </tr>
                @empty
                    <tr><td class="empty" colspan="5">Add a brand to start recording sales.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :items="$brands" />
    </section>
</x-layout>
