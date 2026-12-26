<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\SalesReport;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function dashboard(Request $request): View
    {
        $request->validate(['days' => ['sometimes', 'integer', 'in:7,30,90']]);
        $days = $request->integer('days', 30);
        $today = CarbonImmutable::today();
        $report = new SalesReport($today->subDays($days - 1), $today);
        $previous = new SalesReport($report->start->subDays($days), $report->start->subDay());
        $currentSeries = $report->series();
        $previousSeries = $previous->series();
        $chart = [
            'labels' => $currentSeries->map(fn (array $row) => $row['date']->format('M j')),
            'values' => $currentSeries->pluck('revenue'),
            'previous' => $previousSeries->pluck('revenue'),
            'money' => true,
            'type' => 'line',
        ];
        $topBrands = $report->sales()->with('brand')->selectRaw('brand_id, sum(total_cents) as revenue')
            ->groupBy('brand_id')->orderByDesc('revenue')->limit(5)->get();
        $sales = $report->sales()->with('brand')->latest('sold_on')->latest('id')->limit(5)->get();

        return view('dashboard', compact('days', 'currentSeries', 'topBrands', 'chart', 'sales') + [
            'totals' => SalesReport::totals($currentSeries),
            'prior' => SalesReport::totals($previousSeries),
        ]);
    }

    public function graphs(Request $request): View
    {
        $metrics = ['revenue' => 'Revenue', 'units' => 'Units sold', 'sales' => 'Total sales'];
        $today = CarbonImmutable::today();
        $request->mergeIfMissing(['from' => $today->subDays(29)->toDateString(), 'to' => $today->toDateString()]);
        $input = $request->validate([
            'brand' => ['nullable', 'integer', 'exists:brands,id'],
            'metric' => ['sometimes', 'string', Rule::in(array_keys($metrics))],
            'interval' => ['sometimes', 'string', 'in:day,week,month'],
            'type' => ['sometimes', 'string', 'in:line,bar'],
            'from' => ['required', 'date_format:Y-m-d', 'after_or_equal:1900-01-01', 'before_or_equal:today'],
            'to' => ['required', 'date_format:Y-m-d', 'after_or_equal:from', 'before_or_equal:today'],
        ]) + ['brand' => null, 'interval' => 'day', 'type' => 'line', 'metric' => 'revenue'];
        $start = CarbonImmutable::parse($input['from']);
        $end = CarbonImmutable::parse($input['to']);
        if ($start->diffInDays($end) > 365) {
            throw ValidationException::withMessages(['to' => 'Choose a range of 366 days or fewer.'])
                ->redirectTo(route('graphs'));
        }
        $report = new SalesReport($start, $end, $input['brand']);
        $series = $report->series($input['interval']);
        $brands = Brand::orderBy('name')->get();
        $metric = $input['metric'];
        $total = $series->sum($metric);
        $chart = [
            'labels' => $series->map(fn (array $row) => $row['date']->format($input['interval'] === 'month' ? 'M Y' : 'M j, Y')),
            'values' => $series->pluck($metric),
            'money' => $metric === 'revenue',
            'type' => $input['type'],
            'name' => $metrics[$metric],
        ];

        return view('graphs', compact('chart', 'metrics', 'total', 'brands', 'input'));
    }
}
