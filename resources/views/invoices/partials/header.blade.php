<table class="w-100">
    <tr>
        <td style="width: 60%;">
            <img src="{{ public_path('images/bridgevest_logo.jpg') }}" alt="EazzyPay Logo" class="logo"><br>
        </td>
{{--        <td style="width: 60%;">--}}
{{--            <img src="{{ public_path('images/180.jpg') }}" alt="EazzyPay Logo" class="logo"><br>--}}
{{--        </td>--}}
        <td class="text-left">
            <strong>Date:</strong> {{ $date ?? date('Y-m-d h:m') }}<br>
            <strong>{{ $documentType }} #:</strong> {{ $invoice->invoice_number }}<br>
            {{--            <strong>Invoice No:</strong> 3/370 <br>--}}
            <strong>Customer reference
                No: </strong>{{ isset($originalReceiptId) ? $note->taxInfo->invoice_no : $invoice->taxInfo->invoice_no }}
            <br>
{{--            <strong>Device Serial No: </strong>got-1<br>--}}
            <strong>Device Serial No: </strong>paymentsme-1<br>
            <strong>Device ID: </strong>32080<br>
            <strong>Fiscal day No:</strong> {{ $invoice->taxInfo->fiscal_day_no }}<br>
            <strong>Currency:</strong> {{ $invoice->currency }}
            @isset($originalReceiptId)
                <br><br>
                <strong>Original Receipt ID:</strong> {{ $originalReceiptId }}<br>
                <strong>{{ $documentType == 'CREDIT NOTE' ? 'Credited' : 'Debited'  }}
                    Invoice:</strong>{{ $note->invoice->taxInfo->invoice_no }}<br>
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
                        <strong>BRIDGEVEST CAPITAL</strong><br>
                        <strong>TIN:</strong>   2001014485<br>
                        <strong>VAT No:</strong>   <br><br>
                        BRIDGEVEST CAPITAL (PVT) LTD<br>
                        67, KWAME NKRUMAH STREET, HARARE<br>
                        chirume37@gmail.com<br>
                        0783123519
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
                        <strong>{{ $invoice->taxInfo->buyer_trade_name  }}</strong><br>
                        <strong>TIN:</strong> {{ $invoice->client->buyer_tin }}<br>
                        <strong>VAT No:</strong> {{ $invoice->client->vat_number }}<br><br>
                        {{$invoice->client->buyer_register_name }}<br>
                        {{ $invoice->client->buyer_address }}<br>
                        {{ $invoice->client->email ?? ''}}<br>
                        {{ $invoice->client->phone_no ?? '' }}<br>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
<div class="border-bottom"></div>

