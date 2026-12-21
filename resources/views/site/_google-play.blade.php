{{-- Službena oznaka „Preuzmite na Google Play”; u samoj aplikaciji se ne prikazuje --}}
@unless (str_contains((string) request()->userAgent(), 'KulinarNative'))
<a href="https://play.google.com/store/apps/details?id=com.kulinar.app" class="gplay noprint" rel="noopener" target="_blank" aria-label="Preuzmite Kulinar.app na Google Playu" style="{{ $stil ?? '' }}">
    <img src="/img/google-play-hr.png" alt="Preuzmite na Google Play" width="{{ $sirina ?? 162 }}" height="{{ round(($sirina ?? 162) * 250 / 646) }}" loading="lazy" style="display:block;height:auto;max-width:100%;">
</a>
@endunless
