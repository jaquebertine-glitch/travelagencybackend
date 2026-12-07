<!doctype html>
<html lang="{{ $locale ?? 'fr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="margin:0; padding:0; background:#f4fafa; font-family: Arial, Helvetica, sans-serif; color:#2e5560;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4fafa; padding:24px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; background:#ffffff;">
                <tr>
                    <td style="background:#145360; color:#ffffff; padding:20px 28px; font-size:20px; font-weight:bold;">Lotus Holidays</td>
                </tr>
                <tr>
                    <td style="padding:28px; font-size:15px; line-height:1.6;">
                        @yield('content')
                    </td>
                </tr>
                <tr>
                    <td style="padding:16px 28px; background:#eef6f7; font-size:12px; color:#7a9399;">
                        Lotus Holidays · {{ implode(', ', config('lotus.contact.address_lines')) }} · {{ config('lotus.contact.phone_display') }}
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
