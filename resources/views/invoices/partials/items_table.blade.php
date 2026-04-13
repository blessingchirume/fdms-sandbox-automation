<table class="w-100 mt-20">
    @php
        $defaultDescription = $defaultDescription ?? '';
    @endphp
    <tr class="heading">
        <td class="text-bold">{{ $descriptionHeader ?? 'Product Description' }}</td>
        @if(isset($reasonHeader) && $reasonHeader)
            <td class="text-bold">Reason</td>
        @endif
        <td class="text-right text-bold">{{ $quantityHeader ?? 'Quantity' }}</td>
{{--        <td class="text-right text-bold">HS Code</td>--}}

        @if(isset($unitPriceHeader) && $unitPriceHeader)
            <td class="text-right text-bold">Excl. Price</td>
        @endif
        <td class="text-right text-bold">VAT Rate</td>
        <td class="text-right text-bold">Total (Excl. Vat)</td>
        @if($inclusiveTotal ?? false)
            <td class="text-right text-bold">Total (Incl. Vat)</td>
        @endif

    </tr>
    @foreach($items as $item)
        <tr class="item">
            @php
                // Resolve description from possible structures and strip any EXEMPT marker from text
                $rawDesc = $item->item->description ?? $item->description ?? $defaultDescription;
                $cleanDesc = preg_replace('/\s*\(EXEMPT\)/i', '', (string) $rawDesc);

                // Determine VAT display value for both invoices (tax_rate) and notes (tax_percent)
                $hasExemptMarker = stripos((string)$rawDesc, '(EXEMPT)') !== false;
                $rawTax = null;
                if (isset($item->tax_rate)) {
                    $rawTax = is_null($item->tax_rate) ? null : (float)$item->tax_rate;
                } elseif (isset($item->tax_percent)) {
                    $rawTax = is_null($item->tax_percent) ? null : (float)$item->tax_percent;
                }

                if ($hasExemptMarker || $rawTax === null) {
                    $vatDisplay = 'EXEMPT';
                } else {
                    $vatDisplay = ($rawTax === 0.0) ? '0%' : (rtrim(rtrim(number_format($rawTax, 2, '.', ''), '0'), '.') . '%');
                }
            @endphp
            <td>{{ $cleanDesc }}</td>
            @if(isset($reasonHeader) && $reasonHeader)
                <td>{{ $item->receipt_notes }}</td>
            @endif
{{--            <td>{{ $item->description ?? $defaultDescription }}{{ (($item->tax_rate > 0 ? " (vatable)":  " (non-vatable)")) }}</td>--}}
            <td class="text-right">{{ $item->quantity ?? $item->amount }}</td>
{{--            <td class="text-right">99001000</td>--}}
            @if(isset($unitPriceHeader) && $unitPriceHeader)
            <td class="text-right">
                @php
                    $taxRate = $rawTax ?? 0;
                    $price = ($taxRate > 0) ? number_format((($item->unit_price ?? 1) * 0.8658008658), 2) : number_format($item->unit_price ?? 1, 2);
                    echo $price;
                @endphp
            </td>
            @endif
            <td class="text-right">{{ $vatDisplay }}</td>
            <td class="text-right">{{ number_format(((($item->unit_price ?? $item->price ?? 1) * (($rawTax ?? 0) > 0 ? 0.8658008658 : 1)) * ($item->quantity ?? $item->amount)), 2) }}</td>
            @if($inclusiveTotal ?? false)
            <td class="text-right">
                {{ number_format((($item->quantity ?? $item->amount) * ($item->unit_price ?? 1)), 2) }}
            </td>
            @endif
        </tr>
    @endforeach
</table>
