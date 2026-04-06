<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Invoice</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-6">Create New Invoice</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('invoices.store') }}" method="POST" x-data="{ items: [{ description: 'Software development ({{ date('M', strtotime('last month')) }}\'{{ date('y', strtotime('last month')) }})', quantity: 1, unit_price: 2000.00 }] }">
            @csrf

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-bold mb-2">Invoice Number</label>
                    <input type="text" name="invoice_number" class="w-full border p-2 rounded" value="{{ old('invoice_number', $nextInvoiceNumber) }}" required>
                </div>
                <div>
                    <label class="block text-sm font-bold mb-2">Date</label>
                    <input type="date" name="date" class="w-full border p-2 rounded" value="{{ old('date', date('Y-m-d')) }}" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Bill To (Client Info)</label>
                <textarea name="bill_to" rows="4" class="w-full border p-2 rounded" placeholder="Client Name&#10;Address&#10;Details..." required>{{ old('bill_to', "Markify AB\nHornsgatan 89\n117 26 Stockholm, Sweden\nVAT number: SE556759600101") }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Business Info (Your Info)</label>
                <textarea name="business_info" rows="4" class="w-full border p-2 rounded" placeholder="Your Name&#10;Address&#10;Details...">{{ old('business_info', "Olorunda Taiwo Olaoluwa\n23 Gbadegesin CLS Olokonla Vill. Abijon, Lagos, Nigeria, 101233\n2347036725298\nolorundaoaloluwa@gmail.com") }}</textarea>
            </div>

            <div class="mb-6">
                <label class="block text-xl font-bold mb-2">Items</label>
                <table class="w-full border-collapse border">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border p-2 text-left">Description</th>
                            <th class="border p-2 w-24">Qty</th>
                            <th class="border p-2 w-32">Unit Price</th>
                            <th class="border p-2 w-16"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, index) in items" :key="index">
                            <tr>
                                <td class="border p-2">
                                    <input type="text" :name="'items[' + index + '][description]'" x-model="item.description" class="w-full p-1 border rounded" required>
                                </td>
                                <td class="border p-2">
                                    <input type="number" step="0.01" :name="'items[' + index + '][quantity]'" x-model="item.quantity" class="w-full p-1 border rounded" required>
                                </td>
                                <td class="border p-2">
                                    <input type="number" step="0.01" :name="'items[' + index + '][unit_price]'" x-model="item.unit_price" class="w-full p-1 border rounded" required>
                                </td>
                                <td class="border p-2 text-center">
                                    <button type="button" @click="items.splice(index, 1)" class="text-red-500 font-bold">X</button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
                <button type="button" @click="items.push({ description: '', quantity: 1, unit_price: 0 })" class="mt-2 bg-blue-500 text-white px-4 py-2 rounded">+ Add Item</button>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Notes / Payment Details</label>
                <textarea name="notes" rows="4" class="w-full border p-2 rounded" placeholder="Bank details, comments, etc.">{{ old('notes', "Payment details: SWIFT transfer\nAccount Number:  0746713111\nBank name: Guaranty Trust Bank Plc\nSWIFT Code: GTBIGB2L") }}</textarea>
            </div>

            <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded font-bold text-lg">Generate Invoice</button>
        </form>
    </div>
</body>
</html>
