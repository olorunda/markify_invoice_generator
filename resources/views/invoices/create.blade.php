@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Create New Invoice</h1>
            <p class="text-sm text-gray-500 mt-1">Fill out the details below to generate and preview a new invoice.</p>
        </div>
        <a href="{{ route('invoices.index') }}" class="inline-flex items-center text-sm font-semibold text-gray-600 hover:text-green-700 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Invoice History
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-xl border border-gray-200 shadow-xs">
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
                <p class="font-bold mb-1">Please correct the following errors:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('invoices.store') }}" method="POST" x-data="{ items: [{ description: 'Software development ({{ date('M', strtotime('last month')) }}\'{{ date('y', strtotime('last month')) }})', quantity: 1, unit_price: 2000.00 }] }">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Invoice Number</label>
                    <input type="text" name="invoice_number" class="w-full border border-gray-300 p-2.5 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 font-mono" value="{{ old('invoice_number', $nextInvoiceNumber) }}" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Invoice Date</label>
                    <input type="date" name="date" class="w-full border border-gray-300 p-2.5 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500" value="{{ old('date', date('Y-m-d')) }}" required>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Bill To (Client Info)</label>
                    <textarea name="bill_to" rows="4" class="w-full border border-gray-300 p-2.5 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="Client Name&#10;Address&#10;Details..." required>{{ old('bill_to', "Markify AB\nHornsgatan 89\n117 26 Stockholm, Sweden\nVAT number: SE556759600101") }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Business Info (Your Info)</label>
                    <textarea name="business_info" rows="4" class="w-full border border-gray-300 p-2.5 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="Your Name&#10;Address&#10;Details...">{{ old('business_info', "Olorunda Taiwo Olaoluwa\n23 Gbadegesin CLS Olokonla Vill. Abijon, Lagos, Nigeria, 101233\n2347036725298\nolorundaoaloluwa@gmail.com") }}</textarea>
                </div>
            </div>

            <div class="mb-6">
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-base font-bold text-gray-800">Invoice Items</label>
                    <button type="button" @click="items.push({ description: '', quantity: 1, unit_price: 0 })" class="inline-flex items-center px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-md transition">
                        + Add Item
                    </button>
                </div>
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <table class="w-full border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 text-xs uppercase font-semibold">
                                <th class="p-2.5 text-left border-b border-gray-200">Description</th>
                                <th class="p-2.5 text-center w-24 border-b border-gray-200">Qty</th>
                                <th class="p-2.5 text-right w-36 border-b border-gray-200">Unit Price ($)</th>
                                <th class="p-2.5 w-12 border-b border-gray-200 text-center"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <template x-for="(item, index) in items" :key="index">
                                <tr>
                                    <td class="p-2">
                                        <input type="text" :name="'items[' + index + '][description]'" x-model="item.description" class="w-full p-2 border border-gray-200 rounded text-sm focus:ring-1 focus:ring-green-500" placeholder="Description..." required>
                                    </td>
                                    <td class="p-2">
                                        <input type="number" step="0.01" :name="'items[' + index + '][quantity]'" x-model="item.quantity" class="w-full p-2 border border-gray-200 rounded text-sm text-center focus:ring-1 focus:ring-green-500" required>
                                    </td>
                                    <td class="p-2">
                                        <input type="number" step="0.01" :name="'items[' + index + '][unit_price]'" x-model="item.unit_price" class="w-full p-2 border border-gray-200 rounded text-sm text-right focus:ring-1 focus:ring-green-500" required>
                                    </td>
                                    <td class="p-2 text-center">
                                        <button type="button" @click="if (items.length > 1) items.splice(index, 1)" class="text-gray-400 hover:text-red-500 font-bold text-base transition p-1" title="Remove Item">×</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Notes / Payment Details</label>
                <textarea name="notes" rows="4" class="w-full border border-gray-300 p-2.5 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 font-mono text-xs" placeholder="Bank details, comments, etc.">{{ old('notes', "Payment details: SWIFT transfer\nAccount Number:  0746713111\nBank name: Guaranty Trust Bank Plc\nSWIFT Code: GTBIGB2L") }}</textarea>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-100">
                <a href="{{ route('invoices.index') }}" class="px-4 py-2.5 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-lg font-semibold text-sm shadow-sm transition">
                    Generate Invoice Preview
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

