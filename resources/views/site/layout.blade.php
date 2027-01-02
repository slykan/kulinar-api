@php($uApp = str_contains((string) request()->userAgent(), 'KulinarNative'))
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title.' — Kulinar.app' : 'Kulinar.app — recepti, kalkulatori i vodiči za domaću kuhinju' }}</title>
    <meta name="description" content="{{ $description ?? 'Domaći recepti, kalkulatori za kobasice, tripice i turšiju te vodiči za domaću kuhinju.' }}">
    <meta name="robots" content="{{ ($index ?? true) ? 'index, follow' : 'noindex, follow' }}">
    <link rel="canonical" href="{{ $canonical ?? url()->current() }}">
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:title" content="{{ $title ?? 'Kulinar.app' }}">
    <meta property="og:description" content="{{ $description ?? '' }}">
    <meta property="og:image" content="{{ $ogImage ?? url('/icons/Icon-512.png') }}">
    @if (! empty($ogImageSize))<meta property="og:image:width" content="{{ $ogImageSize[0] }}"><meta property="og:image:height" content="{{ $ogImageSize[1] }}">@endif
    <meta property="og:image:alt" content="{{ $title ?? 'Kulinar.app' }}">
    <meta property="og:url" content="{{ $canonical ?? url()->current() }}">
    <meta property="og:site_name" content="Kulinar.app">
    <meta property="og:locale" content="hr_HR">
    <meta name="twitter:card" content="{{ ! empty($ogImage) ? 'summary_large_image' : 'summary' }}">
    <meta name="theme-color" content="#181818">
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="apple-touch-icon" href="/icons/Icon-192.png">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Android aplikacija nakon svake stranice čita tko je prijavljen; bez oznake misli da je korisnik odjavljen --}}
    <meta name="kulinar-native-push" data-user="{{ auth()->id() }}" data-enabled="{{ auth()->user()?->push_obavijesti ? '1' : '0' }}">
    @if ($uApp)
        {{-- aplikacija (Android i iPhone): ispis/PDF ide kroz ispis sustava --}}
        <script>window.print = function () { window.location.href = '/__aplikacija/ispis'; };</script>
    @endif
    <meta name="google-adsense-account" content="ca-pub-3054841074530422">
    @if (($ads ?? false) && ($index ?? true) && \App\Support\Aplikacija::oglasi())
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3054841074530422" crossorigin="anonymous"></script>
    @endif
    <script defer src="https://puls.on-click.hr/p.js" data-site="gliu562nof" data-veza="/s/veza?id={id}"></script>
    @isset($jsonLd)
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    @endisset
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --o: #e85d04; --od: #c44d00; --ol: rgba(232,93,4,.14);
            --bg: #181818; --card: #242424; --card2: #2c2c2c; --line: #333;
            --text: #f2efe9; --muted: #b5aea4; --dim: #8a837a;
        }
        html { scroll-behavior: smooth; }
        body { font-family: 'Segoe UI', system-ui, -apple-system, Roboto, sans-serif; background: var(--bg); color: var(--text); line-height: 1.65; -webkit-font-smoothing: antialiased; }
        a { color: inherit; text-decoration: none; }
        img { display: block; max-width: 100%; }
        .wrap { max-width: 1120px; margin: 0 auto; padding: 0 20px; }
        .narrow { max-width: 820px; }

        header.top { position: sticky; top: 0; z-index: 50; background: rgba(24,24,24,.9); backdrop-filter: blur(12px); border-bottom: 1px solid var(--line); }
        header.top .wrap { display: flex; align-items: center; justify-content: space-between; height: 64px; gap: 16px; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 900; font-size: 1.15rem; letter-spacing: -.3px; }
        .brand img { width: 34px; height: 34px; border-radius: 9px; }
        .brand span { color: var(--o); }
        nav.main { display: flex; align-items: center; gap: 6px; }
        nav.main a { padding: 8px 14px; border-radius: 9px; color: var(--muted); font-weight: 600; font-size: .95rem; }
        nav.main a:hover, nav.main a.on { color: var(--text); background: var(--card); }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 11px 20px; border-radius: 11px; background: var(--o); color: #fff; font-weight: 800; font-size: .95rem; border: 0; cursor: pointer; font-family: inherit; }
        .btn:hover { background: var(--od); }
        .btn.ghost { background: transparent; border: 1.5px solid var(--line); color: var(--text); }
        .btn.ghost:hover { border-color: var(--o); }
        nav.main .btn { margin-left: 8px; padding: 9px 16px; color: #fff; }
        .app-btn .kratko { display: none; }
        .app-ikone { display: inline-flex; gap: 6px; margin-left: 4px; }
        nav.main a.app-ik, .app-ik { padding: 0; width: 36px; height: 36px; border-radius: 10px; background: var(--o); color: #fff; display: inline-flex; align-items: center; justify-content: center; transition: filter .15s, transform .15s; }
        nav.main a.dodaj-recept { margin-left: 4px; }
        nav.main a.trazi-gumb { margin-left: 4px; background: var(--card); color: var(--text); border: 1px solid var(--line); }
        nav.main a.trazi-gumb:hover, nav.main a.trazi-gumb[aria-expanded="true"] { background: var(--card); color: var(--o); }
        .trazi-traka { border-top: 1px solid var(--line); padding: 10px 0; }
        .trazi-traka[hidden] { display: none; }
        header.top .trazi-traka .wrap { display: flex; gap: 10px; height: auto; }
        .trazi-traka input { flex: 1; min-width: 0; padding: 11px 14px; border-radius: 11px; border: 1.5px solid var(--line); background: var(--bg); color: var(--text); font: inherit; font-size: 1rem; }
        .trazi-traka input:focus { outline: none; border-color: var(--o); }
        nav.main a.dodaj-recept svg { width: 22px; height: 22px; }
        nav.main a.app-ik:hover, .app-ik:hover { background: var(--o); color: #fff; filter: brightness(1.1); transform: translateY(-1px); }
        .app-ik svg { width: 20px; height: 20px; }
        /* naslov s gumbom Podijeli desno; ocjena ispod naslova */
        .naslov-red { display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; }
        .naslov-red h1.title { min-width: 0; }
        .naslov-red .podijeli { margin-top: 6px; }
        /* mali gumb Podijeli: samo ikona, narančasti krug */
        .podijeli-ikona { width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center; border: 0; border-radius: 50%; background: var(--o); color: #fff; cursor: pointer; padding: 0; box-shadow: 0 2px 8px rgba(232,93,4,.35); }
        .podijeli-ikona:hover, .podijeli-ikona:focus-visible { filter: brightness(1.1); outline: none; }
        .podijeli-ikona svg { margin-left: -2px; }
        .podijeli { position: relative; flex: none; }
        .podijeli .btn.mali { padding: 8px 13px; font-size: .86rem; }
        .podijeli-izbor { position: absolute; right: 0; top: calc(100% + 6px); z-index: 60; min-width: 180px; background: var(--card2); border: 1px solid var(--line); border-radius: 12px; padding: 6px; box-shadow: 0 12px 30px rgba(0,0,0,.45); }
        .podijeli-izbor a, .podijeli-izbor button { display: block; width: 100%; text-align: left; padding: 9px 12px; border-radius: 8px; color: var(--text); font: 600 .93rem inherit; background: none; border: 0; cursor: pointer; font-family: inherit; }
        .podijeli-izbor a:hover, .podijeli-izbor button:hover { background: var(--ol); color: var(--o); }
        .zvjezdice { display: flex; gap: 2px; margin-top: 4px; }
        .zvjezdice button { background: none; border: 0; cursor: pointer; font-size: 2rem; line-height: 1; color: #555; padding: 2px; }
        .zvjezdice button.on { color: #ffb020; }
        .zvjezdice:hover button { color: #ffb020; }
        .zvjezdice button:hover ~ button { color: #555; }
        .ocjena-sazetak { color: var(--muted); font-size: .95rem; margin: -4px 0 18px; }
        .ocjena-sazetak { display: flex; flex-wrap: wrap; gap: 6px 14px; align-items: center; }
        .pregledi { display: inline-flex; align-items: center; gap: 5px; color: var(--muted); white-space: nowrap; }
        .pregledi svg { color: var(--o); flex: none; }
        .dno-dijeljenje { margin-top: 40px; display: flex; gap: 16px; align-items: center; justify-content: space-between; flex-wrap: wrap; background: var(--card); border: 1px solid var(--line); border-radius: 18px; padding: 22px 26px; }
        .dno-dijeljenje h3 { margin: 0 0 4px; }
        .dno-dijeljenje p { color: var(--muted); margin: 0; font-size: .93rem; }
        /* mobitel: Podijeli iznad naslova (desno), naslov preko cijele širine */
        @media (max-width: 560px) { .naslov-red { gap: 10px; } .naslov-red .podijeli { margin-top: 4px; } .podijeli-ikona { width: 36px; height: 36px; } }

        main { padding: 48px 0 72px; }
        .eyebrow { display: inline-block; font-size: .78rem; font-weight: 800; letter-spacing: 1.2px; text-transform: uppercase; color: var(--o); margin-bottom: 12px; }
        h1.title { font-size: clamp(2rem, 4.6vw, 3rem); font-weight: 900; line-height: 1.12; letter-spacing: -1px; margin-bottom: 14px; }
        .lead { color: var(--muted); font-size: 1.1rem; max-width: 680px; }
        h2.sec { font-size: 1.5rem; font-weight: 850; letter-spacing: -.4px; margin: 56px 0 20px; display: flex; justify-content: space-between; align-items: baseline; gap: 12px; }
        h2.sec a { font-size: .92rem; color: var(--o); font-weight: 700; }

        .grid { display: grid; gap: 18px; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); }
        .card { background: var(--card); border: 1px solid var(--line); border-radius: 16px; overflow: hidden; transition: transform .2s, border-color .2s; display: flex; flex-direction: column; }
        a.card:hover { transform: translateY(-3px); border-color: rgba(232,93,4,.5); }
        .card .img { aspect-ratio: 4/3; background: var(--card2) center/cover no-repeat; display: flex; align-items: center; justify-content: center; font-size: 2.6rem; }
        .card .body { padding: 18px 20px 20px; display: flex; flex-direction: column; gap: 6px; flex: 1; }
        .card h3 { font-size: 1.12rem; font-weight: 800; line-height: 1.3; }
        .card p { color: var(--muted); font-size: .93rem; }
        /* autor recepta: slika profila, čip na slici kartice, link na stranicu autora */
        .card .img { position: relative; }
        .autor-slika { border-radius: 50%; object-fit: cover; flex: none; display: inline-block; vertical-align: middle; }
        .autor-slovo { display: inline-grid; place-items: center; background: var(--o); color: #fff; font-weight: 800; line-height: 1; }
        .autor-cip { position: absolute; left: 10px; bottom: 10px; display: inline-flex; align-items: center; gap: 7px; max-width: calc(100% - 20px); padding: 3px 11px 3px 3px; border-radius: 99px; background: rgba(15,15,15,.72); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); color: #fff; font-size: .8rem; font-weight: 700; }
        .oznake { display: flex; flex-wrap: wrap; gap: 6px; }
        .oznaka { display: inline-flex; align-items: center; gap: 5px; padding: 3px 11px; border-radius: 99px; font-size: .8rem; font-weight: 700; border: 1px solid transparent; line-height: 1.5; white-space: nowrap; }
        a.oznaka:hover { filter: brightness(1.2); }
        .oz-ispod-500-kcal { background: rgba(232,93,4,.16); color: #ff9a52; border-color: rgba(232,93,4,.4); }
        .oz-fitness { background: rgba(59,130,246,.16); color: #8db8ff; border-color: rgba(59,130,246,.4); }
        .oz-low-carb { background: rgba(168,85,247,.15); color: #c9a2ff; border-color: rgba(168,85,247,.4); }
        .oz-zdravi-obroci { background: rgba(34,197,94,.14); color: #6ee29a; border-color: rgba(34,197,94,.38); }
        .kcal-cip { position: absolute; top: 10px; right: 10px; padding: 3px 10px; border-radius: 99px; background: rgba(15,15,15,.75); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); color: #fff; font-size: .78rem; font-weight: 800; }
        .autor-cip > span:last-child { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .autor-link { display: inline-flex; align-items: center; gap: 8px; color: var(--text); font-weight: 700; }
        .autor-link:hover span { color: var(--o); text-decoration: underline; }
        .meta { color: var(--dim); font-size: .84rem; display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .stars { color: #ffb020; letter-spacing: 1px; }
        .ico { font-size: 2rem; }

        .prose { font-size: 1.05rem; }
        .prose h2 { font-size: 1.45rem; font-weight: 850; margin: 36px 0 12px; letter-spacing: -.3px; }
        .prose h3 { font-size: 1.15rem; font-weight: 800; margin: 26px 0 8px; color: #ffb27a; }
        .prose p { margin-bottom: 14px; color: #e4dfd7; }
        .prose ul, .prose ol { margin: 0 0 16px 22px; color: #e4dfd7; }
        .prose li { margin-bottom: 7px; }
        .prose strong { color: #fff; }
        .prose a { color: var(--o); font-weight: 700; }
        .note { background: var(--ol); border-left: 3px solid var(--o); border-radius: 10px; padding: 16px 20px; margin: 20px 0; color: #f6d9c4; }
        .warn { background: rgba(255,176,32,.1); border-left: 3px solid #ffb020; border-radius: 10px; padding: 16px 20px; margin: 20px 0; color: #ffe2a8; }
        table.t { width: 100%; border-collapse: collapse; margin: 6px 0 18px; font-size: .97rem; }
        table.t th, table.t td { padding: 11px 12px; border-bottom: 1px solid var(--line); text-align: left; }
        table.t th { color: #ffb27a; font-weight: 700; }
        table.t td.num, table.t th.num { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
        table.t tr.total td { font-weight: 800; color: #fff; border-top: 2px solid var(--o); }

        .tool { background: var(--card); border: 1px solid var(--line); border-radius: 18px; padding: 28px; margin: 28px 0; }
        .tool label { display: block; font-size: .85rem; font-weight: 700; color: var(--muted); margin-bottom: 6px; }
        .tool input, .tool select { width: 100%; max-width: 280px; padding: 12px 14px; border-radius: 11px; border: 1.5px solid var(--line); background: var(--bg); color: var(--text); font: inherit; font-size: 1.1rem; }
        .tool input:focus { outline: none; border-color: var(--o); }
        .tool .hint { color: var(--dim); font-size: .84rem; margin-top: 6px; }

        .kol-banner { display: grid; grid-template-columns: 220px 1fr; gap: 24px; align-items: center; margin-top: 44px; background: linear-gradient(135deg, rgba(232,93,4,.22), rgba(232,93,4,.05)); border: 1px solid rgba(232,93,4,.35); border-radius: 18px; padding: 18px; transition: border-color .2s; }
        .kol-banner:hover { border-color: var(--o); }
        .kol-banner img { width: 100%; height: 165px; object-fit: cover; border-radius: 12px; display: block; }
        .kol-banner h2 { font-size: 1.45rem; font-weight: 850; margin: 8px 0 6px; }
        .kol-banner p { color: var(--muted); margin-bottom: 14px; }
        @media (max-width: 760px) { .kol-banner { grid-template-columns: 1fr; } }
        .slika-izvor { margin: 22px 0; }
        .slika-izvor img { width: 100%; height: auto; border-radius: 16px; border: 1px solid var(--line); display: block; }
        .slika-izvor figcaption { color: var(--dim); font-size: .75rem; margin-top: 6px; }
        .slika-izvor figcaption a { color: var(--dim) !important; font-weight: 400 !important; text-decoration: underline; }

        .pill { display: inline-block; padding: 4px 11px; border-radius: 99px; background: var(--ol); color: #ffb27a; font-size: .8rem; font-weight: 700; }
        .crumbs { color: var(--dim); font-size: .9rem; margin-bottom: 18px; }
        .crumbs a:hover { color: var(--o); }
        .cta { margin-top: 48px; background: linear-gradient(135deg, rgba(232,93,4,.22), rgba(232,93,4,.05)); border: 1px solid rgba(232,93,4,.35); border-radius: 18px; padding: 32px; display: flex; gap: 20px; align-items: center; justify-content: space-between; flex-wrap: wrap; }
        .cta h3 { font-size: 1.3rem; font-weight: 850; }
        .cta p { color: var(--muted); }
        .sources { color: var(--dim); font-size: .85rem; margin-top: 28px; }

        footer.bot { border-top: 1px solid var(--line); padding: 44px 0 28px; color: var(--dim); font-size: .9rem; }
        footer.bot .cols { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 28px; margin-bottom: 28px; }
        footer.bot h4 { color: var(--text); font-size: .95rem; margin-bottom: 10px; }
        footer.bot li { list-style: none; margin-bottom: 8px; }
        footer.bot a:hover { color: var(--o); }

        @media (max-width: 760px) {
            nav.main a:not(.btn):not(.app-ik) { display: none; }
            /* mobitel: mala tipka u zaglavlju */
            .app-ikone { gap: 5px; margin-left: 0; }
            nav.main a.app-ik { width: 30px; height: 30px; border-radius: 8px; }
            .app-ik svg { width: 17px; height: 17px; }
            /* mobitel: Android + iPhone; web aplikacija je ovdje sama stranica */
            nav.main .app-ikone a.app-web { display: none; }
            nav.main .app-btn { margin-left: 0; padding: 6px 11px; font-size: .78rem; border-radius: 8px; white-space: nowrap; }
            .app-btn .dugo { display: none; }
            .app-btn .kratko { display: inline; }
            footer.bot .cols { grid-template-columns: 1fr 1fr; }
            .tool { padding: 20px; }
            main { padding-top: 32px; }
        }

        /* prijava, obrasci, poruke */
        .tiha-obavijest { position: fixed; left: 50%; bottom: 84px; transform: translateX(-50%); z-index: 200; max-width: calc(100% - 32px); background: #1f3b26; border: 1px solid rgba(46,160,67,.6); color: #d6f5dc; border-radius: 12px; padding: 12px 18px; font-weight: 600; box-shadow: 0 12px 30px rgba(0,0,0,.45); transition: opacity .4s, transform .4s; }
        .tiha-obavijest.van { opacity: 0; transform: translate(-50%, 10px); }
        form.salje { opacity: .6; pointer-events: none; }
        .ocjena-spremljena { margin: 6px 0 0; color: #6fd08a; font-weight: 700; font-size: .92rem; }
        .ocjena-spremljena.pokazi { animation: ocjena-ulaz .35s ease; }
        @keyframes ocjena-ulaz { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: none; } }
        .flash { background: rgba(46,160,67,.14); border: 1px solid rgba(46,160,67,.45); color: #c9f1d1; border-radius: 12px; padding: 13px 18px; margin: 0 0 22px; }
        .greske { background: rgba(229,72,77,.12); border: 1px solid rgba(229,72,77,.45); color: #ffd1d2; border-radius: 12px; padding: 13px 18px; margin: 0 0 20px; }
        .greske ul { margin: 0 0 0 18px; }
        .forma { background: var(--card); border: 1px solid var(--line); border-radius: 18px; padding: 28px; }
        .forma label { display: block; font-size: .86rem; font-weight: 700; color: var(--muted); margin: 16px 0 6px; }
        .forma input[type=text], .forma input[type=email], .forma input[type=password], .forma input[type=number], .forma input[type=search], .forma textarea, .forma select { width: 100%; padding: 12px 14px; border-radius: 11px; border: 1.5px solid var(--line); background: var(--bg); color: var(--text); font: inherit; font-size: 1rem; }
        .forma textarea { min-height: 120px; resize: vertical; line-height: 1.55; }
        .forma input:focus, .forma textarea:focus { outline: none; border-color: var(--o); }
        .forma .hint { color: var(--dim); font-size: .82rem; margin-top: 5px; }
        /* odabir slike (site._slika-odabir): gumb s ikonom, ime i pregled u novom redu */
        .slika-odabir .slika-input { position: absolute; width: 1px; height: 1px; opacity: 0; overflow: hidden; }
        .forma .slika-odabir .slika-gumb, .slika-odabir .slika-gumb { display: inline-flex; align-items: center; gap: 9px; margin: 0; padding: 11px 18px; border: 1.5px dashed var(--o); border-radius: 12px; background: var(--ol); color: var(--text); font-size: .95rem; font-weight: 700; cursor: pointer; transition: background .15s; }
        .slika-odabir .slika-gumb svg { color: var(--o); flex: none; }
        .slika-odabir .slika-gumb:hover, .slika-odabir .slika-input:focus-visible + .slika-gumb { background: rgba(232,93,4,.24); }
        .slika-odabir .slika-ime { margin-top: 8px; font-size: .85rem; color: var(--dim); word-break: break-all; }
        .slika-odabir .slika-ime.odabrano { color: var(--text); }
        .slika-odabir .slika-pregled { display: block; max-width: 220px; max-height: 160px; margin-top: 10px; border-radius: 12px; object-fit: cover; }
        .slika-odabir .slika-pregled[hidden] { display: none; }
        /* oko za prikaz lozinke (JS na dnu omota svaki input[type=password]) */
        .lozinka-omot { position: relative; }
        .lozinka-omot input { padding-right: 48px !important; width: 100%; }
        .lozinka-oko { position: absolute; top: 50%; right: 6px; transform: translateY(-50%); width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border: 0; border-radius: 10px; background: none; color: var(--dim); cursor: pointer; padding: 0; }
        .lozinka-oko:hover, .lozinka-oko:focus-visible { color: var(--o); outline: none; }
        .lozinka-oko .zatv { display: none; }
        .lozinka-oko.vidi .otv { display: none; }
        .lozinka-oko.vidi .zatv { display: block; }
        /* izvori (App Review 1.4.1) */
        .izvori-link { font-size: .88rem; color: var(--dim); margin: -6px 0 18px; }
        .izvori-link a, ul.izvori a { color: var(--o); }
        ul.izvori { font-size: .88rem; line-height: 1.55; color: var(--muted); }
        ul.izvori li { margin-bottom: 8px; word-break: break-word; }
        .forma .kvacica { display: flex; gap: 10px; align-items: flex-start; font-weight: 500; color: var(--muted); font-size: .92rem; }
        .forma .kvacica input { margin-top: 5px; accent-color: var(--o); }
        .forma .btn { margin-top: 22px; }
        .ili { display: flex; align-items: center; gap: 12px; color: var(--dim); font-size: .85rem; margin: 22px 0; }
        .ili::before, .ili::after { content: ''; flex: 1; height: 1px; background: var(--line); }
        .btn.google { background: #fff; color: #1f1f1f; width: 100%; justify-content: center; }
        .btn.google:hover { background: #ececec; }
        .btn.apple { background: #000; color: #fff; width: 100%; justify-content: center; margin-top: 10px; border: 1px solid #3a3a3a; }
        .btn.apple:hover { background: #1a1a1a; }
        .btn.mali { padding: 8px 14px; font-size: .88rem; }
        .btn.opasno { background: #b4232a; }
        .avatar { width: 34px; height: 34px; border-radius: 50%; object-fit: cover; background: var(--card2); display: inline-flex; align-items: center; justify-content: center; font-weight: 800; color: var(--o); }
        nav.main a.korisnik { display: inline-flex; align-items: center; gap: 8px; padding: 4px 10px 4px 4px; }

        /* donja traka na mobitelu (i u aplikaciji) */
        nav.dolje { display: none; }
        @media (max-width: 760px) {
            nav.dolje { display: grid; grid-template-columns: repeat(6, 1fr); position: fixed; left: 0; right: 0; bottom: 0; z-index: 60; background: rgba(24,24,24,.97); backdrop-filter: blur(12px); border-top: 1px solid var(--line); padding: 6px 4px calc(6px + env(safe-area-inset-bottom)); }
            nav.dolje a { display: flex; flex-direction: column; align-items: center; gap: 1px; white-space: nowrap; font-size: .68rem; font-weight: 700; color: var(--dim); padding: 4px 0; }
            nav.dolje a span { font-size: 1.3rem; line-height: 1.2; filter: grayscale(1); opacity: .75; }
            nav.dolje a.on { color: var(--o); }
            nav.dolje a.on span { filter: none; opacity: 1; }
            body { padding-bottom: calc(68px + env(safe-area-inset-bottom)); }
            /* u aplikaciji Android već odmiče sadržaj od sistemske trake, pa bez dodatnog safe-area razmaka */
            body.u-app { padding-bottom: 64px; }
            body.u-app nav.dolje { padding-bottom: 4px; }
        }
        @media print { nav.dolje { display: none !important; } body { padding-bottom: 0 !important; } }
        @media print { header.top, footer.bot, .cta, .noprint { display: none !important; } body { background: #fff; color: #000; } }
    </style>
</head>
<body class="{{ $uApp ? 'u-app' : '' }}">
<header class="top">
    <div class="wrap">
        <a href="/" class="brand"><img src="/icons/Icon-192.png" alt=""><b>Kulinar<span>.app</span></b></a>
        <nav class="main">
            <a href="/recepti" class="{{ ($nav ?? '') === 'recepti' ? 'on' : '' }}">Recepti</a>
            <a href="/kolinje" class="{{ ($nav ?? '') === 'kolinje' ? 'on' : '' }}">Kolinje</a>
            <a href="/kalkulatori" class="{{ ($nav ?? '') === 'kalkulatori' ? 'on' : '' }}">Kalkulatori</a>
            <a href="/vodici" class="{{ ($nav ?? '') === 'vodici' ? 'on' : '' }}">Vodiči</a>
            <a href="/tablica-kalorija" class="{{ ($nav ?? '') === 'kalorije' ? 'on' : '' }}">Kalorije</a>
            <a href="{{ route('moj-kulinar', ['tab' => 'popis']) }}" class="{{ ($nav ?? '') === 'moj' && request('tab') === 'popis' ? 'on' : '' }}">🛒 Popis</a>
            @auth
                <a href="{{ route('moj-kulinar') }}" class="korisnik {{ ($nav ?? '') === 'moj' && request('tab') !== 'popis' ? 'on' : '' }}" title="Moj Kulinar">
                    @if (auth()->user()->avatar)<img src="{{ auth()->user()->avatar }}" alt="" class="avatar" referrerpolicy="no-referrer">@else<span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>@endif
                    <span>Moj Kulinar</span>
                </a>
            @else
                <a href="{{ route('prijava') }}" class="{{ ($nav ?? '') === 'moj' ? 'on' : '' }}">Prijava</a>
            @endauth
            @unless ($uApp)
                <span class="app-ikone">
                    <a href="https://play.google.com/store/apps/details?id=com.kulinar.app" class="app-ik" rel="noopener" title="Aplikacija za Android (Google Play)" aria-label="Aplikacija za Android na Google Playu"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M17.6 9.48l1.84-3.18a.38.38 0 0 0-.65-.38l-1.86 3.22A11.4 11.4 0 0 0 12 8.08c-1.75 0-3.4.39-4.93 1.06L5.21 5.92a.38.38 0 0 0-.65.38L6.4 9.48A10.8 10.8 0 0 0 1 18h22a10.8 10.8 0 0 0-5.4-8.52zM7 15.25a1.25 1.25 0 1 1 0-2.5 1.25 1.25 0 0 1 0 2.5zm10 0a1.25 1.25 0 1 1 0-2.5 1.25 1.25 0 0 1 0 2.5z"/></svg></a>
                    <a href="https://apps.apple.com/hr/app/kulinar-recepti-i-popis/id6850684504" class="app-ik" rel="noopener" title="Aplikacija za iPhone (App Store)" aria-label="Aplikacija za iPhone na App Storeu"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M16.37 12.8c-.02-2.3 1.88-3.4 1.97-3.46-1.07-1.57-2.74-1.78-3.33-1.8-1.42-.14-2.77.83-3.49.83-.72 0-1.83-.81-3.01-.79-1.55.02-2.98.9-3.78 2.29-1.61 2.8-.41 6.94 1.16 9.21.77 1.11 1.68 2.36 2.88 2.31 1.16-.05 1.6-.75 3-.75s1.79.75 3.01.72c1.25-.02 2.04-1.13 2.8-2.25.88-1.29 1.24-2.54 1.26-2.6-.03-.01-2.42-.93-2.47-3.71zM14.08 6.05c.64-.77 1.07-1.85.95-2.92-.92.04-2.03.61-2.69 1.38-.59.68-1.1 1.78-.97 2.83 1.03.08 2.07-.52 2.71-1.29z"/></svg></a>
                    <a href="{{ route('moj-kulinar') }}" class="app-ik app-web" title="Web aplikacija" aria-label="Web aplikacija"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zm-9 9h18M12 3c2.5 2.4 3.8 5.4 3.8 9s-1.3 6.6-3.8 9c-2.5-2.4-3.8-5.4-3.8-9S9.5 5.4 12 3z"/></svg></a>
                </span>
            @endunless
            {{-- pretraga recepata: otvara traku ispod zaglavlja (i na mobitelu) --}}
            <a href="/recepti" class="app-ik trazi-gumb" title="Traži recept" aria-label="Traži recept" aria-expanded="false" aria-controls="trazi-traka"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5" fill="none" stroke="currentColor" stroke-width="2.4"/><path d="M16 16l4.5 4.5" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg></a>
            {{-- skroz desno: novi recept (gost ide na prijavu pa natrag) --}}
            <a href="{{ route('recept.novi') }}" class="app-ik dodaj-recept" title="Dodaj recept" aria-label="Dodaj recept"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" d="M12 5v14M5 12h14"/></svg></a>
        </nav>
    </div>
    <form id="trazi-traka" class="trazi-traka" method="get" action="/recepti" role="search" hidden>
        <div class="wrap">
            <input type="search" name="q" placeholder="Traži recept…" aria-label="Traži recept" enterkeyhint="search" autocomplete="off">
            <button class="btn" type="submit">Traži</button>
        </div>
    </form>
</header>

<main>
    <div class="wrap {{ $narrow ?? false ? 'narrow' : '' }}">
        @if (session('poruka'))<div class="flash" role="status">{{ session('poruka') }}</div>@endif
        @yield('content')
        {{-- iOS aplikacija: bez oglasa (App Review) --}}
        @unless (\App\Support\Aplikacija::ios())@include('site._oglas', ['mjesto' => $oglasMjesto ?? ($nav ?? (request()->routeIs('home') ? 'naslovna' : null))])@endunless
    </div>
</main>

<footer class="bot">
    <div class="wrap">
        <div class="cols">
            <div>
                <a href="/" class="brand" style="margin-bottom:10px;"><img src="/icons/Icon-192.png" alt=""><b>Kulinar<span>.app</span></b></a>
                <p>Domaći recepti zajednice, kalkulatori i vodiči za kobasice, turšiju, tripice i ostale klasike domaće kuhinje.</p>
                @include('site._trgovine', ['sirina' => 150, 'stil' => 'display:inline-block;margin-top:14px;'])
            </div>
            <div><h4>Sadržaj</h4><ul>
                <li><a href="/recepti">Recepti</a></li>
                <li><a href="/kolinje">Kolinje</a></li>
                <li><a href="/kalkulatori">Kalkulatori</a></li>
                <li><a href="/vodici">Vodiči</a></li>
                <li><a href="/tablica-kalorija">Tablica kalorija</a></li>
            </ul></div>
            <div><h4>Kalkulatori</h4><ul>
                @foreach (\App\Http\Controllers\SiteController::najposjecenijiKalkulatori(5) as $kSlug => $kNaziv)
                    <li><a href="/kalkulatori/{{ $kSlug }}">{{ $kNaziv }}</a></li>
                @endforeach
                <li><a href="/kalkulatori" style="color:var(--o);font-weight:700;">Svi kalkulatori →</a></li>
            </ul></div>
            <div><h4>Kulinar.app</h4><ul>
                @unless ($uApp)<li><a href="https://play.google.com/store/apps/details?id=com.kulinar.app" rel="noopener">Aplikacija za Android</a></li><li><a href="https://apps.apple.com/hr/app/kulinar-recepti-i-popis/id6850684504" rel="noopener">Aplikacija za iPhone</a></li>@endunless
                <li><a href="/o-nama">O nama</a></li>
                <li><a href="/kontakt">Kontakt</a></li>
                @unless (\App\Support\Aplikacija::ios())<li><a href="/oglasavanje">Oglašavanje</a></li>@endunless
                <li><a href="/privatnost">Privatnost</a></li>
                <li><a href="/uvjeti">Uvjeti korištenja</a></li>
            </ul></div>
        </div>
        <p>© {{ date('Y') }} Kulinar.app · Napravljeno u Hrvatskoj</p>
    </div>
</footer>
<nav class="dolje noprint" aria-label="Glavni izbornik">
    <a href="/" class="{{ request()->routeIs('home') ? 'on' : '' }}"><span>🏠</span>Početna</a>
    <a href="/recepti" class="{{ ($nav ?? '') === 'recepti' ? 'on' : '' }}"><span>🍲</span>Recepti</a>
    <a href="/kalkulatori" class="{{ in_array($nav ?? '', ['kalkulatori', 'kolinje'], true) ? 'on' : '' }}"><span>🧮</span>Računaj</a>
    <a href="/tablica-kalorija" class="{{ in_array($nav ?? '', ['kalorije', 'vodici'], true) ? 'on' : '' }}"><span>📊</span>Kalorije</a>
    <a href="{{ route('moj-kulinar', ['tab' => 'popis']) }}" class="{{ ($nav ?? '') === 'moj' && request('tab') === 'popis' ? 'on' : '' }}"><span>🛒</span>Popis</a>
    <a href="{{ auth()->check() ? route('moj-kulinar', ['tab' => 'profil']) : route('prijava') }}" class="{{ ($nav ?? '') === 'moj' && request('tab') !== 'popis' ? 'on' : '' }}"><span>👤</span>{{ auth()->check() ? 'Profil' : 'Prijava' }}</a>
</nav>
@guest @include('site._prijava-dijalog') @endguest
<script>
// Radnje koje traže prijavu (spremi recept, popis za kupnju, spremi izračun).
// Gost: radnja se zapamti u localStorageu i otvori se prijava; nakon prijave (Google, e-mail ili registracija,
// i preko preglednika u aplikaciji) korisnik se vrati na istu stranicu i radnja se sama dovrši (događaj kulinar:nakon).
(function () {
    var KLJUC = 'kulinarNakon', prijavljen = !!(document.querySelector('meta[name=kulinar-native-push]') || {}).dataset?.user;
    window.kulinarPrijavljen = prijavljen;
    window.kulinarObavijest = function (tekst, link, linkTekst) {
        var o = document.createElement('div'); o.className = 'tiha-obavijest'; o.setAttribute('role', 'status'); o.textContent = tekst;
        if (link) { var a = document.createElement('a'); a.href = link; a.textContent = ' ' + (linkTekst || 'Otvori') + ' →'; a.style.cssText = 'color:#fff;text-decoration:underline;margin-left:6px;'; o.appendChild(a); }
        document.body.appendChild(o); setTimeout(function () { o.classList.add('van'); }, link ? 5000 : 2600); setTimeout(function () { o.remove(); }, link ? 5500 : 3100);
    };
    window.kulinarPrijava = function (radnja, naslov, tekst) {
        var d = document.getElementById('prijavaDijalog');
        try { radnja.put = location.pathname; radnja.t = Date.now(); radnja.n = 0; localStorage.setItem(KLJUC, JSON.stringify(radnja)); } catch (e) {}
        if (!d || !d.showModal) { location.href = '/prijava?dalje=' + encodeURIComponent(location.pathname); return; }
        if (naslov) document.getElementById('pdNaslov').textContent = naslov;
        if (tekst) document.getElementById('pdTekst').textContent = tekst;
        d.querySelectorAll('a.google, a[data-dalje]').forEach(function (a) {
            var u = new URL(a.href, location.href); u.searchParams.set('dalje', location.pathname); a.href = u.toString();
        });
        d.showModal();
    };
    if (!prijavljen) return;
    var r = null;
    try { r = JSON.parse(localStorage.getItem(KLJUC) || 'null'); } catch (e) {}
    if (!r) return;
    if (Date.now() - r.t > 3600e3 || r.n > 2) { localStorage.removeItem(KLJUC); return; }
    if (location.pathname !== r.put) { r.n++; localStorage.setItem(KLJUC, JSON.stringify(r)); location.replace(r.put); return; }
    localStorage.removeItem(KLJUC);
    window.addEventListener('load', function () {
        setTimeout(function () { document.dispatchEvent(new CustomEvent('kulinar:nakon', { detail: r })); }, 60);
    });
})();
</script>
<script>
// ocjena (zvjezdice) i „Spremi” bez ponovnog učitavanja stranice: šalje se u pozadini, stranica ostaje gdje je
(function () {
    function obavijest(tekst) {
        var o = document.createElement('div'); o.className = 'tiha-obavijest'; o.setAttribute('role', 'status'); o.textContent = tekst;
        document.body.appendChild(o); setTimeout(function () { o.classList.add('van'); }, 2600); setTimeout(function () { o.remove(); }, 3100);
    }
    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (!f.matches('form.zvjezdice, form[data-tiho]') || !window.fetch) return;
        e.preventDefault();
        var gumb = e.submitter, podaci = new FormData(f);
        if (gumb && gumb.name) podaci.set(gumb.name, gumb.value);
        f.classList.add('salje');
        fetch(f.action, { method: 'POST', body: podaci, headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
            .then(function (r) { if (!r.ok) throw r; return r.json(); })
            .then(function (d) {
                if (d.ocjena) {
                    f.querySelectorAll('button[name=ocjena]').forEach(function (b) { b.classList.toggle('on', +b.value <= d.ocjena); });
                    var h = f.previousElementSibling; if (h && h.tagName === 'H3') h.textContent = 'Tvoja ocjena';
                    // ispod zvjezdica: „Spremljeno ✓” (ocjena se sprema već klikom na zvjezdicu)
                    var s = f.nextElementSibling;
                    if (!s || !s.classList.contains('ocjena-spremljena')) { s = document.createElement('p'); s.className = 'ocjena-spremljena'; f.after(s); }
                    s.textContent = 'Spremljeno ✓ Tvoja ocjena: ' + d.ocjena + ' od 5'; s.classList.remove('van'); void s.offsetWidth; s.classList.add('pokazi');
                }
                if (typeof d.spremljen === 'boolean') {
                    var b = f.querySelector('button'); b.textContent = d.spremljen ? '♥ U mojim receptima' : '♡ Spremi u moje recepte'; b.classList.toggle('ghost', !d.spremljen);
                }
                if (d.poruka && !d.ocjena) obavijest(d.poruka);
            })
            .catch(function () { f.submit(); })   // npr. istekla sesija: klasično slanje
            .finally(function () { f.classList.remove('salje'); });
    });
})();
</script>
<script>
// odabir slike: ime datoteke i pregled ispod gumba (site._slika-odabir)
document.addEventListener('change', function (e) {
    var i = e.target;
    if (!i.matches || !i.matches('.slika-odabir .slika-input')) return;
    var o = i.closest('.slika-odabir'), ime = o.querySelector('.slika-ime'), img = o.querySelector('.slika-pregled'), f = i.files && i.files[0];
    ime.textContent = f ? f.name : 'Nije odabrana nijedna slika';
    ime.classList.toggle('odabrano', !!f);
    if (img.src) URL.revokeObjectURL(img.src);
    if (f && /^image\//.test(f.type)) { img.src = URL.createObjectURL(f); img.hidden = false; } else { img.removeAttribute('src'); img.hidden = true; }
});
// oko uz svako polje lozinke: prikaži / sakrij upisano
document.querySelectorAll('input[type="password"]').forEach(function (i) {
    var omot = document.createElement('div');
    omot.className = 'lozinka-omot';
    i.parentNode.insertBefore(omot, i);
    omot.appendChild(i);
    var b = document.createElement('button');
    b.type = 'button';
    b.className = 'lozinka-oko';
    b.setAttribute('aria-label', 'Prikaži lozinku');
    b.title = 'Prikaži lozinku';
    b.innerHTML = '<svg class="otv" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>'
        + '<svg class="zatv" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 19c-6.5 0-10-7-10-7a18.5 18.5 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c6.5 0 10 7 10 7a18.5 18.5 0 0 1-2.16 3.19"/><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/><line x1="2" y1="2" x2="22" y2="22"/></svg>';
    b.addEventListener('click', function () {
        var vidi = i.type === 'password';
        i.type = vidi ? 'text' : 'password';
        b.classList.toggle('vidi', vidi);
        b.setAttribute('aria-label', vidi ? 'Sakrij lozinku' : 'Prikaži lozinku');
        b.title = b.getAttribute('aria-label');
    });
    omot.appendChild(b);
});
(function () {
    var g = document.querySelector('.trazi-gumb'), t = document.getElementById('trazi-traka');
    if (!g || !t) return;
    g.addEventListener('click', function (e) {
        e.preventDefault();
        var otvori = t.hidden;
        t.hidden = !otvori;
        g.setAttribute('aria-expanded', otvori ? 'true' : 'false');
        if (otvori) t.querySelector('input').focus();
    });
    t.querySelector('input').addEventListener('keydown', function (e) { if (e.key === 'Escape') g.click(); });
})();
</script>@stack('scripts')
</body>
</html>
