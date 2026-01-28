<table class="w-100 mt-20">
    <tr>
        <td class="text-right text-bold">Total (Excl. Tax):</td>
        <td class="text-right">{{ number_format($exclusiveTotal, 2) }}</td>
    </tr>
    <tr>
        <td class="text-right text-bold">Tax (15.5%):</td>
        <td class="text-right">{{ number_format($vat, 2) }}</td>
    </tr>
    <tr>
        <td class="text-right text-bold">Total (Incl. Tax):</td>
        <td class="text-right text-bold">{{ number_format($inclusiveTotal, 2) }}</td>
    </tr>
</table>
