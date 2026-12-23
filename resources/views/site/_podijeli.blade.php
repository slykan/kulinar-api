{{--
    Gumb „Podijeli”: na mobitelu otvara izbornik sustava (navigator.share), inače mali izbornik
    WhatsApp / Viber / Facebook / Kopiraj link. Naslov, opis i slika u pregledu linka dolaze iz og: oznaka stranice.
    @include('site._podijeli', ['naslov' => ..., 'tekst' => ..., 'veliki' => true])
--}}
@php
    $pUrl = $url ?? url()->current();
    $pNaslov = $naslov ?? 'Kulinar.app';
    $pTekst = $tekst ?? '';
    $pPoruka = trim($pNaslov.' '.$pUrl);
@endphp
<div class="podijeli noprint" data-podijeli data-url="{{ $pUrl }}" data-naslov="{{ $pNaslov }}" data-tekst="{{ $pTekst }}">
    <button type="button" class="{{ ($veliki ?? false) ? 'btn' : 'podijeli-ikona' }}" data-podijeli-gumb aria-haspopup="true" aria-expanded="false" aria-label="Podijeli" title="Podijeli">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4"/></svg>
        @if ($veliki ?? false) Podijeli @endif
    </button>
    <div class="podijeli-izbor" data-podijeli-izbor hidden>
        <a href="https://wa.me/?text={{ rawurlencode($pPoruka) }}" target="_blank" rel="noopener">WhatsApp</a>
        <a href="viber://forward?text={{ rawurlencode($pPoruka) }}">Viber</a>
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($pUrl) }}" target="_blank" rel="noopener">Facebook</a>
        <button type="button" data-podijeli-kopiraj>Kopiraj link</button>
    </div>
</div>
@once
@push('scripts')
<script>
document.addEventListener('click', async (e) => {
    const gumb = e.target.closest('[data-podijeli-gumb]');
    document.querySelectorAll('[data-podijeli-izbor]').forEach(m => { if (!gumb || !m.parentElement.contains(gumb)) m.hidden = true; });
    if (gumb) {
        const o = gumb.closest('[data-podijeli]');
        const podaci = { title: o.dataset.naslov, text: o.dataset.tekst, url: o.dataset.url };
        if (navigator.share && matchMedia('(pointer: coarse)').matches) {
            try { await navigator.share(podaci); return; } catch (err) { if (err && err.name === 'AbortError') return; }
        }
        const m = o.querySelector('[data-podijeli-izbor]');
        m.hidden = !m.hidden;
        gumb.setAttribute('aria-expanded', String(!m.hidden));
        return;
    }
    const kop = e.target.closest('[data-podijeli-kopiraj]');
    if (kop) {
        const url = kop.closest('[data-podijeli]').dataset.url;
        try { await navigator.clipboard.writeText(url); } catch (err) { prompt('Kopiraj link:', url); return; }
        kop.textContent = 'Link kopiran ✓';
        setTimeout(() => { kop.textContent = 'Kopiraj link'; }, 2000);
    }
});
</script>
@endpush
@endonce
