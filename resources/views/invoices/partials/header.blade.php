<table class="w-100">
    <tr>
        <td style="width: 60%;">
            <img src="{{ public_path('images/180.jpg') }}" alt="EazzyPay Logo" class="logo"><br>
        </td>
{{--        <td style="width: 60%;">--}}
{{--            <img src="{{ public_path('images/180.jpg') }}" alt="EazzyPay Logo" class="logo"><br>--}}
{{--        </td>--}}
        <td class="text-left">
            @php($tenant = app()->bound('currentTenant') ? app('currentTenant') : null)
            @php($taxInfo = $invoice->taxInfo ?? null)
            @php($client = $invoice->client ?? null)
            @php($noteTaxInfo = isset($note) ? ($note->taxInfo ?? null) : null)
            @php($relatedInvoiceTaxInfo = isset($note) ? ($note->invoice?->taxInfo ?? null) : null)
            <strong>Date:</strong> {{ $date ?? date('Y-m-d h:m') }}<br>
            <strong>{{ $documentType }} #:</strong> {{ $invoice->invoice_number }}<br>
            <strong>Customer reference No: </strong>{{ isset($originalReceiptId) ? ($noteTaxInfo?->invoice_no ?? '') : ($taxInfo?->invoice_no ?? '') }}<br>
            <strong>Device Serial No: </strong>{{ $tenant->device_serial ?? 'N/A' }}<br>
            <strong>Device ID: </strong>{{ $tenant->device_id ?? 'N/A' }}<br>
            <strong>Fiscal day No:</strong> {{ $taxInfo?->fiscal_day_no ?? '' }}<br>
            <strong>Currency:</strong> {{ $invoice->currency }}
            @isset($originalReceiptId)
                <br><br>
                <strong>Original Receipt ID:</strong> {{ $originalReceiptId }}<br>
                <strong>{{ $documentType == 'CREDIT NOTE' ? 'Credited' : 'Debited'  }} Invoice:</strong> {{ $relatedInvoiceTaxInfo?->invoice_no ?? '' }}<br>
            @endisset
        </td>
    </tr>
</table>

<div class="header-bar"></div>

<table class="w-100 mb-10">
    <tr>
        <td class="text-left">
            <table class="w-100 mb-10">
                <tr>
                    <td style="width: 50%;" class="text-left">
{{--                        <p><strong>RECEIVED FROM</strong><br>--}}
{{--                        <div class="border-bottom"></div>--}}
{{--                        <strong>{{ auth()->user()->tenant->name }}</strong><br>--}}
{{--                        <strong>TIN:</strong>   {{ auth()->user()->tenant->zimra_tin_number }}<br>--}}
{{--                        <strong>VAT No:</strong>   {{ auth()->user()->tenant->zimra_vat_number }}<br><br>--}}
{{--                        {{ auth()->user()->tenant->zimra_registered_name }}<br>--}}
{{--                        {{ auth()->user()->tenant->zimra_registered_address }}<br>--}}
{{--                        {{ auth()->user()->tenant->email }}<br>--}}
{{--                        {{ auth()->user()->tenant->mobile ?? '' }}--}}
                        <p><strong>RECEIVED FROM</strong><br>
                        <div class="border-bottom"></div>
                        <strong>{{ $tenant->name ?? '' }}</strong><br>
                        <strong>TIN:</strong>   {{ $tenant->zimra_tin_number ?? '' }}<br>
                        <strong>VAT No:</strong>   {{ $tenant->zimra_vat_number ?? '' }}<br><br>
                        {{ $tenant->zimra_registered_name ?? '' }}<br>
                        {{ $tenant->zimra_registered_address ?? '' }}<br>
                        {{ $tenant->email ?? '' }}<br>
                        {{ $tenant->mobile ?? '' }}
                    </td>
                </tr>
            </table>
        </td>
        <td class="text-left">
            <table class="w-100 mb-10">
                <tr>
                    <td style="width: 50%;" class="text-left">
                        <p><strong>CUSTOMER DETAILS</strong><br>
                        <div class="border-bottom"></div>
                        <strong>{{ $taxInfo?->buyer_trade_name ?? $client?->buyer_trade_name ?? '' }}</strong><br>
                        <strong>TIN:</strong> {{ $client?->buyer_tin ?? '' }}<br>
                        <strong>VAT No:</strong> {{ $client?->vat_number ?? '' }}<br><br>
                        {{ $client?->buyer_register_name ?? '' }}<br>
                        {{ $client?->buyer_address ?? $client?->address ?? '' }}<br>
                        {{ $client?->email ?? '' }}<br>
                        {{ $client?->phone_no ?? $client?->phone ?? '' }}<br>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
<div class="border-bottom"></div>
