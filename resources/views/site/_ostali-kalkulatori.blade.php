@isset($slug)
{{-- ocjena kalkulatora (kao kod recepata, uz prijavu) i dijeljenje --}}
<div class="dno-dijeljenje noprint" id="ocjena">
    <div>
        @auth
            <h3>{{ $ocjene['moja'] ? 'Tvoja ocjena' : 'Je li ti kalkulator pomogao? Ocijeni ga' }}</h3>
            <form method="post" action="{{ route('kalkulator.ocijeni', $slug) }}" class="zvjezdice">
                @csrf
                @for ($i = 1; $i <= 5; $i++)
                    <button type="submit" name="ocjena" value="{{ $i }}" class="{{ ($ocjene['moja'] ?? 0) >= $i ? 'on' : '' }}" aria-label="Ocjena {{ $i }}">★</button>
                @endfor
            </form>
        @else
            <h3>Je li ti kalkulator pomogao?</h3>
            <p><a href="{{ route('prijava', ['dalje' => '/kalkulatori/'.$slug.'#ocjena']) }}" style="color:var(--o);font-weight:700;">Prijavi se</a> i ocijeni ga, ili ga pošalji nekome kome će trebati.</p>
        @endauth
        @if ($ocjene['broj'] > 0)<p style="margin-top:6px;"><span class="stars">★ {{ number_format($ocjene['prosjek'], 1, ',', '') }}</span> · prosjek {{ $ocjene['broj'] }} {{ in_array($ocjene['broj'] % 10, [2, 3, 4]) && ! in_array($ocjene['broj'] % 100, [12, 13, 14]) ? 'ocjene' : 'ocjena' }}</p>@endif
    </div>
    @include('site._podijeli', ['naslov' => $k['naziv'].' — Kulinar.app', 'tekst' => $k['opis'], 'veliki' => true])
</div>
@endisset

<div class="cta">
    <div><h3>Kulinar u džepu</h3><p>Svi kalkulatori, tablica kalorija i recepti zajednice i u aplikaciji za Android, uz spremanje omiljenih recepata.</p></div>
    <a href="https://play.google.com/store/apps/details?id=com.kulinar.app" class="btn" rel="noopener">Preuzmi aplikaciju</a>
</div>
<h2 class="sec">Ostali kalkulatori</h2>
<div class="grid">
    @foreach ($ostali as $slug => $o)
        <a href="/kalkulatori/{{ $slug }}" class="card"><div class="body"><div class="ico">{{ $o['ico'] }}</div><h3>{{ $o['naziv'] }}</h3><p>{{ $o['opis'] }}</p>@if (($n = \App\Support\Pregledi::broj('kalkulator', $slug)) >= 0)<div class="meta" style="margin-top:auto;padding-top:8px;">@include('site._pregledi', ['pregleda' => $n, 'kratko' => true])</div>@endif</div></a>
    @endforeach
</div>
