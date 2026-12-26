<x-layout title="Graph generator">
    <x-heading title="Graph generator" description="Chart sales by brand, metric, and date range." />
    <div class="graph-grid">
        <form class="panel padded stack" action="{{ route('graphs') }}">
            <h2>Graph settings</h2>
            <label>Brand
                <select name="brand">
                    <option value="">All brands</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" @selected(old('brand',$input['brand'])==$brand->id)>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>Metric
                <select name="metric">
                    @foreach($metrics as $value=>$label)
                        <option value="{{ $value }}" @selected(old('metric',$input['metric'])===$value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <div class="pair">
                @foreach(['from'=>'From','to'=>'To'] as $field=>$label)
                    <label>{{ $label }}<input type="date" required name="{{ $field }}" value="{{ old($field,$input[$field]) }}" min="1900-01-01" max="{{ today()->toDateString() }}"></label>
                @endforeach
            </div>
            <div class="pair">
                <label>Group by
                    <select name="interval">
                        @foreach(['day','week','month'] as $interval)
                            <option value="{{ $interval }}" @selected(old('interval',$input['interval'])===$interval)>{{ ucfirst($interval) }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Graph type
                    <select name="type">
                        <option value="line">Line</option>
                        <option value="bar" @selected(old('type',$input['type'])==='bar')>Bar</option>
                    </select>
                </label>
            </div>
            <button class="btn primary"><i data-lucide="chart-no-axes-combined"></i>Generate graph</button>
            <a class="link center" href="{{ route('graphs') }}">Reset filters</a>
        </form>
        <section class="panel padded graph-output">
            <div class="panel-title">
                <h2 id="graph-title">{{ $chart['name'] }} · {{ $brands->find($input['brand'])?->name ?? 'All brands' }}</h2>
                <button class="btn" id="download"><i data-lucide="download"></i>Download PNG</button>
            </div>
            <p id="period">{{ $input['from'] }} – {{ $input['to'] }} · By {{ $input['interval'] }}</p>
            <h1 id="graph-total">{{ $chart['money'] ? '$'.number_format($total/100,2) : number_format($total) }}</h1>
            @if(!$total)<p>No sales in this range.</p>@endif
            <div class="plot"><canvas data-chart="{{ json_encode($chart) }}" role="img" aria-label="{{ $chart['name'] }} by {{ $input['interval'] }}"></canvas></div>
        </section>
    </div>
</x-layout>
