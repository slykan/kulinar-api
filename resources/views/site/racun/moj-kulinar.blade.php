@extends('site.layout', ['title' => 'Moj Kulinar', 'nav' => 'moj', 'index' => false, 'oglasMjesto' => false])

@section('content')
    {{-- u aplikaciji: Popis i Profil su tabovi donje trake, pa nema velikog zaglavlja (+ za novi recept je gore desno) --}}
    @php($uAplikaciji = \App\Support\Aplikacija::da())
    @if ($uAplikaciji && $tab === 'popis')
    <h1 class="title" style="font-size:1.6rem;margin:0 0 16px;">🛒 Popis za kupnju</h1>
    @else
    @unless ($uAplikaciji)
    <div class="mk-glava">
        @if ($user->avatar)<img src="{{ $user->avatar }}" alt="" class="avatar" style="width:64px;height:64px;" referrerpolicy="no-referrer">@else<span class="avatar" style="width:64px;height:64px;font-size:1.6rem;">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>@endif
        <div style="flex:1;min-width:0;">
            <span class="eyebrow" style="margin-bottom:2px;">Moj Kulinar</span>
            <h1 class="title" style="font-size:1.9rem;margin:0;">{{ $user->name }}</h1>
        </div>
        <a href="{{ route('recept.novi') }}" class="btn">＋ Novi recept</a>
    </div>
    @endunless

    <div class="mk-tabovi" role="tablist">
        @if ($uAplikaciji)<a href="?tab=profil" class="{{ $tab === 'profil' ? 'on' : '' }}">Profil</a>@endif
        <a href="?tab=moji" class="{{ $tab === 'moji' ? 'on' : '' }}">Moji recepti <b>{{ $moji->count() }}</b></a>
        <a href="?tab=spremljeni" class="{{ $tab === 'spremljeni' ? 'on' : '' }}">Spremljeni <b>{{ $spremljeni->count() }}</b></a>
        @unless ($uAplikaciji)<a href="?tab=popis" class="{{ $tab === 'popis' ? 'on' : '' }}">🛒 Popis za kupnju</a>@endunless
        <a href="?tab=izracuni" class="{{ $tab === 'izracuni' ? 'on' : '' }}">Izračuni <b>{{ $izracuni->count() }}</b></a>
        @unless ($uAplikaciji)<a href="?tab=profil" class="{{ $tab === 'profil' ? 'on' : '' }}">Profil</a>@endunless
    </div>
    @endif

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
        @php($mojPopis = $aktivniPopis->user_id === $user->id)
        @php($dijeljen = $clanovi->isNotEmpty() || ! $mojPopis)
        @include('site.racun._greske')
        <div class="pk" id="popisKupnje" data-popis="{{ $aktivniPopis->id }}">
            <div class="pk-glava">
                <select class="pk-odabir" onchange="location.href='?tab=popis&popis=' + this.value" aria-label="Odaberi popis">
                    @foreach ($popisi as $pp)
                        <option value="{{ $pp->id }}" @selected($pp->id === $aktivniPopis->id)>{{ $pp->naziv }}@if ($pp->user_id !== $user->id) · {{ $pp->vlasnik?->name }}@endif</option>
                    @endforeach
                </select>
                <button type="button" class="btn ghost mali" data-otvori="pkNovi">＋ Novi popis</button>
                <button type="button" class="btn ghost mali" data-otvori="pkDijeli">👥 Podijeli</button>
                <button type="button" class="btn ghost mali" data-otvori="pkUredi" aria-label="Postavke popisa">⚙</button>
            </div>
            @if ($dijeljen)
                <p class="pk-clanovi">👥 Zajednički popis: {{ collect([$aktivniPopis->vlasnik?->name])->merge($clanovi->map(fn ($c) => $c->user?->name ?? $c->email.' (pozvan)'))->filter()->join(', ') }}</p>
            @endif

            <form id="pkNovi" hidden class="pk-panel" method="post" action="{{ route('popis.novi') }}">
                @csrf
                <label for="pkNoviNaziv">Naziv novog popisa</label>
                <div class="pk-red"><input id="pkNoviNaziv" type="text" name="naziv" maxlength="80" placeholder="npr. Drogerija, Kolinje, Vikendica" required><button class="btn">Napravi</button></div>
            </form>
            <div id="pkDijeli" hidden class="pk-panel">
                @if ($mojPopis)
                    <p>Upiši e-mail osobe s kojom dijeliš popis „{{ $aktivniPopis->naziv }}”. Oboje ćete vidjeti iste stavke, oboje možete dodavati i kvačiti, a drugi odmah dobije obavijest na mobitel.</p>
                    <form method="post" action="{{ route('popis.podijeli', $aktivniPopis->id) }}" class="pk-red">
                        @csrf
                        <input type="email" name="email" maxlength="190" placeholder="e-mail, npr. ivana@gmail.com" required autocomplete="email">
                        <button class="btn">Podijeli</button>
                    </form>
                    @foreach ($clanovi as $c)
                        <div class="pk-clan">
                            <div><strong>{{ $c->user?->name ?? $c->email }}</strong><small>{{ $c->user ? $c->email : 'poziv poslan, čeka registraciju' }}</small></div>
                            <form method="post" action="{{ route('popis.makni', [$aktivniPopis->id, $c->id]) }}" onsubmit="return confirm('Maknuti dijeljenje s {{ $c->email }}?')">@csrf<button class="btn ghost mali">Makni</button></form>
                        </div>
                    @endforeach
                @else
                    <p>Popis „{{ $aktivniPopis->naziv }}” s tobom dijeli {{ $aktivniPopis->vlasnik?->name }}. Možeš dodavati i kvačiti stavke, a samo vlasnik mijenja s kim je popis podijeljen.</p>
                    <form method="post" action="{{ route('popis.brisi', $aktivniPopis->id) }}" onsubmit="return confirm('Napustiti popis? Više ga nećeš vidjeti.')">@csrf<button class="btn ghost mali">Napusti popis</button></form>
                @endif
            </div>
            <div id="pkUredi" hidden class="pk-panel">
                <form method="post" action="{{ route('popis.preimenuj', $aktivniPopis->id) }}">
                    @csrf
                    <label for="pkNaziv">Naziv popisa</label>
                    <div class="pk-red"><input id="pkNaziv" type="text" name="naziv" maxlength="80" value="{{ $aktivniPopis->naziv }}" required><button class="btn">Spremi</button></div>
                </form>
                @if ($mojPopis)
                    <form method="post" action="{{ route('popis.brisi', $aktivniPopis->id) }}" onsubmit="return confirm('Obrisati popis „{{ $aktivniPopis->naziv }}” i sve stavke na njemu?')" style="margin-top:12px;">@csrf<button class="btn ghost mali">Obriši popis</button></form>
                @endif
            </div>

            <form method="post" action="{{ route('popis.dodaj') }}" class="pk-dodaj" id="dodaj">
                @csrf
                <input type="hidden" name="popis" value="{{ $aktivniPopis->id }}">
                <input type="hidden" name="rok_datum" value="">
                <input type="hidden" name="rok_vrijeme" value="">
                <div class="pk-unos">
                    <input type="text" name="tekst" maxlength="300" placeholder="Dodaj stavku, npr. kruh" required autocomplete="off" aria-label="Nova stavka">
                    <button type="button" class="pk-sat" id="pkSat" aria-label="Zakaži: datum i sat (po želji)" title="Zakaži: datum i sat (po želji)">🕒</button>
                </div>
                <button type="submit" class="btn">Dodaj</button>
            </form>
            <p class="pk-novi-rok" id="pkNoviRok" hidden>🕒 <span></span> <button type="button" aria-label="Ukloni termin">×</button></p>
            <dialog class="pk-rok-dijalog" id="pkRokDijalog" aria-labelledby="pkRokNaslov">
                <form method="dialog">
                    <h3 id="pkRokNaslov">🕒 Zakaži</h3>
                    <div class="pk-rok-brzo">
                        <button type="button" data-dana="0">Danas</button><button type="button" data-dana="1">Sutra</button><button type="button" data-dana="7">Za tjedan</button>
                    </div>
                    <label for="pkRokDatum">Datum</label>
                    <div class="pk-rok-polje"><span id="pkRokHr">Odaberi datum</span> 📅<input type="date" id="pkRokDatum" aria-label="Datum"></div>
                    <label for="pkRokSatH">Sat (po želji)</label>
                    <div class="pk-rok-sat">
                        <select id="pkRokSatH" aria-label="Sat"><option value="">--</option>@for ($h = 0; $h < 24; $h++)<option>{{ sprintf('%02d', $h) }}</option>@endfor</select>
                        <b>:</b>
                        <select id="pkRokSatM" aria-label="Minute">@for ($m = 0; $m < 60; $m += 5)<option>{{ sprintf('%02d', $m) }}</option>@endfor</select>
                    </div>
                    <input type="hidden" id="pkRokSat">
                    <p class="pk-rok-info">🔔 Uz sat stiže podsjetnik 30 min prije, a ujutro u 7:30 pregled svega zakazanog za taj dan. Na zajedničkom popisu dobiju ga svi.</p>
                    <div class="pk-rok-gumbi">
                        <button type="button" class="btn ghost mali" id="pkRokMakni">Ukloni termin</button>
                        <button type="button" class="btn ghost mali" value="odustani" id="pkRokOdustani">Odustani</button>
                        <button type="button" class="btn mali" id="pkRokSpremi">Spremi</button>
                    </div>
                </form>
            </dialog>
            @if ($popis->isEmpty())
                <div class="note">Popis je prazan. Na receptu odaberi „🛒 Dodaj u popis za kupnju” i sastojci će se pojaviti ovdje, preračunati za tvoj broj osoba. Ili gore upiši što trebaš kupiti.</div>
            @else
                @foreach ($nekupljeno->groupBy(fn ($s) => $s->recept ?: 'Ostalo')->sortBy(fn ($v, $k) => $k === 'Ostalo' ? 1 : 0) as $grupa => $stavke)
                    <h3 class="pk-grupa">@if ($stavke->first()->post)<a href="{{ route('recept', $stavke->first()->post->slug) }}">{{ $grupa }}</a>@else{{ $grupa }}@endif</h3>
                    <ul class="pk-lista">
                        @foreach ($stavke as $s)
                            @php($rok = $s->rok())
                            <li data-id="{{ $s->id }}" data-rok-datum="{{ $s->rok_datum?->format('Y-m-d') }}" data-rok-sat="{{ $s->sat() }}"><label><input type="checkbox"> <span class="pk-t">{{ $s->tekst }}@if ($rok)<button type="button" class="pk-rok-oz {{ $rok['stanje'] }}" aria-label="Promijeni termin">📅 {{ $rok['tekst'] }}</button>@endif</span>@if ($dijeljen && $s->user_id !== $user->id)<small class="pk-tko">{{ strtok((string) $s->dodao?->name, ' ') }}</small>@endif</label><button type="button" class="pk-x" aria-label="Obriši stavku">×</button></li>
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
                    <button type="button" class="btn ghost mali" id="pkPodijeli">Pošalji kao poruku</button>
                    <form method="post" action="{{ route('popis.ocisti') }}">@csrf<input type="hidden" name="popis" value="{{ $aktivniPopis->id }}"><button type="submit" class="btn ghost mali">Očisti kupljeno</button></form>
                    <form method="post" action="{{ route('popis.ocisti') }}" onsubmit="return confirm('Obrisati sve stavke s popisa?')">@csrf<input type="hidden" name="popis" value="{{ $aktivniPopis->id }}"><input type="hidden" name="sve" value="1"><button type="submit" class="btn ghost mali">Obriši sve stavke</button></form>
                </div>
            @endif
            @if (! \App\Support\Aplikacija::da())
                <p class="pk-savjet">📱 U aplikaciji Kulinar za Android popis možeš staviti i kao widget na početni zaslon.</p>
            @elseif (\App\Support\Aplikacija::android())
                <p class="pk-savjet">📱 Popis možeš staviti na početni zaslon: dugo pritisni prazno mjesto na početnom zaslonu → Widgeti → Kulinar.</p>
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
                @include('site._slika-odabir', ['id' => 'avatar', 'name' => 'avatar', 'gumb' => 'Odaberi profilnu sliku'])
                <label class="kvacica" style="margin-top:18px;"><input type="hidden" name="push_obavijesti" value="0"><input type="checkbox" name="push_obavijesti" value="1" @checked(old('push_obavijesti', $user->push_obavijesti))> <span>Obavijesti na mobitelu (u aplikaciji Kulinar): kad netko ocijeni ili spremi moj recept i kad Kulinar objavi nešto novo</span></label>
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
            @php($blokirani = $user->blokirani()->orderBy('name')->get(['users.id', 'users.name']))
            @if ($blokirani->isNotEmpty())
                <div class="forma" style="margin-top:24px;">
                    <h3 style="margin:0 0 8px;">Blokirani kuhari</h3>
                    <p class="hint" style="margin:0 0 10px;">Njihove recepte ne vidiš u popisima recepata.</p>
                    @foreach ($blokirani as $b)
                        <form method="post" action="{{ route('kuhar.blokiraj', $b->id) }}" style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin:6px 0;">
                            @csrf
                            <input type="hidden" name="na_profil" value="1">
                            <span>{{ $b->name }}</span>
                            <button type="submit" class="btn ghost mali">Odblokiraj</button>
                        </form>
                    @endforeach
                </div>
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
    .pk-glava { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin-bottom: 10px; }
    .pk-odabir { flex: 1 1 200px; min-width: 0; height: 44px; padding: 0 12px; background: var(--card); color: var(--text); border: 1px solid var(--line); border-radius: 12px; font-size: 1.05rem; font-weight: 700; }
    .pk-clanovi { color: var(--dim); font-size: .92rem; margin: 0 0 12px; }
    .pk-panel { background: var(--card); border: 1px solid var(--line); border-radius: 14px; padding: 16px; margin-bottom: 16px; }
    .pk-panel p { color: var(--dim); margin: 0 0 12px; font-size: .95rem; }
    .pk-panel label { display: block; font-weight: 700; margin-bottom: 6px; }
    .pk-red { display: flex; gap: 8px; }
    .pk-red input { flex: 1; min-width: 0; height: 44px; padding: 0 12px; background: var(--bg, #121212); color: var(--text); border: 1px solid var(--line); border-radius: 11px; font-size: 1rem; }
    .pk-clan { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 0; border-top: 1px solid var(--line); }
    .pk-clan small { display: block; color: var(--muted); font-size: .82rem; }
    .pk-clan form { margin: 0; }
    .pk-tko { margin-left: auto; color: var(--muted); font-size: .78rem; font-weight: 600; }
    .pk-savjet { color: var(--muted); font-size: .88rem; margin-top: 26px; }
    .pk-unos { flex: 1; min-width: 0; position: relative; display: flex; }
    .pk-dodaj .pk-unos input { padding-right: 48px; }
    .pk-sat { position: absolute; right: 4px; top: 50%; transform: translateY(-50%); width: 40px; height: 38px; border: 0; background: none; font-size: 1.15rem; cursor: pointer; border-radius: 9px; opacity: .75; }
    .pk-sat:hover, .pk-sat.ima { opacity: 1; background: var(--card2); }
    .pk-novi-rok { margin: -10px 0 16px; color: var(--o); font-size: .92rem; font-weight: 700; }
    .pk-novi-rok button { background: none; border: 0; color: var(--muted); font-size: 1.1rem; cursor: pointer; }
    .pk-t { display: flex; flex-direction: column; gap: 2px; }
    .pk-rok-oz { align-self: flex-start; background: none; border: 0; padding: 0; font: inherit; font-size: .84rem; font-weight: 600; color: var(--dim); cursor: pointer; text-decoration: none; }
    .pk-rok-oz.kasni { color: #ff6b6b; }
    .pk-rok-oz.danas { color: #5fd38d; }
    .pk-rok-dijalog { margin: auto; background: var(--card); color: var(--text); border: 1px solid var(--line); border-radius: 16px; padding: 18px; width: min(92vw, 360px); }
    .pk-rok-dijalog::backdrop { background: rgba(0,0,0,.55); }
    .pk-rok-dijalog h3 { margin: 0 0 12px; font-size: 1.1rem; }
    .pk-rok-dijalog label { display: block; font-weight: 700; margin: 12px 0 0; font-size: .95rem; }
    .pk-rok-polje, .pk-rok-sat select { height: 46px; margin-top: 6px; background: var(--bg, #121212); color: var(--text); border: 1px solid var(--line); border-radius: 11px; font-size: 1.05rem; }
    .pk-rok-polje { position: relative; display: flex; align-items: center; justify-content: space-between; padding: 0 12px; font-weight: 700; }
    .pk-rok-polje input { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; color-scheme: dark; }
    .pk-rok-sat { display: flex; align-items: center; gap: 8px; }
    .pk-rok-sat select { flex: 1; padding: 0 10px; font-weight: 700; color-scheme: dark; }
    .pk-rok-brzo { display: flex; gap: 6px; flex-wrap: wrap; }
    .pk-rok-brzo button { background: var(--card2); color: var(--text); border: 1px solid var(--line); border-radius: 999px; padding: 6px 12px; cursor: pointer; font: inherit; font-size: .9rem; }
    .pk-rok-info { color: var(--muted); font-size: .84rem; margin: 12px 0 0; }
    .pk-rok-gumbi { display: flex; gap: 8px; justify-content: flex-end; flex-wrap: wrap; margin-top: 18px; }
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
    // rok stavke: 🕒 u polju za unos (nova stavka) ili klik na rok postojeće stavke
    var dlg = document.getElementById('pkRokDijalog'), dDatum = document.getElementById('pkRokDatum'), dSat = document.getElementById('pkRokSat'), dHr = document.getElementById('pkRokHr');
    var forma = pk.querySelector('.pk-dodaj'), satGumb = document.getElementById('pkSat'), noviRok = document.getElementById('pkNoviRok');
    var dani = ['ned', 'pon', 'uto', 'sri', 'čet', 'pet', 'sub'], zaStavku = null;
    function dvije(n) { return (n < 10 ? '0' : '') + n; }
    function isoDan(d) { return d.getFullYear() + '-' + dvije(d.getMonth() + 1) + '-' + dvije(d.getDate()); }
    function rokTekst(datum, sat) {
        if (!datum) return '';
        var p = datum.split('-'), d = new Date(+p[0], +p[1] - 1, +p[2]), danas = new Date(); danas.setHours(0, 0, 0, 0);
        var r = Math.round((d - danas) / 864e5);
        var t = r === 0 ? 'Danas' : r === 1 ? 'Sutra' : r === -1 ? 'Jučer'
            : dani[d.getDay()] + ', ' + p[2] + '.' + p[1] + '.' + (d.getFullYear() !== danas.getFullYear() ? p[0] + '.' : '');
        return t + (sat ? ' ' + sat : '');
    }
    var satH = document.getElementById('pkRokSatH'), satM = document.getElementById('pkRokSatM');
    function hrDatum() { var v = dDatum.value; dHr.textContent = v ? v.split('-').reverse().join('.') + '.' : 'Odaberi datum'; }
    dDatum.addEventListener('input', hrDatum); dDatum.addEventListener('change', hrDatum);
    dDatum.addEventListener('click', function () { try { dDatum.showPicker(); } catch (e) {} });
    function procitajSat() { dSat.value = satH.value ? satH.value + ':' + satM.value : ''; }
    function postaviSat(v) { var p = (v || '').split(':'); satH.value = v ? p[0] : ''; satM.value = v ? dvije(Math.floor(+p[1] / 5) * 5) : '00'; procitajSat(); }
    satH.addEventListener('change', procitajSat); satM.addEventListener('change', function () { if (!satH.value) satH.value = '09'; procitajSat(); });
    function otvoriRok(datum, sat, stavka) {
        zaStavku = stavka; dDatum.value = datum || ''; postaviSat(sat); hrDatum();
        if (dlg.showModal) dlg.showModal(); else dlg.setAttribute('open', '');
            }
    function zatvoriRok() { if (dlg.close) dlg.close(); else dlg.removeAttribute('open'); }
    dlg.querySelectorAll('[data-dana]').forEach(function (b) {
        b.addEventListener('click', function () { var d = new Date(); d.setDate(d.getDate() + +b.dataset.dana); dDatum.value = isoDan(d); hrDatum(); });
    });
    function postaviNovi(datum, sat) {
        forma.rok_datum.value = datum; forma.rok_vrijeme.value = datum ? sat : '';
        satGumb.classList.toggle('ima', !!datum);
        noviRok.hidden = !datum; noviRok.querySelector('span').textContent = rokTekst(datum, sat);
    }
    function spremiRok(datum, sat) {
        if (!zaStavku) { postaviNovi(datum, sat); zatvoriRok(); forma.tekst.focus(); return; }
        posalji('/popis/' + zaStavku.dataset.id + '/rok', { rok_datum: datum, rok_vrijeme: datum ? sat : '' })
            .then(function (r) { return r.ok ? location.reload() : alert('Termin nije spremljen. Pokušaj ponovno.'); });
        zatvoriRok();
    }
    document.getElementById('pkRokSpremi').addEventListener('click', function () {
        if (!dDatum.value && dSat.value) { var d = new Date(); dDatum.value = isoDan(d); }
        spremiRok(dDatum.value, dSat.value);
    });
    document.getElementById('pkRokMakni').addEventListener('click', function () { spremiRok('', ''); });
    document.getElementById('pkRokOdustani').addEventListener('click', zatvoriRok);
    satGumb.addEventListener('click', function () { otvoriRok(forma.rok_datum.value, forma.rok_vrijeme.value, null); });
    noviRok.querySelector('button').addEventListener('click', function () { postaviNovi('', ''); });
    pk.addEventListener('click', function (e) {
        var oz = e.target.closest('.pk-rok-oz'); if (!oz) return;
        e.preventDefault(); e.stopPropagation();
        var li = oz.closest('li'); otvoriRok(li.dataset.rokDatum, li.dataset.rokSat, li);
    }, true);
    // ＋ iz widgeta / nakon dodavanja: odmah u polje za novu stavku
    if (location.hash === '#dodaj') { var nova = pk.querySelector('.pk-dodaj input[name=tekst]'); if (nova) { nova.focus(); nova.scrollIntoView({ block: 'center' }); } }
    // paneli Novi popis / Podijeli / Postavke (jedan otvoren)
    pk.querySelectorAll('[data-otvori]').forEach(function (b) {
        b.addEventListener('click', function () {
            var cilj = document.getElementById(b.dataset.otvori), bio = !cilj.hidden;
            pk.querySelectorAll('.pk-panel').forEach(function (p) { p.hidden = true; });
            cilj.hidden = bio; if (!bio) { var i = cilj.querySelector('input:not([type=hidden])'); if (i) i.focus(); }
        });
    });
    var dijeli = document.getElementById('pkPodijeli');
    if (dijeli) dijeli.addEventListener('click', function () {
        var t = 'Popis za kupnju (Kulinar.app)\n';
        pk.querySelectorAll('.pk-grupa').forEach(function (h) {
            var ul = h.nextElementSibling, redovi = [];
            ul.querySelectorAll('li:not(.kupljeno)').forEach(function (li) { var t = li.querySelector('.pk-t'), oz = t.querySelector('.pk-rok-oz'); redovi.push('☐ ' + t.firstChild.textContent.trim() + (oz ? ' (' + oz.textContent.replace('📅', '').trim() + ')' : '')); });
            if (redovi.length) t += '\n' + h.textContent.trim() + '\n' + redovi.join('\n') + '\n';
        });
        if (navigator.share) { navigator.share({ text: t }).catch(function () {}); }
        else if (navigator.clipboard) { navigator.clipboard.writeText(t).then(function () { alert('Popis je kopiran. Zalijepi ga u WhatsApp ili Viber.'); }); }
        else { location.href = 'https://wa.me/?text=' + encodeURIComponent(t); }
    });
})();
</script>
@endpush
