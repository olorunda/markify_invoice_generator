<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $lastInvoice = Invoice::latest('id')->first();
        // Check if we have a numeric invoice number we can increment, otherwise default or fallback
        $nextNr = 2000057;

        if ($lastInvoice && is_numeric($lastInvoice->invoice_number)) {
            $nextNr = $lastInvoice->invoice_number + 1;
        }

        return view('invoices.create', ['nextInvoiceNumber' => $nextNr]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_number' => 'required|unique:invoices',
            'date' => 'required|date',
            'bill_to' => 'required|string',
            'business_info' => 'nullable|string',
            'notes' => 'nullable|string',
            'items' => 'required|array',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|numeric',
            'items.*.unit_price' => 'required|numeric',
        ]);

        $invoice = Invoice::create($validated);

        foreach ($validated['items'] as $item) {
            $invoice->items()->create([
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'amount' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        return redirect()->route('invoices.show', $invoice);
    }

    public function show(Invoice $invoice)
    {
        return view('invoices.show', compact('invoice'));
    }
}
