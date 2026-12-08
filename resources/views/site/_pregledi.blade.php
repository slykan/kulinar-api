{{-- Brojač otvaranja (recept, kalkulator): oko + broj --}}
@if (($pregleda ?? 0) > 0)
<span class="pregledi" title="Koliko je puta otvoreno"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>{{ \App\Support\Pregledi::tekst($pregleda) }}</span>
@endif
