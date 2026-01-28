<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $invoice->invoice->invoice_number }}</title>
    <style>
        /* Same styles as invoice.blade.php */
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000;
            margin: 20px;
        }

        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        .text-bold {
            font-weight: bold;
        }

        .border-bottom {
            border-bottom: 1px solid #000;
            margin: 10px 0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 6px;
            vertical-align: top;
        }

        .table-bordered td,
        .table-bordered th {
            border: 1px solid #000;
        }

        .logo {
            width: 200px;
            height: auto;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            margin-top: -10px;
        }

        .highlight {
            font-weight: bold;
            text-decoration: underline;
        }

        .mt-20 {
            margin-top: 20px;
        }

        .mb-10 {
            margin-bottom: 10px;
        }

        .w-100 {
            width: 100%;
        }

        .header-bar {
            background-color: #005baa;
            height: 5px;
            margin: 5px 0 15px;
        }

        /* New styles for the fiscal invoice heading */
        .fiscal-heading {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin: 15px 0;
            padding: 8px;
            background-color: #f0f0f0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
    </style>
</head>
<body>
<!-- Added Fiscal Tax Invoice heading -->
<div class="fiscal-heading">DEBIT NOTE</div>
@include('invoices.partials.header', [
    'documentType' => 'DEBIT NOTE',
    'invoice' => $invoice->invoice,
    'note' => $invoice,
    'originalReceiptId' => $invoice->invoice->fiscalization_reference
])


@php
    $exclusiveTotal = 0;
    $vat = 0;
    $inclusiveTotal = 0;

    $exclusiveTotal += floatval(number_format(($invoice->amount * ($invoice->tax_percent > 0 ? (0.8658008658 ) :  1)), 2));
    $vat += floatval(number_format(0.155 * ($invoice->amount * ($invoice->tax_percent > 0 ? 0.8658008658  :  0)), 2));
    $inclusiveTotal += floatval(number_format(0.155 * ($invoice->amount * ($invoice->tax_percent > 0 ? 0.8658008658  :  0)), 2)) + floatval(number_format(($invoice->amount * ($invoice->tax_percent > 0 ? (0.8658008658 ) :  1)), 2));
@endphp

@include('invoices.partials.items_table', [
    'items' => [$invoice],
    'defaultDescription' => 'Debit note for invoice '.$invoice->invoice->invoice_number,
    'descriptionHeader' => 'Description',
    'quantityHeader' => 'Amount',
    'reasonHeader' => true
])

@include('invoices.partials.totals', [
    'exclusiveTotal' => $exclusiveTotal,
    'vat' => $vat,
    'inclusiveTotal' => $inclusiveTotal
])

@include('invoices.partials.footer', [
    'invoice' => $invoice->invoice,
    'qrData' => $invoice->qr_url ?? 'Qr data not supplied contact admin.'
])

</body>
</html>
