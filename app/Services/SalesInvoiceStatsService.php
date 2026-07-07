<?php

namespace App\Services;

use App\Models\Company;
use App\Models\SalesInvoice;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;

class SalesInvoiceStatsService
{
    public function dashboardStats(Company $company, ?string $from = null, ?string $to = null): array
    {
        $fromDate = $from ? Carbon::parse($from)->startOfDay() : now()->subDays(6)->startOfDay();
        $toDate = $to ? Carbon::parse($to)->endOfDay() : now()->endOfDay();

        $invoices = $company->salesInvoices()
            ->whereBetween('invoice_date', [$fromDate->toDateString(), $toDate->toDateString()])
            ->get();

        $successful = $invoices->where('status', 'successful');
        $failed = $invoices->where('status', 'failed');

        return [
            'from' => $fromDate->format('Y-m-d'),
            'to' => $toDate->format('Y-m-d'),
            'total' => $this->summaryBlock($invoices),
            'successful' => $this->summaryBlock($successful),
            'failed' => $this->summaryBlock($failed),
            'daily_counts' => $this->dailyCounts($invoices, $fromDate, $toDate),
            'daily_amounts' => $this->dailyAmounts($invoices, $fromDate, $toDate),
        ];
    }

    protected function summaryBlock(Collection $invoices): array
    {
        return [
            'count' => $invoices->count(),
            'total_amount' => $invoices->sum('total_amount'),
            'total_excl_st' => $invoices->sum('total_excl_st'),
            'total_sales_tax' => $invoices->sum('total_sales_tax'),
        ];
    }

    protected function dailyCounts(Collection $invoices, Carbon $from, Carbon $to): array
    {
        $period = CarbonPeriod::create($from, $to);
        $labels = [];
        $successful = [];
        $failed = [];

        foreach ($period as $date) {
            $key = $date->format('Y-m-d');
            $labels[] = $date->format('M d');
            $day = $invoices->filter(fn ($i) => $i->invoice_date->format('Y-m-d') === $key);
            $successful[] = $day->where('status', 'successful')->count();
            $failed[] = $day->where('status', 'failed')->count();
        }

        return compact('labels', 'successful', 'failed');
    }

    protected function dailyAmounts(Collection $invoices, Carbon $from, Carbon $to): array
    {
        $period = CarbonPeriod::create($from, $to);
        $labels = [];
        $successful = [];
        $failed = [];

        foreach ($period as $date) {
            $key = $date->format('Y-m-d');
            $labels[] = $date->format('M d');
            $day = $invoices->filter(fn ($i) => $i->invoice_date->format('Y-m-d') === $key);
            $successful[] = (float) $day->where('status', 'successful')->sum('total_amount');
            $failed[] = (float) $day->where('status', 'failed')->sum('total_amount');
        }

        return compact('labels', 'successful', 'failed');
    }
}
