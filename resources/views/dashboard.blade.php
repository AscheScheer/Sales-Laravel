<x-layout title="Dashboard">
    <x-heading title="Sales overview" description="Track your sales and brand performance.">
        <form action="{{ route('dashboard') }}" class="date-picker">
            <i data-lucide="calendar-days"></i>
            <select name="days" aria-label="Dashboard period" onchange="this.form.submit()">
                @foreach([7,30,90] as $option)
                    <option value="{{ $option }}" @selected($days===$option)>Last {{ $option }} days</option>
                @endforeach
            </select>
        </form>
        <x-add-sale />
    </x-heading>
    <section class="metrics">
        @foreach([
            'revenue'=>['Total revenue','wallet','#345eff'],
            'sales'=>['Total sales','shopping-bag','#8253ea'],
            'units'=>['Units sold','package','#0aa997'],
            'average'=>['Avg. sale value','receipt-text','#ed8427']
        ] as $key=>[$label,$icon,$color])
            @php
                $change=$prior[$key] ? round(100*($totals[$key]-$prior[$key])/$prior[$key],1) : null;
                $points=$currentSeries->pluck($key);
                $height=max(1,$points->max()-$points->min());
                $min=$points->min();
                $line=$points->map(fn($point,$index) => round(104*$index/($points->count()-1),1).','.round(32-28*($point-$min)/$height,1))->join(' ');
            @endphp
            <article class="panel metric" style="--accent: {{ $color }}">
                <div class="metric-label"><span class="badge"><i data-lucide="{{ $icon }}"></i></span>{{ $label }}</div>
                <div class="value">{{ in_array($key,['revenue','average']) ? '$'.number_format($totals[$key]/100,2) : number_format($totals[$key]) }}</div>
                <div class="trend">
                    <span class="change {{ $change<0 ? 'negative' : '' }}" title="Compared with the previous {{ $days }} days">
                        @if($change!==null)
                            <i data-lucide="{{ $change<0?'trending-down':'trending-up' }}"></i>{{ abs($change) }}%
                        @else
                            No prior sales
                        @endif
                    </span>
                    <svg class="spark" viewBox="0 0 104 40" aria-hidden="true">
                        <defs><linearGradient id="{{ $key }}" x2="0" y2="1"><stop stop-color="{{ $color }}" stop-opacity=".23"/><stop offset="1" stop-color="{{ $color }}" stop-opacity="0"/></linearGradient></defs>
                        <polygon points="0,40 {{ $line }} 104,40" fill="url(#{{ $key }})"/>
                        <polyline points="{{ $line }}" fill="none" stroke="{{ $color }}" stroke-width="2" stroke-linejoin="round"/>
                    </svg>
                </div>
            </article>
        @endforeach
    </section>
    <div class="reports">
        <section class="panel padded revenue">
            <div class="panel-title">
                <h2>Revenue trend</h2>
                <a class="icon-button" title="Generate custom graph" aria-label="Generate custom graph" href="{{ route('graphs',['from'=>today()->subDays($days-1)->toDateString()]) }}"><i data-lucide="arrow-up-right"></i></a>
            </div>
            <div class="legend"><span>Last {{ $days }} days</span><span>Previous {{ $days }} days</span></div>
            <div class="plot"><canvas data-chart="{{ json_encode($chart) }}" role="img" aria-label="Daily revenue comparison"></canvas></div>
        </section>
        <section class="panel padded leaders">
            <div class="panel-title"><h2>Top brands</h2><a class="link" href="{{ route('brands.index') }}">View all <i data-lucide="arrow-right"></i></a></div>
            <div class="ranking">
                @forelse($topBrands as $row)
                    <a class="rank" href="{{ route('sales.index',['brand'=>$row->brand]) }}">
                        <x-brand :brand="$row->brand" />
                        <strong>${{ number_format($row->revenue/100,2) }}</strong>
                        <span class="track"><span style="background:{{ $row->brand->color }};width:{{ 100*$row->revenue/$topBrands->first()->revenue }}%"></span></span>
                    </a>
                @empty
                    <p>No sales in this period.</p>
                @endforelse
            </div>
        </section>
    </div>
    <section class="panel">
        <div class="panel-title padded"><h2>Recent sales</h2><a class="link" href="{{ route('sales.index') }}">View all sales <i data-lucide="arrow-right"></i></a></div>
        <x-sales-table :sales="$sales" recent />
    </section>
</x-layout>
