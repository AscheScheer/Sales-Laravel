<?php

namespace App;

use App\Models\Sale;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class SalesReport
{
    public function __construct(
        public readonly CarbonImmutable $start,
        public readonly CarbonImmutable $end,
        public readonly ?int $brandId = null,
    ) {}

    public function sales(): Builder
    {
        return Sale::whereBetween('sold_on', [$this->start->toDateString(), $this->end->toDateString()])
            ->when($this->brandId, fn (Builder $query, int $id) => $query->where('brand_id', $id));
    }

    /** @return Collection<int, array{date: CarbonImmutable, revenue:int, units:int, sales:int, average:float|int}> */
    public function series(string $interval = 'day'): Collection
    {
        $daily = $this->sales()->selectRaw('sold_on as day, sum(total_cents) as revenue, sum(quantity) as units, count(*) as sales')
            ->groupBy('sold_on')->toBase()->get()->keyBy('day');
        $buckets = [];
        for ($date = $this->start; $date <= $this->end; $date = $date->addDay()) {
            $key = match ($interval) {
                'week' => $date->format('o-W'),
                'month' => $date->format('Y-m'),
                default => $date->toDateString(),
            };
            $row = $daily->get($date->toDateString());
            $buckets[$key] ??= ['date' => $date, 'revenue' => 0, 'units' => 0, 'sales' => 0];
            $buckets[$key]['revenue'] += $row->revenue ?? 0;
            $buckets[$key]['units'] += $row->units ?? 0;
            $buckets[$key]['sales'] += $row->sales ?? 0;
        }

        return collect(array_values($buckets))->map(fn (array $row): array => $row + [
            'average' => $row['sales'] ? $row['revenue'] / $row['sales'] : 0,
        ]);
    }

    public static function totals(Collection $series): array
    {
        $sales = $series->sum('sales');
        $revenue = $series->sum('revenue');

        return [
            'revenue' => $revenue,
            'sales' => $sales,
            'units' => $series->sum('units'),
            'average' => $sales ? $revenue / $sales : 0,
        ];
    }
}
