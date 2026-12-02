{{-- Naslov kalkulatora s gumbom Podijeli desno i prosječnom ocjenom ispod --}}
<div class="naslov-red">
    <h1 class="title">{{ $h1 }}</h1>
    @include('site._podijeli', ['naslov' => $k['naziv'].' — Kulinar.app', 'tekst' => $k['opis']])
</div>
@if (($ocjene['broj'] ?? 0) > 0)
    <p class="ocjena-sazetak"><a href="#ocjena"><span class="stars">★ {{ number_format($ocjene['prosjek'], 1, ',', '') }}</span> ({{ $ocjene['broj'] }} {{ in_array($ocjene['broj'] % 10, [2, 3, 4]) && ! in_array($ocjene['broj'] % 100, [12, 13, 14]) ? 'ocjene' : 'ocjena' }})</a></p>
@endif
