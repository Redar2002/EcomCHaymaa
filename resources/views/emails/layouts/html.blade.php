<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $title ?? config('shop.name') }}</title>
    <style>
        @media only screen and (max-width: 620px) {
            .container { width: 100% !important; }
            .px { padding-left: 20px !important; padding-right: 20px !important; }
            .stack td { display: block !important; width: 100% !important; text-align: left !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background:#FBF4EC;font-family:Inter,Helvetica,Arial,sans-serif;color:#3b2a20;">
@isset($preheader)
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;">{{ $preheader }}</div>
@endisset
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#FBF4EC;">
    <tr>
        <td align="center" style="padding:24px 12px;">
            <table role="presentation" class="container" width="600" cellpadding="0" cellspacing="0" style="width:600px;max-width:600px;background:#ffffff;border-radius:18px;overflow:hidden;box-shadow:0 4px 18px rgba(232,98,42,.08);">
                <tr>
                    <td style="background:#E8622A;background-image:linear-gradient(120deg,#E8622A 0%,#F2A6B8 100%);padding:28px 32px;" class="px">
                        <div style="font-family:Poppins,Helvetica,Arial,sans-serif;font-size:24px;font-weight:700;color:#ffffff;letter-spacing:.5px;">BZ Homewear</div>
                        <div style="font-size:13px;color:#fff3ea;margin-top:4px;">{{ config('shop.tagline') }}</div>
                    </td>
                </tr>
                <tr>
                    <td style="padding:32px;" class="px">
                        {{ $slot }}
                    </td>
                </tr>
                <tr>
                    <td style="background:#FBF4EC;padding:20px 32px;font-size:12px;color:#8a6f60;line-height:1.6;" class="px">
                        {{ config('shop.name') }} — Instagram {{ '@'.config('shop.contact.instagram') }}<br>
                        Téléphone / WhatsApp : {{ config('shop.contact.phone') }}<br>
                        {{ config('shop.contact.address') }}
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
