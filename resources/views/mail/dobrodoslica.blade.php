@php
    $font = "font-family:-apple-system,'Segoe UI',Roboto,Helvetica,Arial,sans-serif";
    $o = '#e85d04';
    $koraci = [
        ['🍲', 'Recepti zajednice', 'Domaći recepti sa sastojcima za tvoj broj osoba. Ono što ti se svidi spremi s ♡ i nađeš ga u Moj Kulinar.', url('/recepti')],
        ['🧮', 'Kalkulatori', 'Koliko soli u kobasice, mesa za ćevape, krumpira po osobi ili kalorija za mršavljenje: upišeš svoje, dobiješ točne grame.', url('/kalkulatori')],
        ['✍️', 'Objavi svoj recept', 'Imaš jelo po kojem te pamte? Objavi ga sa slikom, a zajednica ga ocijeni zvjezdicama.', url('/moj-kulinar/novi-recept')],
    ];
@endphp
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>Dobro došao/la na Kulinar.app</title>
</head>
<body style="margin:0;padding:0;background:#f4efe8;{{ $font }};color:#1d1a17;-webkit-text-size-adjust:100%">
<div style="display:none;max-height:0;overflow:hidden;opacity:0">Recepti, kalkulatori i vodiči za domaću kuhinju. Evo kako početi.</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4efe8">
    <tr><td align="center" style="padding:28px 12px">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:580px">

            {{-- zaglavlje --}}
            <tr><td style="background:#181818;border-radius:18px 18px 0 0;padding:32px 28px 30px">
                <table role="presentation" cellpadding="0" cellspacing="0"><tr>
                    <td width="44" style="vertical-align:middle"><img src="https://kulinar.app/icons/Icon-192.png" width="42" height="42" alt="Kulinar.app" style="display:block;border-radius:10px"></td>
                    <td style="vertical-align:middle;padding-left:11px;color:#ffffff;font-size:21px;font-weight:800;{{ $font }}">Kulinar<span style="color:{{ $o }}">.app</span></td>
                </tr></table>
                <div style="color:#ffffff;font-size:27px;font-weight:800;line-height:1.25;letter-spacing:-.02em;margin-top:24px;{{ $font }}">Dobro došao/la, {{ $ime }}! 👋</div>
                <div style="color:#cfc8bf;font-size:15.5px;line-height:1.6;margin-top:10px;{{ $font }}">Drago nam je da si tu. Kulinar.app je mjesto za domaću kuhinju bez pogađanja: recepti zajednice, kalkulatori koji računaju umjesto tebe i vodiči za kolinje, zimnicu i svakodnevno kuhanje.</div>
                <div style="height:4px;width:56px;background:{{ $o }};border-radius:3px;margin-top:22px"></div>
            </td></tr>

            {{-- što možeš --}}
            <tr><td style="background:#ffffff;padding:26px 28px 6px;border-left:1px solid #e8e0d5;border-right:1px solid #e8e0d5">
                <div style="font-size:13px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:{{ $o }};margin:0 0 14px">Što te čeka</div>
                @foreach ($koraci as $k)
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 14px">
                        <tr>
                            <td width="46" style="vertical-align:top"><div style="width:40px;height:40px;border-radius:12px;background:#fdf0e6;text-align:center;line-height:40px;font-size:20px">{{ $k[0] }}</div></td>
                            <td style="vertical-align:top;padding-left:10px">
                                <a href="{{ $k[3] }}" style="color:#1d1a17;font-size:16px;font-weight:700;text-decoration:none">{{ $k[1] }} →</a>
                                <div style="color:#6b635a;font-size:14px;line-height:1.55;margin-top:3px">{{ $k[2] }}</div>
                            </td>
                        </tr>
                    </table>
                @endforeach
            </td></tr>

            {{-- najposjećeniji kalkulatori --}}
            @if (count($kalkulatori))
            <tr><td style="background:#ffffff;padding:10px 28px 8px;border-left:1px solid #e8e0d5;border-right:1px solid #e8e0d5">
                <div style="font-size:13px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:{{ $o }};margin:0 0 12px">Najkorišteniji kalkulatori</div>
                @foreach ($kalkulatori as $k)
                    <a href="{{ $k['url'] }}" style="display:block;text-decoration:none;color:#1d1a17;background:#faf7f3;border:1px solid #eee5da;border-radius:12px;padding:12px 14px;margin:0 0 10px">
                        <span style="font-size:15px;font-weight:700">{{ $k['ico'] }} {{ $k['naziv'] }}</span>
                        <span style="display:block;color:#6b635a;font-size:13px;line-height:1.5;margin-top:3px">{{ \Illuminate\Support\Str::limit($k['opis'], 110) }}</span>
                    </a>
                @endforeach
            </td></tr>
            @endif

            {{-- najnoviji recepti --}}
            @if ($recepti->isNotEmpty())
            <tr><td style="background:#ffffff;padding:14px 28px 10px;border-left:1px solid #e8e0d5;border-right:1px solid #e8e0d5">
                <div style="font-size:13px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:{{ $o }};margin:0 0 12px">Najnoviji recepti</div>
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>
                    @foreach ($recepti as $r)
                        <td width="33%" style="vertical-align:top;padding:0 {{ $loop->last ? '0' : '8px' }} 0 0">
                            <a href="{{ url('/recepti/'.$r->slug) }}" style="text-decoration:none;color:#1d1a17">
                                @if ($r->image)<img src="{{ \App\Http\Controllers\SiteController::slika($r->image) }}" width="100%" alt="" style="display:block;width:100%;height:96px;object-fit:cover;border-radius:10px;background:#eee5da">@endif
                                <span style="display:block;font-size:13px;font-weight:700;line-height:1.35;margin-top:7px">{{ $r->title }}</span>
                            </a>
                        </td>
                    @endforeach
                </tr></table>
            </td></tr>
            @endif

            {{-- gumb --}}
            <tr><td align="center" style="background:#ffffff;padding:22px 28px 30px;border-left:1px solid #e8e0d5;border-right:1px solid #e8e0d5;border-radius:0 0 18px 18px;border-bottom:1px solid #e8e0d5">
                <table role="presentation" cellpadding="0" cellspacing="0"><tr>
                    <td style="background:{{ $o }};border-radius:12px"><a href="{{ url('/') }}" style="display:inline-block;padding:14px 28px;color:#ffffff;font-size:16px;font-weight:800;text-decoration:none;{{ $font }}">Otvori Kulinar.app</a></td>
                </tr></table>
                <div style="color:#6b635a;font-size:13.5px;line-height:1.55;margin-top:16px">Kuhaš s mobitelom u ruci? <a href="https://play.google.com/store/apps/details?id=com.kulinar.app" style="color:{{ $o }};font-weight:700;text-decoration:none">Preuzmi aplikaciju za Android</a> ili <a href="https://apps.apple.com/hr/app/kulinar-recepti-i-popis/id6850684504" style="color:{{ $o }};font-weight:700;text-decoration:none">za iPhone</a>, uz obavijesti o receptu tjedna.</div>
            </td></tr>

            {{-- podnožje --}}
            <tr><td style="padding:20px 28px 8px;text-align:center;color:#9a9086;font-size:12px;line-height:1.6">
                Ovaj mail je poslan jer je na {{ $korisnik->email }} otvoren račun na <a href="{{ url('/') }}" style="color:#9a9086">kulinar.app</a>.<br>
                Imaš pitanje ili prijedlog recepta? Samo odgovori na ovaj mail.
            </td></tr>
        </table>
    </td></tr>
</table>
</body>
</html>
