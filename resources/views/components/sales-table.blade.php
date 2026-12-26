@props(['sales','recent'=>false])
<div class="scroll">
    <table>
        <thead><tr><th>Brand</th><th>Product</th><th>Sale date</th><th>Quantity</th><th>Unit price</th><th>Total</th>@unless($recent)<th>Actions</th>@endunless</tr></thead>
        <tbody>
        @forelse($sales as $sale)
            <tr>
                <td><x-brand :brand="$sale->brand" /></td>
                <td>{{ $sale->product }}</td>
                <td>{{ $sale->sold_on->format('M j, Y') }}</td>
                <td>{{ number_format($sale->quantity) }}</td>
                <td>${{ number_format($sale->unit_price_cents/100,2) }}</td>
                <td><strong>${{ number_format($sale->total_cents/100,2) }}</strong></td>
                @unless($recent)
                    <td><x-controls :model="$sale" resource="sales" :label="$sale->product.' sale'" /></td>
                @endunless
            </tr>
        @empty
            <tr><td colspan="{{ $recent?6:7 }}" class="empty">No sales found. <a href="{{ route('sales.create') }}">Add a sale</a></td></tr>
        @endforelse
        </tbody>
    </table>
</div>
