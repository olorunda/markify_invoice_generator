@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Page Header & Metrics Summary -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Invoice History</h1>
            <p class="text-sm text-gray-500 mt-1">View, search, and manage all previously generated invoices.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('reports.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-xs text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition">
                <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                View Cumulative Report
            </a>
            <a href="{{ route('invoices.create') }}" 
               class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Create New Invoice
            </a>
        </div>
    </div>

    <!-- Quick Stats Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Invoices Generated</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ number_format($totalInvoicesCount) }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Cumulative Revenue</p>
                <p class="text-2xl font-extrabold text-green-700 mt-1">${{ number_format($totalRevenue, 2) }}</p>
            </div>
            <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Average Invoice Value</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">
                    ${{ $totalInvoicesCount > 0 ? number_format($totalRevenue / $totalInvoicesCount, 2) : '0.00' }}
                </p>
            </div>
            <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center text-purple-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-xs">
        <form method="GET" action="{{ route('invoices.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
            <!-- Keyword Search -->
            <div class="md:col-span-2">
                <label for="search" class="block text-xs font-semibold text-gray-600 mb-1">Search Invoices</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" 
                           id="search"
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Search by invoice number or client name..." 
                           class="block w-full pl-9 pr-3 py-2 border border-gray-300 rounded-lg text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                </div>
            </div>

            <!-- Date Range From -->
            <div>
                <label for="from_date" class="block text-xs font-semibold text-gray-600 mb-1">From Date</label>
                <input type="date" 
                       id="from_date"
                       name="from_date" 
                       value="{{ request('from_date') }}" 
                       class="block w-full px-3 py-2 border border-gray-300 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
            </div>

            <!-- Date Range To & Action Buttons -->
            <div class="flex items-center space-x-2">
                <div class="flex-1">
                    <label for="to_date" class="block text-xs font-semibold text-gray-600 mb-1">To Date</label>
                    <input type="date" 
                           id="to_date"
                           name="to_date" 
                           value="{{ request('to_date') }}" 
                           class="block w-full px-3 py-2 border border-gray-300 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                </div>
                <div class="pt-5 flex space-x-1">
                    <button type="submit" 
                            class="px-3.5 py-2 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition shadow-xs" 
                            title="Filter">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'from_date', 'to_date']))
                        <a href="{{ route('invoices.index') }}" 
                           class="px-3 py-2 bg-gray-100 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-200 transition" 
                           title="Reset Filters">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Invoices Table -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-xs overflow-hidden">
        @if($invoices->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 text-left font-semibold">Invoice #</th>
                            <th scope="col" class="px-6 py-3.5 text-left font-semibold">Date</th>
                            <th scope="col" class="px-6 py-3.5 text-left font-semibold">Client / Bill To</th>
                            <th scope="col" class="px-6 py-3.5 text-center font-semibold">Items</th>
                            <th scope="col" class="px-6 py-3.5 text-right font-semibold">Total Amount</th>
                            <th scope="col" class="px-6 py-3.5 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($invoices as $invoice)
                            <tr class="hover:bg-gray-50/80 transition group">
                                <!-- Invoice Number -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-2">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-gray-100 text-gray-800 font-mono">
                                            #{{ $invoice->invoice_number }}
                                        </span>
                                    </div>
                                </td>

                                <!-- Date -->
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                    <span class="font-medium text-gray-900">{{ $invoice->date ? $invoice->date->format('M d, Y') : 'N/A' }}</span>
                                    <span class="text-xs text-gray-400 block">{{ $invoice->date ? $invoice->date->diffForHumans() : '' }}</span>
                                </td>

                                <!-- Bill To / Client -->
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-gray-900">
                                        {{ $invoice->client_name }}
                                    </div>
                                    <div class="text-xs text-gray-500 truncate max-w-xs" title="{{ $invoice->bill_to }}">
                                        {{ Str::limit(str_replace(["\r", "\n"], ' ', $invoice->bill_to), 50) }}
                                    </div>
                                </td>

                                <!-- Items Count -->
                                <td class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700">
                                        {{ $invoice->items_count }} {{ Str::plural('item', $invoice->items_count) }}
                                    </span>
                                </td>

                                <!-- Total Amount -->
                                <td class="px-6 py-4 whitespace-nowrap text-right font-bold text-base text-gray-900">
                                    ${{ number_format($invoice->total_amount, 2) }}
                                </td>

                                <!-- Action Buttons -->
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                    <div class="inline-flex items-center space-x-2">
                                        <a href="{{ route('invoices.show', $invoice) }}" 
                                           target="_blank"
                                           class="inline-flex items-center px-3 py-1.5 border border-green-600 text-xs font-semibold rounded-md text-green-700 bg-white hover:bg-green-50 transition shadow-xs"
                                           title="Preview & Print">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            View / Print
                                        </a>

                                        <form action="{{ route('invoices.destroy', $invoice) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Are you sure you want to delete invoice #{{ $invoice->invoice_number }}? This action cannot be undone.');"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="inline-flex items-center p-1.5 text-gray-400 hover:text-red-600 rounded-md hover:bg-red-50 transition" 
                                                    title="Delete Invoice">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($invoices->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $invoices->links() }}
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto text-gray-400 mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-gray-900 mb-1">No Invoices Found</h3>
                <p class="text-sm text-gray-500 max-w-sm mx-auto mb-6">
                    @if(request()->hasAny(['search', 'from_date', 'to_date']))
                        No invoices match your active filters. Try adjusting your search criteria.
                    @else
                        No invoices have been generated yet. Get started by creating your first invoice!
                    @endif
                </p>
                @if(request()->hasAny(['search', 'from_date', 'to_date']))
                    <a href="{{ route('invoices.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition">
                        Clear Filters
                    </a>
                @else
                    <a href="{{ route('invoices.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition shadow-sm">
                        Create First Invoice
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
