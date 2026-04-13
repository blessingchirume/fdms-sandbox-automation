<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $connection = 'tenant';

    protected $fillable = [
        'invoice_number',
        'client_id',
        'currency',
        'issue_date',
        'due_date',
        'status',
        'subtotal',
        'tax_amount',
        'total_amount',
        'fiscalization_reference',
        'fiscalization_response',
        'fiscalized_at',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'fiscalized_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($invoice) {
            $prefix = 'INV-' . date('Y') . '-';
            $lastInvoice = static::where('invoice_number', 'like', $prefix . '%')
                ->orderBy('invoice_number', 'desc')
                ->first();

            $lastNumber = $lastInvoice
                ? (int) str_replace($prefix, '', $lastInvoice->invoice_number)
                : 0;

            $invoice->invoice_number = $prefix . str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
        });
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    // notes() relation intentionally removed to avoid referencing non-existent Note model

    public function creditNotes()
    {
        return $this->hasMany(CreditNote::class, 'invoice_id');
    }

    public function debitNotes()
    {
        return $this->hasMany(DebitNote::class);

    }

    public function taxInfo()
    {
        return $this->belongsTo(TaxInfo::class, 'fiscalization_reference', 'receiptid');
    }
}
