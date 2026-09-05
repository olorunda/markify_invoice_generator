<div class="space-y-6">
    <!-- Header with Controls -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Cumulative Monthly Report</h1>
            <p class="text-sm text-gray-500 mt-1">Track monthly invoice generation and cumulative revenue progression over time.</p>
        </div>

        <!-- Year Filter Dropdown -->
        <div class="flex items-center space-x-3">
            <label for="yearFilter" class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Filter Year:</label>
            <div class="relative">
                <select id="yearFilter" 
                        wire:model.live="selectedYear"
                        class="bg-white border border-gray-300 text-gray-800 text-sm font-medium rounded-lg px-3 py-2 pr-8 shadow-xs focus:ring-2 focus:ring-green-500 focus:border-green-500 cursor-pointer">
                    <option value="all">All Time (Cumulative)</option>
                    @foreach($availableYears as $year)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endforeach
                </select>
                <div wire:loading wire:target="selectedYear" class="absolute right-9 top-2.5">
                    <svg class="animate-spin h-4 w-4 text-green-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>
            </div>

            <a href="{{ route('invoices.create') }}" 
               class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                New Invoice
            </a>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Cumulative Revenue -->
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Cumulative Revenue</p>
                <p class="text-2xl font-extrabold text-green-700 mt-1">${{ number_format($totalCumulative, 2) }}</p>
                <span class="text-xs text-gray-400 mt-0.5 block">
                    {{ $selectedYear === 'all' ? 'Across all recorded months' : "For year {$selectedYear}" }}
                </span>
            </div>
            <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Total Invoices -->
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Invoices Generated</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ number_format($totalInvoices) }}</p>
                <span class="text-xs text-gray-400 mt-0.5 block">
                    Across {{ count($reportRows) }} {{ Str::plural('month', count($reportRows)) }}
                </span>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
        </div>

        <!-- Average Invoice Value -->
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Average Invoice Value</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">${{ number_format($avgInvoiceValue, 2) }}</p>
                <span class="text-xs text-gray-400 mt-0.5 block">Per invoice average</span>
            </div>
            <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center text-purple-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
            </div>
        </div>

        <!-- Peak Month -->
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Peak Month Revenue</p>
                <p class="text-2xl font-extrabold text-amber-600 mt-1">${{ number_format($highestMonthAmount, 2) }}</p>
                <span class="text-xs text-gray-500 font-medium mt-0.5 block">Record: {{ $highestMonthLabel }}</span>
            </div>
            <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Chart.js Reactive Graph Section -->
    <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 pb-3 border-b border-gray-100 gap-2">
            <div>
                <h2 class="text-lg font-bold text-gray-900">Cumulative & Monthly Revenue Trend</h2>
                <p class="text-xs text-gray-500">Visual comparison of monthly generated invoice sums alongside running cumulative growth.</p>
            </div>
            <div class="flex items-center space-x-4 text-xs font-medium">
                <div class="flex items-center space-x-1.5">
                    <span class="w-3 h-3 rounded-xs bg-emerald-500 inline-block"></span>
                    <span class="text-gray-600">Monthly Invoices ($)</span>
                </div>
                <div class="flex items-center space-x-1.5">
                    <span class="w-3 h-3 rounded-full bg-blue-600 inline-block"></span>
                    <span class="text-gray-600">Cumulative Revenue ($)</span>
                </div>
            </div>
        </div>

        <!-- Alpine Component Bridge (Strict Livewire Chart.js Rule) -->
        <div x-data="{
            chart: null,

            init() {
                const ctx = document.getElementById('cumulativeInvoiceChart');
                if (!ctx) return;

                this.chart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: $wire.labels,
                        datasets: [
                            {
                                type: 'bar',
                                label: 'Monthly Amount ($)',
                                data: $wire.monthlyValues,
                                backgroundColor: 'rgba(34, 197, 94, 0.45)',
                                borderColor: '#16a34a',
                                borderWidth: 1.5,
                                borderRadius: 6,
                                barPercentage: 0.5,
                                yAxisID: 'yMonthly',
                                order: 2
                            },
                            {
                                type: 'line',
                                label: 'Cumulative Amount ($)',
                                data: $wire.cumulativeValues,
                                borderColor: '#2563eb',
                                backgroundColor: 'rgba(37, 99, 235, 0.08)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.35,
                                pointBackgroundColor: '#1d4ed8',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 5,
                                pointHoverRadius: 7,
                                yAxisID: 'yCumulative',
                                order: 1
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: 'rgba(17, 24, 39, 0.95)',
                                padding: 12,
                                cornerRadius: 8,
                                titleFont: { weight: 'bold', size: 13 },
                                bodyFont: { size: 12 },
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        if (label) {
                                            label += ': ';
                                        }
                                        if (context.parsed.y !== null) {
                                            label += new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(context.parsed.y);
                                        }
                                        return label;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: { size: 11, weight: '500' },
                                    color: '#6b7280'
                                }
                            },
                            yMonthly: {
                                type: 'linear',
                                display: true,
                                position: 'left',
                                title: {
                                    display: true,
                                    text: 'Monthly ($)',
                                    color: '#16a34a',
                                    font: { size: 11, weight: 'bold' }
                                },
                                ticks: {
                                    callback: function(value) {
                                        return '$' + Number(value).toLocaleString();
                                    },
                                    color: '#16a34a',
                                    font: { size: 10 }
                                },
                                grid: {
                                    color: 'rgba(229, 231, 235, 0.6)'
                                }
                            },
                            yCumulative: {
                                type: 'linear',
                                display: true,
                                position: 'right',
                                title: {
                                    display: true,
                                    text: 'Cumulative ($)',
                                    color: '#2563eb',
                                    font: { size: 11, weight: 'bold' }
                                },
                                ticks: {
                                    callback: function(value) {
                                        return '$' + Number(value).toLocaleString();
                                    },
                                    color: '#2563eb',
                                    font: { size: 10 }
                                },
                                grid: {
                                    drawOnChartArea: false
                                }
                            }
                        }
                    }
                });

                // Listen for Livewire updates and update chart with smooth animation
                $wire.on('chart-updated', ({ labels, monthlyValues, cumulativeValues }) => {
                    if (this.chart) {
                        this.chart.data.labels = labels;
                        this.chart.data.datasets[0].data = monthlyValues;
                        this.chart.data.datasets[1].data = cumulativeValues;
                        this.chart.update();
                    }
                });
            }
        }">
            <!-- STRICT CONSTRAINT: Must have wire:ignore wrapper -->
            <div wire:ignore class="h-80 w-full">
                <canvas id="cumulativeInvoiceChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Monthly Cumulative Breakdown Table -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-gray-900">Monthly Progression Breakdown</h3>
                <p class="text-xs text-gray-500 mt-0.5">Chronological summary of invoice counts, monthly totals, and cumulative balance.</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 bg-gray-100 text-gray-700 rounded-md">
                {{ count($reportRows) }} {{ Str::plural('Month', count($reportRows)) }}
            </span>
        </div>

        @if(count($reportRows) > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 text-left font-semibold">Month</th>
                            <th scope="col" class="px-6 py-3.5 text-center font-semibold">Invoices Generated</th>
                            <th scope="col" class="px-6 py-3.5 text-right font-semibold">Monthly Amount</th>
                            <th scope="col" class="px-6 py-3.5 text-right font-semibold">MoM Growth</th>
                            <th scope="col" class="px-6 py-3.5 text-right font-semibold">Cumulative Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($reportRows as $row)
                            <tr class="hover:bg-gray-50/80 transition">
                                <!-- Month -->
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-2.5 h-2.5 rounded-full bg-green-500"></div>
                                        <span>{{ $row['label'] }}</span>
                                    </div>
                                </td>

                                <!-- Invoices Generated -->
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">
                                        {{ $row['count'] }} {{ Str::plural('invoice', $row['count']) }}
                                    </span>
                                </td>

                                <!-- Monthly Total -->
                                <td class="px-6 py-4 whitespace-nowrap text-right font-semibold text-gray-900">
                                    ${{ number_format($row['monthly_total'], 2) }}
                                </td>

                                <!-- MoM Growth -->
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs font-semibold">
                                    @if($row['mom_change'] === null)
                                        <span class="text-gray-400">—</span>
                                    @elseif($row['mom_change'] > 0)
                                        <span class="text-green-600 inline-flex items-center">
                                            <svg class="w-3.5 h-3.5 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                            </svg>
                                            +{{ number_format($row['mom_change'], 1) }}%
                                        </span>
                                    @elseif($row['mom_change'] < 0)
                                        <span class="text-red-600 inline-flex items-center">
                                            <svg class="w-3.5 h-3.5 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                            </svg>
                                            {{ number_format($row['mom_change'], 1) }}%
                                        </span>
                                    @else
                                        <span class="text-gray-500">0.0%</span>
                                    @endif
                                </td>

                                <!-- Cumulative Total -->
                                <td class="px-6 py-4 whitespace-nowrap text-right font-extrabold text-base text-green-700">
                                    ${{ number_format($row['cumulative_total'], 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-gray-500">
                <p class="text-sm">No invoice records found for the selected period.</p>
            </div>
        @endif
    </div>
</div>
