<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = ['invoice_number', 'date', 'bill_to', 'business_info', 'notes', 'extra_fields'];

    protected $casts = [
        'date' => 'date',
        'extra_fields' => 'array',
    ];

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
