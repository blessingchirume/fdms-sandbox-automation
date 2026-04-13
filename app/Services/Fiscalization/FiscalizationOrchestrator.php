<?php

namespace App\Services\Fiscalization;

use App\Models\Client;
use App\Models\CreditNote;
use App\Models\DebitNote;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Services\Pdf\PdfService;
use App\Services\Zimra\FiscalPayloadBuilder;
use App\Services\Zimra\ZimraHttpClient;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FiscalizationOrchestrator
{
    public function __construct(
        private readonly ZimraHttpClient $http,
        private readonly FiscalPayloadBuilder $builder,
        private readonly PdfService $pdf,
    ) {}

    public function runDemoFiscalBatch(): array
    {
        $summary = [
            'invoices' => [],
            'credit_notes' => [],
            'debit_notes' => [],
            'pdfs' => [],
        ];

        $today = Carbon::today();

        // Idempotency: cleanup existing demo data for today
        DB::connection('tenant')->transaction(function () use ($today) {
            $existing = Invoice::whereDate('created_at', $today)
                ->where('status', 'demo')
                ->get();
            foreach ($existing as $inv) {
                // Delete notes first
                CreditNote::where('invoice_id', $inv->id)->delete();
                DebitNote::where('invoice_id', $inv->id)->delete();
                // Delete items then invoice
                InvoiceItem::where('invoice_id', $inv->id)->delete();
                $inv->delete();
            }
        });

        // Step 1: Upsert demo client
        $client = $this->upsertDemoClient();

        // Step 2: Create invoices and items
        [$usdInvoice, $zwgInvoice] = DB::connection('tenant')->transaction(function () use ($client) {
            $usd = $this->createInvoiceWithItems($client, 'USD', 1);
            $zwg = $this->createInvoiceWithItems($client, 'ZWG', (float) env('EXCHANGE_RATE', 31));
            return [$usd, $zwg];
        });

        // Step 3: Fiscalize both invoices
        foreach ([$usdInvoice, $zwgInvoice] as $invoice) {
            // Ensure invoice total is non-negative
            if ((float) $invoice->total_amount < 0) {
                $invoice->total_amount = abs((float) $invoice->total_amount);
                $invoice->save();
            }
            $payload = $this->builder->buildInvoicePayload($invoice);
            $resp = $this->http->submitInvoice($payload);
            sleep(2);
            $receiptId = Arr::get($resp, 'body.data.receiptID') ?? Arr::get($resp, 'body.receiptID');
            $invoice->fiscalization_reference = $receiptId;
            $invoice->fiscalization_response = json_encode($resp['body'] ?? []);
            $invoice->fiscalized_at = now();
            $invoice->save();

            $summary['invoices'][] = [
                'invoice_number' => $invoice->invoice_number,
                'currency' => $invoice->currency,
                'receipt_id' => $receiptId,
                'status' => $resp['ok'],
            ];

            // Step 5 (for invoices): Generate PDF immediately
            $file = $this->pdf->generateInvoice($invoice);
            $summary['pdfs'][] = $file;
        }

        // Step 4: Create and fiscalize notes for each invoice (6 per currency)
        foreach ([$usdInvoice, $zwgInvoice] as $invoice) {
            $notes = $this->createAndFiscalizeNotesForInvoice($invoice);
            foreach ($notes['credit'] as $cn) {
                $summary['credit_notes'][] = [
                    'invoice_number' => $cn->invoice->invoice_number,
                    'currency' => $cn->invoice->currency,
                    'tax_percent' => $cn->tax_percent,
                    'receipt_id' => $cn->fiscal_reference,
                ];
                $summary['pdfs'][] = $this->pdf->generateCreditNote($cn);
            }
            foreach ($notes['debit'] as $dn) {
                $summary['debit_notes'][] = [
                    'invoice_number' => $dn->invoice->invoice_number,
                    'currency' => $dn->invoice->currency,
                    'tax_percent' => $dn->tax_percent,
                    'receipt_id' => $dn->fiscal_reference,
                ];
                $summary['pdfs'][] = $this->pdf->generateDebitNote($dn);
            }
        }

        return $summary;
    }

    private function upsertDemoClient(): Client
    {
        $attrs = [
            'buyer_tin' => '2002356410',
            'vat_number' => '',
        ];
        $data = [
            'name' => 'Indigonvision Trading Pvt Ltd',
            'email' => 'billing@indigonvision.example',
            'phone' => '+263-777-000000',
            'address' => '1 Fiscal Way, Harare',
            'buyer_register_name' => 'Indigonvision Trading Pvt Ltd',
            'buyer_trade_name' => 'Indigonvision',
            'buyer_address' => '1 Fiscal Way',
            'province' => 'Harare',
            'city' => 'Harare',
            'street' => 'Fiscal Way',
            'house_no' => '1',
            'district' => 'CBD',
            'buyer_tin' => '000123456',
            'vat_number' => '',
            'phone_no' => '+263777000000',
        ];
        return tap(Client::firstOrNew($attrs), function ($c) use ($data) {
            $c->fill($data);
            $c->save();
        });
    }

    private function createInvoiceWithItems(Client $client, string $currency, float $multiplier): Invoice
    {
        $items = [
//            ['desc' => 'Gas', 'amount' => 2397.60, 'tax' => null],
//            ['desc' => 'Econet Airtime 50', 'amount' => 50, 'tax' => 15.5],
//            ['desc' => 'NetOne Airtime', 'amount' => 30, 'tax' => 15.5],
            ['desc' => 'Ginger Spice', 'amount' => 10, 'tax' => 0],
//            ['desc' => 'Econet WhatsApp Bundle', 'amount' => 5, 'tax' => 0],
//            ['desc' => 'NetOne Voice Bundle', 'amount' => 20, 'tax' => null],
        ];

        return DB::connection('tenant')->transaction(function () use ($client, $currency, $items, $multiplier) {
            $invoice = new Invoice([
                'client_id' => $client->id,
                'currency' => $currency,
                'issue_date' => now(),
                'due_date' => now()->addDays(7),
                'status' => 'demo',
                'subtotal' => 0,
                'tax_amount' => 0,
                'total_amount' => 0,
            ]);
            $invoice->save();

            $subtotal = 0.0;
            $taxTotal = 0.0;

            foreach ($items as $row) {
                $amount = round($row['amount'] * $multiplier, 2);
                $tax = $row['tax'];

                $desc = $row['desc'];
                if ($tax === null) {
                    $desc .= ' (EXEMPT)'; // marker to rebuild null taxPercent later
                }

                $item = new InvoiceItem([
                    'invoice_id' => $invoice->id,
                    'description' => $desc,
                    'quantity' => 1,
                    'unit_price' => $amount,
                    'tax_rate' => $tax === null ? 0 : $tax, // store 0 to keep math safe
                ]);
                $item->save();

                // compute as per rules
                $subtotal += $amount;
                $taxTotal += ($tax === 15.5) ? round($amount * 0.155, 2) : 0.0;
            }

            $invoice->subtotal = round($subtotal, 2);
            $invoice->tax_amount = round($taxTotal, 2);
            $invoice->total_amount = round($invoice->subtotal + $invoice->tax_amount, 2);
            $invoice->save();

            return $invoice->fresh(['items', 'client']);
        });
    }

    private function createAndFiscalizeNotesForInvoice(Invoice $invoice): array
    {
        $itemsByTax = [
            '15_5' => null,
            '0' => null,
            'EXEMPT' => null,
        ];

        foreach ($invoice->items as $it) {
            $label = $this->taxLabelForItem($it);
            if ($itemsByTax[$label] === null) {
                $itemsByTax[$label] = $it;
            }
        }

        $createdCredit = [];
        $createdDebit = [];

        foreach ($itemsByTax as $label => $item) {
            if (!$item) continue;
            sleep(2);
            // Credit Note
            $credit = new CreditNote([
                'invoice_id' => $invoice->id,
                'invoice_item_id' => $item->id,
                'amount' => $item->unit_price,
                'tax_percent' => $this->taxPercentForItem($item),
                'receipt_notes' => 'Credit adjustment for item ' . $item->description,
                'original_receipt_id' => (string) $invoice->fiscalization_reference,
            ]);
            $credit->save();
            $this->fiscalizeNote('CreditNote', $invoice, $item, $credit);
            $createdCredit[] = $credit->fresh('invoice');
            sleep(2);
            // Debit Note
            $debit = new DebitNote([
                'invoice_id' => $invoice->id,
                'invoice_item_id' => $item->id,
                'amount' => $item->unit_price,
                'tax_percent' => $this->taxPercentForItem($item),
                'receipt_notes' => 'Debit adjustment for item ' . $item->description,
                'original_receipt_id' => (string) $invoice->fiscalization_reference,
            ]);
            $debit->save();
            $this->fiscalizeNote('DebitNote', $invoice, $item, $debit);
            $createdDebit[] = $debit->fresh('invoice');
        }

        return [
            'credit' => $createdCredit,
            'debit' => $createdDebit,
        ];
    }

    private function fiscalizeNote(string $type, Invoice $invoice, InvoiceItem $item, CreditNote|DebitNote $note): void
    {
        // Enforce amount rules
        $label = $this->taxLabelForItem($item);
        $sumBracket = 0.0;
        foreach ($invoice->items as $it) {
            if ($this->taxLabelForItem($it) === $label) {
                $sumBracket += (float) $it->unit_price;
            }
        }
        $noteAmount = max(0.0, (float) $note->amount);
        if ($type === 'CreditNote') {
            // Credit amount must be less than sum of amounts in same tax bracket
            $maxAllowed = max(0.0, round($sumBracket - 0.01, 2));
            $noteAmount = min($noteAmount, $maxAllowed);
        }

        $payload = app(FiscalPayloadBuilder::class)
            ->buildNotePayload($type, $invoice, $item, (string) $note->receipt_notes, $noteAmount);
        if ($type === 'CreditNote') {
            $resp = $this->http->submitCreditNote($payload);
        } else {
            $resp = $this->http->submitDebitNote($payload);
        }
        $receiptId = Arr::get($resp, 'body.data.receiptID') ?? Arr::get($resp, 'body.receiptID');
        $qr = Arr::get($resp, 'body.qrData');

        $note->fiscal_reference = $receiptId;
        $note->fiscal_response = json_encode($resp['body'] ?? []);
        $note->fiscalized_at = now();
        if ($qr) $note->qr_url = $qr;
        $note->save();
    }

    private function taxLabelForItem(InvoiceItem $item): string
    {
        $desc = (string) $item->description;
        if (stripos($desc, '(EXEMPT)') !== false) return 'EXEMPT';
        if ((float) $item->tax_rate === 15.5) return '15_5';
        return '0';
    }

    private function taxPercentForItem(InvoiceItem $item): ?float
    {
        return stripos((string)$item->description, '(EXEMPT)') !== false ? null : (float)$item->tax_rate;
    }
}
