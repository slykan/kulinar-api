{{-- Brojač otvaranja (recept, kalkulator): oko + broj; $kratko = samo broj (kartice u popisima) --}}
@if (($pregleda ?? 0) > 0)
<span class="pregledi" title="{{ \App\Support\Pregledi::tekst($pregleda) }}"><svg width="{{ ($kratko ?? false) ? 14 : 16 }}" height="{{ ($kratko ?? false) ? 14 : 16 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>{{ ($kratko ?? false) ? number_format($pregleda, 0, ',', '.') : \App\Support\Pregledi::tekst($pregleda) }}</span>
@endif
