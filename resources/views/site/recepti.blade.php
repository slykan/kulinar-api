@php($oznaka = $oznaka ?? null)
@extends('site.layout', [
    'title' => $oznaka ? $popis['naslov'] : ($q !== '' ? 'Recepti: '.$q : 'Recepti zajednice'),
    'description' => $oznaka ? $popis['opis'] : 'Domaći recepti sa sastojcima, postupkom i ocjenama. Uz recepte su kalorije, proteini, ugljikohidrati i masti po osobi, izračunati iz namirnica.',
    'nav' => 'recepti',
    'index' => $q === '' && $posts->currentPage() === 1,
])

@section('content')
    <span class="eyebrow">Recepti</span>
    @if ($oznaka)
        <h1 class="title">{{ \App\Models\Post::OZNAKE[$oznaka][0] }} {{ $popis['naslov'] }}</h1>
        <p class="lead">{{ $popis['opis'] }} Kalorije su procjena prema sastojcima recepta.</p>
    @else
        <h1 class="title">Recepti zajednice</h1>
        <p class="lead">Domaći recepti koje dijele korisnici Kulinar.app, uz kalorije, proteine, ugljikohidrate i masti po osobi izračunate iz namirnica. <a href="/moj-kulinar/novi-recept" style="color:var(--o);font-weight:700;">Objavi svoj recept</a>.</p>
    @endif

    <div class="oznake filteri" style="margin-top:20px;">
        <a href="/recepti" class="oznaka {{ $oznaka ? '' : 'on' }}">Svi recepti</a>
        @foreach (\App\Models\Post::OZNAKE as $k => [$ik, $naziv])
            <a href="/recepti/{{ $k }}" class="oznaka oz-{{ $k }} {{ $oznaka === $k ? 'on' : '' }}">{{ $ik }} {{ $naziv }}</a>
        @endforeach
    </div>
    <style>.filteri .oznaka { font-size: .9rem; padding: 6px 14px; border-color: var(--line); } .filteri .oznaka:not([class*="oz-"]) { color: var(--muted); } .filteri .oznaka.on { outline: 2px solid currentColor; outline-offset: 1px; } .filteri .oznaka:not([class*="oz-"]).on { color: var(--text); background: var(--card); }</style>

    @unless ($oznaka)
    <form method="get" action="/recepti" style="margin:22px 0 8px;display:flex;gap:10px;max-width:520px;">
        <input name="q" value="{{ $q }}" placeholder="Traži recept…" style="flex:1;padding:12px 14px;border-radius:11px;border:1.5px solid var(--line);background:var(--card);color:var(--text);font:inherit;">
        <button class="btn" type="submit">Traži</button>
    </form>
    @endunless

    @if ($posts->isEmpty())
        <p style="color:var(--muted);margin-top:24px;">Nema recepata za „{{ $q }}". <a href="/recepti" style="color:var(--o);">Prikaži sve</a></p>
    @else
        <div class="grid" style="margin-top:24px;">
            @foreach ($posts as $p) @include('site._recept-card', ['p' => $p]) @endforeach
        </div>
        @if ($posts->hasPages())
            <div style="display:flex;gap:12px;justify-content:center;margin-top:32px;">
                @if ($posts->previousPageUrl())<a class="btn ghost" href="{{ $posts->previousPageUrl() }}">← Novije</a>@endif
                @if ($posts->nextPageUrl())<a class="btn ghost" href="{{ $posts->nextPageUrl() }}">Starije →</a>@endif
            </div>
        @endif
    @endif
@endsection
