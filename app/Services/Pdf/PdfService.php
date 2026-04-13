<?php

namespace App\Services\Pdf;

use App\Models\CreditNote;
use App\Models\DebitNote;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PdfService
{
    private function baseDir(): string
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : null;
        $tid = $tenant?->id ?? 'unknown';
        return 'fiscal-pdfs/' . $tid;
    }

    public function generateInvoice(Invoice $invoice): string
    {
        // Use invoice_number as-is to avoid double INV prefix
        $file = sprintf('%s_%s.pdf', $invoice->invoice_number, $invoice->currency);
        $this->ensureDir();
        $pdf = Pdf::loadView('invoices.pdf', ['invoice' => $invoice]);
        Storage::put($this->baseDir() . '/' . $file, $pdf->output());

        return $file;
    }

    public function generateCreditNote(CreditNote $note): string
    {
        $taxLabel = $this->taxLabel($note->tax_percent);
        $file = sprintf('CN_%s_%s_%s.pdf', $note->invoice->invoice_number, $note->invoice->currency, $taxLabel);
        $this->ensureDir();

        $pdf = Pdf::loadView('invoices.credit-note', ['invoice' => $note]);
        Storage::put($this->baseDir() . '/' . $file, $pdf->output());

        return $file;
    }

    public function generateDebitNote(DebitNote $note): string
    {
        $taxLabel = $this->taxLabel($note->tax_percent);
        $file = sprintf('DN_%s_%s_%s.pdf', $note->invoice->invoice_number, $note->invoice->currency, $taxLabel);
        $this->ensureDir();

        $pdf = Pdf::loadView('invoices.debit-note', ['invoice' => $note]);
        Storage::put($this->baseDir() . '/' . $file, $pdf->output());

        return $file;
    }

    public function listPdfs(): array
    {
        $this->ensureDir();
        return array_values(array_map(fn($p) => basename($p), Storage::files($this->baseDir())));
    }

    private function taxLabel($taxPercent): string
    {
        if ($taxPercent === null) return 'EXEMPT';
        if ((float)$taxPercent === 15.5) return '15_5';
        if ((float)$taxPercent === 0.0) return '0';
        return (string) $taxPercent;
    }

    private function ensureDir(): void
    {
        $dir = $this->baseDir();
        if (!Storage::exists($dir)) {
            Storage::makeDirectory($dir);
        }
    }
}
