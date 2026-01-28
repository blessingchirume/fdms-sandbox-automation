@php
    // $note should be instance of CreditNote or DebitNote
    $isCredit = isset($note) && $note instanceof \App\Models\CreditNote;
@endphp
@if($isCredit)
    @include('invoices.credit-note', ['invoice' => $note])
@else
    @include('invoices.debit-note', ['invoice' => $note])
@endif

