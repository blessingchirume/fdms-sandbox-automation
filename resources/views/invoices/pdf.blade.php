<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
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
<div class="fiscal-heading">FISCAL TAX INVOICE</div>
@include('invoices.partials.header', [
    'documentType' => 'INVOICE',
    'date' =>  $invoice->created_at,
    'invoice' => $invoice
])

<!-- Added Fiscal Tax Invoice heading -->


@php
    $exclusiveTotal = 0;
    $vat = 0;
    $inclusiveTotal = 0;

    foreach($invoice->items as $item) {
        $itemTotal = $item->quantity * $item->unit_price;

        if ($item->tax_rate > 0) {
            $itemExclusive = $itemTotal * 0.86580086588658;
            $itemVat = $itemTotal * 0.1341991342;
        } else {
            $itemExclusive = $itemTotal;
            $itemVat = 0;
        }

        $exclusiveTotal += $itemExclusive;
        $vat += $itemVat;
        $inclusiveTotal += $itemExclusive + $itemVat;
    }
@endphp

@include('invoices.partials.items_table', [
    'items' => $invoice->items,
    'defaultDescription' => '',
    'quantityHeader' => 'Quantity',
    'unitPriceHeader' => true,
    'inclusiveTotal' => true,
])

@include('invoices.partials.totals', [
    'exclusiveTotal' => $exclusiveTotal,
    'vat' => $vat,
    'inclusiveTotal' => $inclusiveTotal
])

@include('invoices.partials.footer', [
    'invoice' => $invoice,
    'qrData' => json_decode($invoice->fiscalization_response)->qrData ?? 'Qr data not supplied contact admin.'
])

</body>
</html>
