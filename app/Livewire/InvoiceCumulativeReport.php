<?php

namespace App\Livewire;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Carbon\Carbon;
use Livewire\Component;

class InvoiceCumulativeReport extends Component
{
    public string $selectedYear = 'all';
    public array $availableYears = [];

    // Chart properties passed to Alpine
    public array $labels = [];
    public array $monthlyValues = [];
    public array $cumulativeValues = [];

    // Summary KPI metrics
    public float $totalCumulative = 0.0;
    public int $totalInvoices = 0;
    public float $avgInvoiceValue = 0.0;
    public float $highestMonthAmount = 0.0;
    public string $highestMonthLabel = 'N/A';

    // Detailed table rows
    public array $reportRows = [];

    public function mount()
    {
        $this->loadAvailableYears();
        $this->computeReportData();
    }

    public function updatedSelectedYear()
    {
        $this->computeReportData();

        // Dispatch event with new data to update Chart.js via Alpine
        $this->dispatch('chart-updated', 
            labels: $this->labels, 
            monthlyValues: $this->monthlyValues, 
            cumulativeValues: $this->cumulativeValues
        );
    }

    protected function loadAvailableYears()
    {
        $years = Invoice::whereNotNull('date')
            ->get()
            ->map(fn($inv) => $inv->date->format('Y'))
            ->unique()
            ->sortDesc()
            ->values()
            ->toArray();

        $this->availableYears = $years;
    }

    protected function computeReportData()
    {
        $query = Invoice::with('items')->orderBy('date', 'asc');

        if ($this->selectedYear !== 'all') {
            $query->whereYear('date', $this->selectedYear);
        }

        $invoices = $query->get();

        $grouped = $invoices->groupBy(function ($invoice) {
            return $invoice->date ? $invoice->date->format('Y-m') : 'Unknown';
        })->filter(fn($group, $key) => $key !== 'Unknown');

        $labels = [];
        $monthlyValues = [];
        $cumulativeValues = [];
        $reportRows = [];

        $runningCumulative = 0.0;
        $highestMonthAmount = 0.0;
        $highestMonthLabel = 'N/A';
        $totalInvoices = 0;
        $prevMonthAmount = null;

        foreach ($grouped as $monthKey => $monthInvoices) {
            $monthDate = Carbon::createFromFormat('Y-m', $monthKey);
            $monthLabel = $monthDate->format('M Y');
            $count = $monthInvoices->count();
            $monthlyTotal = (float) $monthInvoices->sum(function ($inv) {
                return $inv->items->sum('amount');
            });

            $runningCumulative += $monthlyTotal;
            $totalInvoices += $count;

            if ($monthlyTotal > $highestMonthAmount) {
                $highestMonthAmount = $monthlyTotal;
                $highestMonthLabel = $monthLabel;
            }

            // MoM percentage change
            $momChange = null;
            if ($prevMonthAmount !== null && $prevMonthAmount > 0) {
                $momChange = (($monthlyTotal - $prevMonthAmount) / $prevMonthAmount) * 100;
            }
            $prevMonthAmount = $monthlyTotal;

            $labels[] = $monthLabel;
            $monthlyValues[] = $monthlyTotal;
            $cumulativeValues[] = $runningCumulative;

            $reportRows[] = [
                'month_key' => $monthKey,
                'label' => $monthLabel,
                'count' => $count,
                'monthly_total' => $monthlyTotal,
                'cumulative_total' => $runningCumulative,
                'mom_change' => $momChange,
            ];
        }

        $this->labels = $labels;
        $this->monthlyValues = $monthlyValues;
        $this->cumulativeValues = $cumulativeValues;
        $this->reportRows = array_reverse($reportRows); // Show latest month at top of table

        $this->totalCumulative = $runningCumulative;
        $this->totalInvoices = $totalInvoices;
        $this->avgInvoiceValue = $totalInvoices > 0 ? ($runningCumulative / $totalInvoices) : 0.0;
        $this->highestMonthAmount = $highestMonthAmount;
        $this->highestMonthLabel = $highestMonthLabel;
    }

    public function render()
    {
        return view('livewire.invoice-cumulative-report');
    }
}
