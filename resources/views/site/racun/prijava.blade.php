@extends('site.layout', ['title' => 'Prijava', 'description' => 'Prijavi se na Kulinar.app i objavljuj, ocjenjuj i spremaj recepte.', 'nav' => 'moj', 'narrow' => true, 'index' => false, 'oglasMjesto' => false])

@section('content')
    <div style="max-width:440px;margin:0 auto;">
        <h1 class="title" style="font-size:2rem;">Prijava</h1>
        <p class="lead" style="margin-bottom:22px;">Prijavi se da objaviš svoj recept, ocijeniš tuđe i spremiš omiljene.</p>
        @include('site.racun._greske')
        <div class="forma">
            @include('site.racun._google')
            <div class="ili">ili e-mailom</div>
            <form method="post" action="{{ route('prijava') }}">
                @csrf
                <label for="email" style="margin-top:0;">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" inputmode="email">
                <label for="password">Lozinka</label>
                <input id="password" type="password" name="password" required autocomplete="current-password">
                <div class="hint"><a href="{{ route('lozinka') }}" style="color:var(--o);">Zaboravljena lozinka?</a></div>
                <button class="btn" type="submit" style="width:100%;justify-content:center;">Prijavi se</button>
            </form>
        </div>
        <p style="margin-top:18px;color:var(--muted);text-align:center;">Nemaš račun? <a href="{{ route('registracija') }}" style="color:var(--o);font-weight:700;">Registriraj se</a></p>
    </div>
@endsection
