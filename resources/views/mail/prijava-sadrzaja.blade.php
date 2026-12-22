@php($font = "font-family:-apple-system,'Segoe UI',Roboto,Helvetica,Arial,sans-serif")
<!DOCTYPE html>
<html lang="hr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Prijavljen recept</title></head>
<body style="margin:0;padding:0;background:#f4efe8;{{ $font }};color:#1d1a17">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4efe8">
    <tr><td align="center" style="padding:28px 12px">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px">
            <tr><td style="background:#181818;border-radius:18px 18px 0 0;padding:24px 28px;color:#ffffff;font-size:22px;font-weight:800;{{ $font }}">
                {{ $sakriven ? '⛔ Recept je automatski sakriven' : '⚑ Prijavljen recept' }}
            </td></tr>
            <tr><td style="background:#ffffff;border-radius:0 0 18px 18px;padding:24px 28px 28px;font-size:15px;line-height:1.6;{{ $font }}">
                <p style="margin:0 0 6px"><strong>Recept:</strong> <a href="{{ $receptUrl }}" style="color:#e85d04">{{ $p->post->title }}</a></p>
                <p style="margin:0 0 6px"><strong>Autor:</strong> {{ $p->post->user?->name ?? '—' }} ({{ $p->post->user?->email ?? '—' }})</p>
                <p style="margin:0 0 6px"><strong>Razlog:</strong> {{ $p->razlogTekst() }}</p>
                @if ($p->poruka)<p style="margin:0 0 6px"><strong>Poruka:</strong> {{ $p->poruka }}</p>@endif
                <p style="margin:0 0 6px"><strong>Prijavio:</strong> {{ $p->user ? $p->user->name.' ('.$p->user->email.')' : 'gost, IP '.$p->ip }}</p>
                <p style="margin:0 0 18px"><strong>Otvorenih prijava za ovaj recept:</strong> {{ $ukupno }}@if ($sakriven) — recept je sakriven dok ne odlučiš.@endif</p>
                <a href="{{ $poveznice['sakrij'] }}" style="display:inline-block;background:#c62828;color:#ffffff;text-decoration:none;font-weight:800;padding:12px 20px;border-radius:10px;margin:0 8px 8px 0">Sakrij recept</a>
                <a href="{{ $poveznice['odbaci'] }}" style="display:inline-block;background:#e9e3dc;color:#1d1a17;text-decoration:none;font-weight:800;padding:12px 20px;border-radius:10px;margin:0 0 8px">{{ $sakriven ? 'U redu je, vrati recept' : 'Odbaci prijavu' }}</a>
                <p style="margin:16px 0 0;font-size:13px;color:#6b6259">Apple i Google traže da se prijavljeni sadržaj pregleda u roku od 24 sata. Poveznice vrijede 30 dana.</p>
            </td></tr>
        </table>
    </td></tr>
</table>
</body>
</html>
