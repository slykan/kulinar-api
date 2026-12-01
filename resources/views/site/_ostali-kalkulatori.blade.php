<div class="cta">
    <div><h3>Kulinar u džepu</h3><p>Svi kalkulatori, tablica kalorija i recepti zajednice i u aplikaciji za Android, uz spremanje omiljenih recepata.</p></div>
    <a href="https://play.google.com/store/apps/details?id=com.kulinar.app" class="btn" rel="noopener">Preuzmi aplikaciju</a>
</div>
<h2 class="sec">Ostali kalkulatori</h2>
<div class="grid">
    @foreach ($ostali as $slug => $o)
        <a href="/kalkulatori/{{ $slug }}" class="card"><div class="body"><div class="ico">{{ $o['ico'] }}</div><h3>{{ $o['naziv'] }}</h3><p>{{ $o['opis'] }}</p></div></a>
    @endforeach
</div>
