<!DOCTYPE html>
<html lang="hr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="referrer" content="no-referrer"><title>Google prijava · Kulinar</title></head>
<body style="margin:0;background:#181818;font:16px system-ui;color:#f2efe9;padding:32px">
    <p>Otvaram Google prijavu u pregledniku…</p>
    <p><a href="{{ $launch }}" style="color:#e85d04;font-weight:700">Nastavi s Googleom</a></p>
    <p><a href="{{ route('prijava') }}" style="color:#b5aea4">Natrag na prijavu</a></p>
    <script>window.location.replace(@json($launch));</script>
</body></html>
