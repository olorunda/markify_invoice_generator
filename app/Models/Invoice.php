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

    public function getTotalAmountAttribute(): float
    {
        return (float) ($this->attributes['items_sum_amount'] ?? $this->items->sum('amount'));
    }

    public function getClientNameAttribute(): string
    {
        if (empty($this->bill_to)) {
            return 'N/A';
        }
        $lines = preg_split('/\r\n|\r|\n/', trim($this->bill_to));
        return $lines[0] ?? 'N/A';
    }
}

