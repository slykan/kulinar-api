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
</style>
@endpush
