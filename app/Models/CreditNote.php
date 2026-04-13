<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreditNote extends Model
{
    protected $connection = 'tenant';

    protected $fillable = [
        'amount',
        'tax_percent',
        'receipt_notes',
        'original_receipt_id',
        'qr_url',
        'invoice_id',
        'invoice_item_id',
        'fiscal_reference',
        'fiscal_response',
        'fiscalized_at'
    ];

    protected $casts = [
        'fiscalized_at' => 'datetime',
    ];
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function item ()
    {
        return $this->belongsTo(InvoiceItem::class, 'invoice_item_id');
    }

    public function taxInfo()
    {
        return $this->belongsTo(TaxInfo::class, 'fiscal_reference', 'receiptid');
    }
}
