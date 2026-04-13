<?php

namespace App\Services\Zimra;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;

class FiscalPayloadBuilder
{
    public function buildInvoicePayload(Invoice $invoice): array
    {
        $client = $invoice->client; /** @var Client $client */

        $list = [];
        foreach ($invoice->items as $item) {
            $list[] = $this->mapCommon($invoice, $client, $item);
        }

        // Rule: payload must be a LIST of 6 objects
        return $list;
    }

    public function buildNotePayload(string $receiptType, Invoice $invoice, InvoiceItem $item, string $reason, ?float $overrideAmount = null): array
    {
        $payload = $this->mapCommon($invoice, $invoice->client, $item);
        if ($overrideAmount !== null) {
            $payload['amount'] = (float) $overrideAmount;
        }
        // Sign rules: invoice/normal amounts >= 0; CreditNote amounts <= 0
        if ($receiptType === 'CreditNote') {
            $payload['amount'] = -abs((float) $payload['amount']);
        } else {
            $payload['amount'] = abs((float) $payload['amount']);
        }
        $payload['receiptNotes'] = $reason;
        $payload['originalReceiptID'] = (string) $invoice->fiscalization_reference;
        $payload['receiptType'] = $receiptType; // 'CreditNote' | 'DebitNote'

        // Rule: Note payload must be LIST with ONLY ONE object
        return [$payload];
    }

    private function mapCommon(Invoice $invoice, Client $client, InvoiceItem $item): array
    {
        $taxPercent = $this->resolveTaxPercentForPayload($item);
        return [
            'productType' => 'AIRTIME', // fixed as per rule
            'product' => $item->description,
            'amount' => abs((float) $item->unit_price), // base as positive; sign set by caller for notes
            'rechargeNumber' => $client->phone_no ?? $client->phone ?? null,
            'currency' => $invoice->currency,

            'buyerRegisterName' => $client->buyer_register_name,
            'buyerTradeName' => $client->buyer_trade_name,
            'buyerAddress' => $client->buyer_address ?? $client->address,
            'province' => $client->province,
            'city' => $client->city,
            'street' => $client->street,
            'houseNo' => $client->house_no,
            'district' => $client->district,
            'vatNumber' => $client->vat_number,
            'buyerTIN' => $this->formatTin($client->buyer_tin), // 10-digit, zero-padded string
            'email' => $client->email,
            'phoneNo' => $client->phone_no ?? $client->phone,
            'taxPercent' => $taxPercent,
        ];
    }

    private function resolveTaxPercentForPayload(InvoiceItem $item): mixed
    {
        // We encode exempt/null using description marker to avoid DB schema change
        $isExempt = stripos((string) $item->description, '(EXEMPT)') !== false;
        if ($isExempt) {
            return null; // explicit null required by API
        }
        // Otherwise use tax_rate (0 or >0)
        return $item->tax_rate !== null ? (float) $item->tax_rate : null;
    }

    private function formatTin($tin): string
    {
        $digits = preg_replace('/\D+/', '', (string) $tin);
        $digits = substr($digits ?? '', 0, 10);
        return str_pad($digits, 10, '0', STR_PAD_LEFT);
    }
}
