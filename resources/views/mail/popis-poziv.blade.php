@php($font = "font-family:-apple-system,'Segoe UI',Roboto,Helvetica,Arial,sans-serif")
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>Zajednički popis za kupnju</title>
</head>
<body style="margin:0;padding:0;background:#f4efe8;{{ $font }};color:#1d1a17">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4efe8">
    <tr><td align="center" style="padding:28px 12px">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px">
            <tr><td style="background:#181818;border-radius:18px 18px 0 0;padding:28px">
                <table role="presentation" cellpadding="0" cellspacing="0"><tr>
                    <td width="44" style="vertical-align:middle"><img src="https://kulinar.app/icons/Icon-192.png" width="42" height="42" alt="Kulinar.app" style="display:block;border-radius:10px"></td>
                    <td style="vertical-align:middle;padding-left:11px;color:#ffffff;font-size:21px;font-weight:800;{{ $font }}">Kulinar<span style="color:#e85d04">.app</span></td>
                </tr></table>
                <div style="color:#ffffff;font-size:25px;font-weight:800;line-height:1.3;margin-top:22px;{{ $font }}">🛒 {{ $ime }} dijeli s tobom popis „{{ $naziv }}”</div>
            </td></tr>
            <tr><td style="background:#ffffff;border-radius:0 0 18px 18px;padding:26px 28px 30px;font-size:16px;line-height:1.6;{{ $font }}">
                <p style="margin:0 0 14px">Na zajedničkom popisu za kupnju oboje vidite iste stavke: što god netko doda ili kupi, drugi odmah dobije obavijest na mobitel. Tako nitko ne kupi mlijeko dvaput, a ništa se ne zaboravi.</p>
                @if ($imaRacun)
                    <p style="margin:0 0 22px">Popis te već čeka u Moj Kulinar → Popis za kupnju.</p>
                    <a href="{{ $url }}" style="display:inline-block;background:#e85d04;color:#ffffff;text-decoration:none;font-weight:800;padding:13px 24px;border-radius:11px">Otvori popis</a>
                @else
                    <p style="margin:0 0 22px">Registriraj se besplatno <strong>ovim e-mailom</strong> (ili se prijavi Google računom s tim e-mailom) i popis će se odmah pojaviti u tvom Kulinaru.</p>
                    <a href="{{ $url }}" style="display:inline-block;background:#e85d04;color:#ffffff;text-decoration:none;font-weight:800;padding:13px 24px;border-radius:11px">Registriraj se</a>
                    <p style="margin:22px 0 0;font-size:14px;color:#6b6259">Na mobitelu je najlakše s aplikacijom Kulinar: <a href="https://play.google.com/store/apps/details?id=com.kulinar.app" style="color:#e85d04">Google Play</a> ili <a href="https://apps.apple.com/hr/app/kulinar-recepti-i-popis/id6850684504" style="color:#e85d04">App Store</a>. Uz aplikaciju za Android možeš staviti i widget s popisom na početni zaslon.</p>
                @endif
                <p style="margin:26px 0 0;font-size:13px;color:#8a8078">Ako ne poznaješ osobu koja te pozvala, slobodno zanemari ovaj e-mail.</p>
            </td></tr>
        </table>
    </td></tr>
</table>
</body>
</html>
