{{-- Službene oznake Google Play i App Store jedna uz drugu; u samoj aplikaciji se ne prikazuju. $sirina = širina Google Play oznake --}}
@unless (str_contains((string) request()->userAgent(), 'KulinarNative'))
@php($gpS = $sirina ?? 162)
@php($gpV = round($gpS * 250 / 646))
@php($asV = round($gpV * 0.78))
<span class="trgovine noprint" style="display:inline-flex;align-items:flex-start;gap:10px;flex-wrap:wrap;{{ $stil ?? '' }}">
    <a href="https://play.google.com/store/apps/details?id=com.kulinar.app" class="gplay" rel="noopener" target="_blank" aria-label="Preuzmite Kulinar.app na Google Playu" style="display:inline-block;">
        <img src="/img/google-play-hr.png" alt="Preuzmite na Google Play" width="{{ $gpS }}" height="{{ $gpV }}" loading="lazy" style="display:block;height:auto;max-width:100%;">
    </a>
    <a href="https://apps.apple.com/hr/app/kulinar-recepti-i-popis/id6850684504" class="appstore" rel="noopener" target="_blank" aria-label="Preuzmite Kulinar.app na App Storeu" style="display:inline-block;">
        <img src="/img/app-store-hr.svg" alt="Preuzmite na App Storeu" width="{{ round($asV * 130.139 / 41) }}" height="{{ $asV }}" loading="lazy" style="display:block;height:{{ $asV }}px;width:auto;">
    </a>
</span>
@endunless
