@extends('site.layout', ['title' => 'Registracija', 'description' => 'Napravi besplatan račun na Kulinar.app.', 'nav' => 'moj', 'narrow' => true, 'index' => false, 'oglasMjesto' => false])

@section('content')
    <div style="max-width:440px;margin:0 auto;">
        <h1 class="title" style="font-size:2rem;">Registracija</h1>
        <p class="lead" style="margin-bottom:22px;">Račun je besplatan. Treba ti za objavu recepata, ocjene i spremanje recepata.</p>
        @include('site.racun._greske')
        <div class="forma">
            @include('site.racun._google')
            <div class="ili">ili e-mailom</div>
            <form method="post" action="{{ route('registracija') }}">
                @csrf
                <div style="position:absolute;left:-9999px;" aria-hidden="true"><label for="web_stranica">Web stranica</label><input id="web_stranica" type="text" name="web_stranica" tabindex="-1" autocomplete="off"></div>
                <label for="name" style="margin-top:0;">Ime</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="80" autocomplete="name">
                <div class="hint">Prikazuje se uz recepte koje objaviš.</div>
                <label for="email">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" inputmode="email">
                <label for="password">Lozinka</label>
                <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
                <div class="hint">Najmanje 8 znakova.</div>
                <label for="password_confirmation">Ponovi lozinku</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
                <label class="kvacica"><input type="checkbox" name="uvjeti" value="1" required @checked(old('uvjeti'))> <span>Prihvaćam <a href="/uvjeti" target="_blank" style="color:var(--o);">uvjete korištenja</a> (bez neprimjerenog sadržaja) i <a href="/privatnost" target="_blank" style="color:var(--o);">pravila privatnosti</a> te da objavljeni recepti budu javni, s mojim imenom.</span></label>
                <button class="btn" type="submit" style="width:100%;justify-content:center;">Napravi račun</button>
            </form>
        </div>
        <p style="margin-top:18px;color:var(--muted);text-align:center;">Već imaš račun? <a href="{{ route('prijava') }}" style="color:var(--o);font-weight:700;">Prijavi se</a></p>
    </div>
@endsection
