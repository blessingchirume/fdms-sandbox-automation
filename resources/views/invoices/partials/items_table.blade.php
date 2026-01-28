<table class="w-100 mt-20">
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
        <td class="text-right text-bold">Vat</td>
        <td class="text-right text-bold">Total (Excl. Vat)</td>
        @if($inclusiveTotal ?? false)
            <td class="text-right text-bold">Total (Incl. Vat)</td>
        @endif

    </tr>
    @foreach($items as $item)
        <tr class="item">
            <td>{{ $item->item->description ?? $item->description ?? $defaultDescription }}</td>
            @if(isset($reasonHeader) && $reasonHeader)
                <td>{{ $item->receipt_notes }}</td>
            @endif
{{--            <td>{{ $item->description ?? $defaultDescription }}{{ (($item->tax_rate > 0 ? " (vatable)":  " (non-vatable)")) }}</td>--}}
            <td class="text-right">{{ $item->quantity ?? $item->amount }}</td>
{{--            <td class="text-right">99001000</td>--}}
            @if(isset($unitPriceHeader) && $unitPriceHeader)
            <td class="text-right">
                @php
                    $taxRate = $item->tax_rate ?? $item->tax_percent ?? 0;
                    $price = ($taxRate > 0) ? number_format((($item->unit_price ?? 1) * 0.8658008658), 2) : number_format($item->unit_price ??1, 2);
                    echo $price;
                @endphp
            </td>
            @endif
            <td class="text-right">{{ ($item->tax_rate ?? $item->tax_percent) ? floatval($item->tax_rate ?? $item->tax_percent) : 'Exempted' }}</td>
            <td class="text-right">{{ number_format(((($item->unit_price ?? $item->price ?? 1) * (($item->tax_rate ?? $item->tax_percent) > 0 ? (0.8658008658 ) :  1)) * ($item->quantity ?? $item->amount)), 2) }}</td>
            @if($inclusiveTotal ?? false)
            <td class="text-right">
                {{ number_format((($item->quantity ?? $item->amount) * ($item->unit_price ?? 1)), 2) }}
            </td>
            @endif
        </tr>
    @endforeach
</table>
