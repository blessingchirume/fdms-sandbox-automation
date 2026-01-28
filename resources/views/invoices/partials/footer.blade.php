<table class="w-100 mt-20">
    <tr class="text-center">
        <td>You can manually verify this invoice at {{ $qrData ?? (json_decode($invoice->fiscalization_response)->qrData ?? 'Qr data not supplied contact admin.') }}<br><br></td>
    </tr>
    @if(!($validate_url ?? false))
        <tr class="text-center">
            <td>
{{--                <img--}}
{{--                    src="data:image/png;base64, {!! base64_encode(QrCode::format('svg')->size(100)->generate($qrData ?? (json_decode($invoice->fiscalization_response)->qrData ?? 'Qr data not supplied contact admin.')) !!} "--}}
{{--                    alt="qr code">--}}
                <img src="data:image/svg+xml;base64, {!! base64_encode(QrCode::format('svg')->size(100)->generate($qrData ?? (json_decode($invoice->fiscalization_response)->qrData ?? 'Qr data not supplied contact admin.'))) !!}" alt="qr code">
            </td>
        </tr>
    @endif
</table>
