<?php

namespace Tests\Feature;

use App\Models\Invoice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_create_page()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Create New Invoice');
    }

    public function test_can_create_invoice()
    {
        $response = $this->post('/invoices', [
            'invoice_number' => 'INV-001',
            'date' => '2023-01-01',
            'bill_to' => 'Test Client',
            'business_info' => 'My Business',
            'notes' => 'Test Notes',
            'items' => [
                [
                    'description' => 'Item 1',
                    'quantity' => 2,
                    'unit_price' => 100,
                ],
            ],
        ]);

        $this->assertDatabaseHas('invoices', ['invoice_number' => 'INV-001']);
        $this->assertDatabaseHas('invoice_items', ['description' => 'Item 1', 'amount' => 200]);

        $invoice = Invoice::first();
        $response->assertRedirect(route('invoices.show', $invoice));
    }

    public function test_can_view_invoice()
    {
        $invoice = Invoice::create([
            'invoice_number' => 'INV-002',
            'date' => '2023-02-01',
            'bill_to' => 'View Client',
            'business_info' => 'View Business',
            'notes' => 'View Notes',
        ]);
        
        $invoice->items()->create([
            'description' => 'View Item',
            'quantity' => 1,
            'unit_price' => 500,
            'amount' => 500
        ]);

        $response = $this->get(route('invoices.show', $invoice));
        
        $response->assertStatus(200);
        $response->assertSee('INV-002');
        $response->assertSee('View Client');
        $response->assertSee('View Item');
    }

    public function test_can_view_invoice_history_list()
    {
        $invoice = Invoice::create([
            'invoice_number' => 'INV-003',
            'date' => '2026-03-15',
            'bill_to' => "Acme Corp\n123 Street",
            'business_info' => 'My Business',
            'notes' => 'Test Notes',
        ]);

        $invoice->items()->create([
            'description' => 'Design work',
            'quantity' => 2,
            'unit_price' => 750,
            'amount' => 1500,
        ]);

        $response = $this->get(route('invoices.index'));
        $response->assertStatus(200);
        $response->assertSee('INV-003');
        $response->assertSee('Acme Corp');
        $response->assertSee('$1,500.00');
    }

    public function test_can_delete_invoice()
    {
        $invoice = Invoice::create([
            'invoice_number' => 'INV-004',
            'date' => '2026-04-01',
            'bill_to' => 'To Delete Corp',
            'business_info' => 'My Business',
            'notes' => 'None',
        ]);

        $response = $this->delete(route('invoices.destroy', $invoice));
        $response->assertRedirect(route('invoices.index'));
        $this->assertDatabaseMissing('invoices', ['id' => $invoice->id]);
    }

    public function test_can_view_cumulative_report_page()
    {
        $response = $this->get(route('reports.index'));
        $response->assertStatus(200);
        $response->assertSeeLivewire(\App\Livewire\InvoiceCumulativeReport::class);
    }
}

