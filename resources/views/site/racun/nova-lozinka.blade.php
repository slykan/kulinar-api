@extends('site.layout', ['title' => 'Nova lozinka', 'nav' => 'moj', 'narrow' => true, 'index' => false, 'oglasMjesto' => false])

@section('content')
    <div style="max-width:440px;margin:0 auto;">
        <h1 class="title" style="font-size:2rem;">Nova lozinka</h1>
        @include('site.racun._greske')
        <form method="post" action="{{ route('lozinka.spremi') }}" class="forma">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <label for="email" style="margin-top:0;">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email">
            <label for="password">Nova lozinka</label>
            <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
            <label for="password_confirmation">Ponovi lozinku</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
            <button class="btn" type="submit" style="width:100%;justify-content:center;">Spremi lozinku</button>
        </form>
    </div>
@endsection
