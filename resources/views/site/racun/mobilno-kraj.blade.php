<!DOCTYPE html>
<html lang="hr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="referrer" content="no-referrer"><title>Povratak u Kulinar</title></head>
<body style="margin:0;background:#181818;font:17px system-ui;color:#f2efe9">
    <main style="max-width:420px;margin:64px auto;padding:24px">
        <h1 style="margin:0 0 12px">Kulinar<span style="color:#e85d04">.app</span></h1>
        @if ($code)
            <p>Google prijava je uspjela. Vrati se u aplikaciju da je dovršiš.</p>
            <a href="{{ 'kulinar://auth/google?'.http_build_query(['code' => $code, 'state' => $state]) }}" style="display:inline-block;background:#e85d04;color:#fff;padding:16px 24px;border-radius:12px;text-decoration:none;font-weight:800">Vrati se u Kulinar</a>
            <p style="font-size:14px;color:#b5aea4">Poveznica vrijedi jednu minutu. Ako je istekla, ponovno pokreni prijavu iz aplikacije.</p>
        @else
            <p>Google prijava nije dovršena. Vrati se u Kulinar i pokušaj ponovno.</p>
            <a href="kulinar://auth/google?error=cancelled" style="color:#e85d04;font-weight:700">Vrati se u Kulinar</a>
        @endif
    </main>
</body></html>
