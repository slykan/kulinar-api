<!DOCTYPE html>
<html lang="hr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="referrer" content="no-referrer"><title>Prijavljujem te · Kulinar</title></head>
<body style="margin:0;background:#181818;font:16px system-ui;color:#f2efe9;padding:32px">
    <p id="status">Dovršavam prijavu…</p>
    <form method="post" action="{{ route('google.mobilno.dovrsi') }}" id="prijava">
        @csrf
        <input type="hidden" name="code" id="code">
        <input type="hidden" name="state" id="state">
    </form>
    <p><a href="{{ route('prijava') }}" style="color:#b5aea4">Natrag na prijavu</a></p>
    <script>
        // Jednokratni kod je u fragmentu (#), pa ne ide u URL zahtjeva, logove ni referer.
        var p = new URLSearchParams(location.hash.slice(1));
        history.replaceState(null, '', location.pathname);
        var code = p.get('code') || '', state = p.get('state') || '';
        if (/^[a-f0-9]{64}$/.test(code) && /^[a-f0-9]{64}$/.test(state)) {
            document.getElementById('code').value = code;
            document.getElementById('state').value = state;
            document.getElementById('prijava').submit();
        } else {
            document.getElementById('status').textContent = 'Prijava nije dovršena. Pokušaj ponovno.';
        }
    </script>
</body></html>
