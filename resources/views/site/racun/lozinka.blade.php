@extends('site.layout', ['title' => 'Zaboravljena lozinka', 'nav' => 'moj', 'narrow' => true, 'index' => false, 'oglasMjesto' => false])

@section('content')
    <div style="max-width:440px;margin:0 auto;">
        <h1 class="title" style="font-size:2rem;">Zaboravljena lozinka</h1>
        <p class="lead" style="margin-bottom:22px;">Upiši e-mail s kojim si se registrirao i poslat ćemo ti poveznicu za novu lozinku.</p>
        @include('site.racun._greske')
        <form method="post" action="{{ route('lozinka') }}" class="forma">
            @csrf
            <label for="email" style="margin-top:0;">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" inputmode="email">
            <button class="btn" type="submit" style="width:100%;justify-content:center;">Pošalji poveznicu</button>
        </form>
        <p style="margin-top:18px;color:var(--muted);text-align:center;">Ako si se registrirao Googleom, lozinka ti ne treba. Samo odaberi „Nastavi s Googleom” na <a href="{{ route('prijava') }}" style="color:var(--o);font-weight:700;">prijavi</a>.</p>
    </div>
@endsection
