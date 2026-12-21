@extends('site.layout', ['title' => 'Moj Kulinar', 'nav' => 'moj', 'index' => false, 'oglasMjesto' => false])

@section('content')
    <div class="mk-glava">
        @if ($user->avatar)<img src="{{ $user->avatar }}" alt="" class="avatar" style="width:64px;height:64px;" referrerpolicy="no-referrer">@else<span class="avatar" style="width:64px;height:64px;font-size:1.6rem;">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>@endif
        <div style="flex:1;min-width:0;">
            <span class="eyebrow" style="margin-bottom:2px;">Moj Kulinar</span>
            <h1 class="title" style="font-size:1.9rem;margin:0;">{{ $user->name }}</h1>
        </div>
        <a href="{{ route('recept.novi') }}" class="btn">＋ Novi recept</a>
    </div>

    <div class="mk-tabovi" role="tablist">
        <a href="?tab=moji" class="{{ $tab === 'moji' ? 'on' : '' }}">Moji recepti <b>{{ $moji->count() }}</b></a>
        <a href="?tab=spremljeni" class="{{ $tab === 'spremljeni' ? 'on' : '' }}">Spremljeni <b>{{ $spremljeni->count() }}</b></a>
        <a href="?tab=popis" class="{{ $tab === 'popis' ? 'on' : '' }}">🛒 Popis za kupnju <b>{{ $popis->where('kupljeno', false)->count() }}</b></a>
        <a href="?tab=izracuni" class="{{ $tab === 'izracuni' ? 'on' : '' }}">Izračuni <b>{{ $izracuni->count() }}</b></a>
        <a href="?tab=profil" class="{{ $tab === 'profil' ? 'on' : '' }}">Profil</a>
    </div>

    @if ($tab === 'moji')
        @if ($moji->isEmpty())
            <div class="note">Još nisi objavio nijedan recept. Podijeli onaj po kojem te pamte: <a href="{{ route('recept.novi') }}" style="color:var(--o);font-weight:700;">objavi prvi recept</a>.</div>
        @else
            <div class="mk-popis">
                @foreach ($moji as $p)
                    @php($img = \App\Http\Controllers\SiteController::slika($p->image))
                    <div class="mk-red">
                        <a href="{{ route('recept', $p->slug) }}" class="mk-slika" @if ($img) style="background-image:url('{{ $img }}')" @endif>@unless ($img)🍽️@endunless</a>
                        <div style="flex:1;min-width:0;">
                            <a href="{{ route('recept', $p->slug) }}"><h3>{{ $p->title }}</h3></a>
                            <div class="meta">{{ $p->created_at?->format('d.m.Y.') }} @if ($p->servings)· {{ \App\Http\Controllers\SiteController::osobe($p->servings) }}@endif</div>
                        </div>
                        <a href="{{ route('recept.uredi', $p->id) }}" class="btn ghost mali">Uredi</a>
                    </div>
                @endforeach
            </div>
        @endif
    @elseif ($tab === 'spremljeni')
        @if ($spremljeni->isEmpty())
            <div class="note">Nemaš spremljenih recepata. Na stranici recepta odaberi „☆ Spremi” i recept će se pojaviti ovdje. <a href="/recepti" style="color:var(--o);font-weight:700;">Pogledaj recepte</a></div>
        @else
            <div class="grid">@foreach ($spremljeni as $p) @include('site._recept-card', ['p' => $p]) @endforeach</div>
        @endif
    @elseif ($tab === 'popis')
        @php($nekupljeno = $popis->where('kupljeno', false))
        @php($kupljeno = $popis->where('kupljeno', true)->sortByDesc('kupljeno_at'))
        <div class="pk" id="popisKupnje">
            <form method="post" action="{{ route('popis.dodaj') }}" class="pk-dodaj">
                @csrf
                <input type="text" name="tekst" maxlength="300" placeholder="Dodaj stavku, npr. kruh" required autocomplete="off" aria-label="Nova stavka">
                <button type="submit" class="btn">Dodaj</button>
            </form>
            @if ($popis->isEmpty())
                <div class="note">Popis je prazan. Na receptu odaberi „🛒 Dodaj u popis za kupnju” i sastojci će se pojaviti ovdje, preračunati za tvoj broj osoba. Ili gore upiši što trebaš kupiti.</div>
            @else
                @foreach ($nekupljeno->groupBy(fn ($s) => $s->recept ?: 'Ostalo')->sortBy(fn ($v, $k) => $k === 'Ostalo' ? 1 : 0) as $grupa => $stavke)
                    <h3 class="pk-grupa">@if ($stavke->first()->post)<a href="{{ route('recept', $stavke->first()->post->slug) }}">{{ $grupa }}</a>@else{{ $grupa }}@endif</h3>
                    <ul class="pk-lista">
                        @foreach ($stavke as $s)
                            <li data-id="{{ $s->id }}"><label><input type="checkbox"> <span>{{ $s->tekst }}</span></label><button type="button" class="pk-x" aria-label="Obriši stavku">×</button></li>
                        @endforeach
                    </ul>
                @endforeach
                @if ($nekupljeno->isEmpty())<p class="pk-gotovo">Sve je kupljeno 🎉</p>@endif

                <details class="pk-kupljeno" @if ($kupljeno->isEmpty()) hidden @endif>
                    <summary>Kupljeno (<span id="pkBrojKupljeno">{{ $kupljeno->count() }}</span>)</summary>
                    <ul class="pk-lista">
                        @foreach ($kupljeno as $s)
                            <li data-id="{{ $s->id }}" class="kupljeno"><label><input type="checkbox" checked> <span>{{ $s->tekst }}</span></label><button type="button" class="pk-x" aria-label="Obriši stavku">×</button></li>
                        @endforeach
                    </ul>
                </details>

                <div class="pk-akcije">
                    <button type="button" class="btn ghost mali" id="pkPodijeli">Pošalji popis</button>
                    <form method="post" action="{{ route('popis.ocisti') }}">@csrf<button type="submit" class="btn ghost mali">Očisti kupljeno</button></form>
                    <form method="post" action="{{ route('popis.ocisti') }}" onsubmit="return confirm('Obrisati cijeli popis?')">@csrf<input type="hidden" name="sve" value="1"><button type="submit" class="btn ghost mali">Obriši sve</button></form>
                </div>
            @endif
        </div>
    @elseif ($tab === 'izracuni')
        @if ($izracuni->isEmpty())
            <div class="note">Nemaš spremljenih izračuna. U bilo kojem kalkulatoru odaberi „💾 Spremi izračun” i ovdje ga možeš otvoriti kad god zatreba, npr. iduće kolinje. <a href="/kalkulatori" style="color:var(--o);font-weight:700;">Kalkulatori</a></div>
        @else
            <div class="mk-popis">
                @foreach ($izracuni as $i)
                    @php($kk = \App\Http\Controllers\SiteController::KALKULATORI[$i->slug] ?? null)
                    @continue(! $kk)
                    <div class="mk-red">
                        <a href="/kalkulatori/{{ $i->slug }}?izracun={{ $i->id }}" class="mk-slika" style="font-size:1.8rem;">{{ $kk['ico'] }}</a>
                        <div style="flex:1;min-width:0;">
                            <a href="/kalkulatori/{{ $i->slug }}?izracun={{ $i->id }}"><h3>{{ $i->naziv }}</h3></a>
                            <div class="meta">{{ $kk['naziv'] }} · {{ $i->created_at?->format('d.m.Y.') }}</div>
                        </div>
                        <a href="/kalkulatori/{{ $i->slug }}?izracun={{ $i->id }}" class="btn ghost mali">Otvori</a>
                        <form method="post" action="{{ route('izracun.obrisi', $i->id) }}" onsubmit="return confirm('Obrisati izračun?')">@csrf<button type="submit" class="btn ghost mali" aria-label="Obriši">×</button></form>
                    </div>
                @endforeach
            </div>
        @endif
    @else
        <div style="max-width:560px;">
            @include('site.racun._greske')
            <form method="post" action="{{ route('profil.spremi') }}" enctype="multipart/form-data" class="forma">
                @csrf
                <label for="name" style="margin-top:0;">Ime</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="80">
                <label for="email">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                <label for="avatar">Profilna slika</label>
                <input id="avatar" type="file" name="avatar" accept="image/*">
                <label class="kvacica" style="margin-top:18px;"><input type="hidden" name="push_obavijesti" value="0"><input type="checkbox" name="push_obavijesti" value="1" @checked(old('push_obavijesti', $user->push_obavijesti))> <span>Obavijesti na mobitelu (aplikacija za Android): kad netko ocijeni ili spremi moj recept i kad Kulinar objavi nešto novo</span></label>
                <label for="password">Nova lozinka</label>
                <input id="password" type="password" name="password" minlength="8" autocomplete="new-password">
                <div class="hint">Ostavi prazno ako ne mijenjaš lozinku.@if ($user->google_id) Prijavljuješ se Googleom, pa lozinka nije potrebna.@endif</div>
                <label for="password_confirmation">Ponovi novu lozinku</label>
                <input id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password">
                <button class="btn" type="submit">Spremi profil</button>
            </form>

            @if (str_contains((string) request()->userAgent(), 'KulinarNative') && $user->push_obavijesti)
                <form method="post" action="{{ route('push.mobile.test') }}" style="margin-top:18px;">
                    @csrf
                    <button class="btn ghost" type="submit">Pošalji probnu obavijest</button>
                </form>
            @endif
            <form method="post" action="{{ route('odjava') }}" style="margin-top:18px;">
                @csrf
                <button class="btn ghost" type="submit">Odjava</button>
            </form>

            <details class="forma" style="margin-top:28px;">
                <summary style="cursor:pointer;font-weight:800;color:#ffb0b3;">Obriši račun</summary>
                <form method="post" action="{{ route('racun.obrisi') }}">
                    @csrf
                    <p style="color:var(--muted);margin-top:12px;">Brisanjem računa trajno se brišu tvoj profil, svi recepti koje si objavio, ocjene i spremljeni recepti. To se ne može poništiti.</p>
                    <label for="potvrda">Za potvrdu upiši <b>OBRIŠI</b></label>
                    <input id="potvrda" type="text" name="potvrda" autocomplete="off" required>
                    <button class="btn opasno" type="submit">Trajno obriši račun</button>
                </form>
            </details>
        </div>
    @endif
@endsection

@push('scripts')
<style>
    .mk-glava { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; margin-bottom: 22px; }
    .mk-glava h1.title { overflow-wrap: anywhere; }
    /* mobitel: „Novi recept“ u svom retku ispod imena, preko cijele širine */
    @media (max-width: 600px) { .mk-glava { gap: 12px 14px; } .mk-glava h1.title { font-size: 1.5rem !important; } .mk-glava > .btn { flex: 1 0 100%; justify-content: center; } }
    .mk-tabovi { display: flex; gap: 6px; border-bottom: 1px solid var(--line); margin-bottom: 24px; overflow-x: auto; }
    .mk-tabovi a { padding: 10px 14px; font-weight: 700; color: var(--muted); border-bottom: 2px solid transparent; white-space: nowrap; }
    .mk-tabovi a.on { color: var(--text); border-color: var(--o); }
    .mk-tabovi b { color: var(--dim); font-weight: 700; margin-left: 4px; }
    .mk-popis { display: flex; flex-direction: column; gap: 10px; }
    .mk-red { display: flex; align-items: center; gap: 14px; background: var(--card); border: 1px solid var(--line); border-radius: 14px; padding: 10px; }
    .mk-red h3 { font-size: 1.05rem; font-weight: 800; line-height: 1.3; }
    .mk-slika { width: 72px; height: 72px; border-radius: 10px; background: var(--card2) center/cover no-repeat; flex: none; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; }
    /* popis za kupnju */
    .pk { max-width: 640px; }
    .pk-dodaj { display: flex; gap: 8px; margin-bottom: 18px; }
    .pk-dodaj input { flex: 1; min-width: 0; height: 46px; padding: 0 14px; background: var(--card); color: var(--text); border: 1px solid var(--line); border-radius: 12px; font-size: 1rem; }
    .pk-grupa { font-size: .95rem; color: var(--dim); margin: 18px 0 6px; }
    .pk-grupa a:hover { color: var(--o); }
    .pk-lista { list-style: none; margin: 0; padding: 0; }
    .pk-lista li { display: flex; align-items: center; gap: 8px; border-bottom: 1px solid var(--line); transition: opacity .4s, max-height .4s; max-height: 120px; overflow: hidden; }
    .pk-lista label { flex: 1; display: flex; align-items: center; gap: 12px; padding: 12px 2px; cursor: pointer; font-size: 1.02rem; }
    .pk-lista input[type=checkbox] { width: 22px; height: 22px; accent-color: var(--o); flex-shrink: 0; }
    .pk-lista li.kupljeno span { text-decoration: line-through; color: var(--muted); }
    .pk-lista li.odlazi { opacity: 0; max-height: 0; }
    .pk-x { background: none; border: 0; color: var(--muted); font-size: 1.4rem; width: 36px; height: 36px; cursor: pointer; border-radius: 8px; }
    .pk-x:hover { color: var(--o); }
    .pk-kupljeno { margin-top: 22px; }
    .pk-kupljeno summary { cursor: pointer; color: var(--dim); font-weight: 700; padding: 6px 0; }
    .pk-akcije { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 22px; }
    .pk-akcije form { margin: 0; }
    .pk-gotovo { color: var(--dim); margin: 14px 0; }
</style>
<script>
(function () {
    var pk = document.getElementById('popisKupnje');
    if (!pk) return;
    var csrf = document.querySelector('meta[name=csrf-token]').content;
    function posalji(url, podaci) {
        var fd = new FormData(); fd.append('_token', csrf);
        Object.keys(podaci || {}).forEach(function (k) { fd.append(k, podaci[k]); });
        return fetch(url, { method: 'POST', body: fd, headers: { Accept: 'application/json' }, credentials: 'same-origin' });
    }
    var kupljenoBox = pk.querySelector('.pk-kupljeno'), kupljenoLista = kupljenoBox && kupljenoBox.querySelector('ul');
    function brojKupljeno() {
        if (!kupljenoBox) return;
        var n = kupljenoLista.children.length;
        document.getElementById('pkBrojKupljeno').textContent = n; kupljenoBox.hidden = n === 0;
    }
    var timeri = {};
    pk.addEventListener('change', function (e) {
        var cb = e.target; if (cb.type !== 'checkbox') return;
        var li = cb.closest('li'), id = li.dataset.id, ok = cb.checked;
        li.classList.toggle('kupljeno', ok);
        var zahtjev = posalji('/popis/' + id + '/oznaci', { kupljeno: ok ? 1 : 0 });
        // vraćena stavka (iz „Kupljeno”) ide natrag u svoju grupu: najjednostavnije ponovno učitati
        if (!ok && li.closest('.pk-kupljeno')) { zahtjev.then(function () { location.reload(); }); return; }
        clearTimeout(timeri[id]);
        // kvačica: stavka se prekriži pa nakon 2,5 s prelazi u „Kupljeno” (do tad se može odznačiti)
        timeri[id] = setTimeout(function () {
            if (!cb.checked) return;
            li.classList.add('odlazi');
            setTimeout(function () {
                li.classList.remove('odlazi');
                kupljenoLista.prepend(li);
                pk.querySelectorAll('.pk-grupa').forEach(function (h) {
                    var ul = h.nextElementSibling; if (ul && !ul.children.length) { h.remove(); ul.remove(); }
                });
                brojKupljeno();
            }, 400);
        }, 2500);
    });
    pk.addEventListener('click', function (e) {
        var x = e.target.closest('.pk-x'); if (!x) return;
        var li = x.closest('li');
        posalji('/popis/' + li.dataset.id + '/obrisi');
        li.classList.add('odlazi'); setTimeout(function () { li.remove(); brojKupljeno(); }, 400);
    });
    var dijeli = document.getElementById('pkPodijeli');
    if (dijeli) dijeli.addEventListener('click', function () {
        var t = 'Popis za kupnju (Kulinar.app)\n';
        pk.querySelectorAll('.pk-grupa').forEach(function (h) {
            var ul = h.nextElementSibling, redovi = [];
            ul.querySelectorAll('li:not(.kupljeno) span').forEach(function (s) { redovi.push('☐ ' + s.textContent.trim()); });
            if (redovi.length) t += '\n' + h.textContent.trim() + '\n' + redovi.join('\n') + '\n';
        });
        if (navigator.share) { navigator.share({ text: t }).catch(function () {}); }
        else if (navigator.clipboard) { navigator.clipboard.writeText(t).then(function () { alert('Popis je kopiran. Zalijepi ga u WhatsApp ili Viber.'); }); }
        else { location.href = 'https://wa.me/?text=' + encodeURIComponent(t); }
    });
})();
</script>
@endpush
