@php
    $novi = ! $post->exists;
    $sastojci = old('sas') !== null
        ? collect(old('sas'))->map(fn ($s, $i) => ['quantity' => old('kol')[$i] ?? '', 'unit' => old('jed')[$i] ?? '', 'name' => $s])->all()
        : ($post->ingredients ?: []);
    while (count($sastojci) < 5) { $sastojci[] = ['quantity' => '', 'unit' => '', 'name' => '']; }
    $img = \App\Http\Controllers\SiteController::slika($post->image);
@endphp
@extends('site.layout', ['title' => $novi ? 'Novi recept' : 'Uredi recept', 'nav' => 'moj', 'narrow' => true, 'index' => false, 'oglasMjesto' => false])

@section('content')
    <div class="crumbs"><a href="{{ route('moj-kulinar') }}">Moj Kulinar</a> › {{ $novi ? 'Novi recept' : $post->title }}</div>
    <h1 class="title" style="font-size:2rem;">{{ $novi ? 'Objavi recept' : 'Uredi recept' }}</h1>
    @include('site.racun._greske')

    <form method="post" action="{{ $novi ? route('recept.spremi') : route('recept.azuriraj', $post->id) }}" enctype="multipart/form-data" class="forma">
        @csrf
        <label for="title" style="margin-top:0;">Naziv recepta</label>
        <input id="title" type="text" name="title" value="{{ old('title', $post->title) }}" required maxlength="150" placeholder="npr. Bakina sarma">

        <label for="excerpt">Kratki opis</label>
        <textarea id="excerpt" name="excerpt" maxlength="500" style="min-height:80px;" placeholder="Jednom-dvije rečenice: što je posebno u ovom receptu.">{{ old('excerpt', $post->excerpt) }}</textarea>

        <label for="servings">Za koliko osoba</label>
        <input id="servings" type="number" name="servings" value="{{ old('servings', $post->servings) }}" min="1" max="999" style="max-width:140px;" inputmode="numeric">

        <label>Sastojci</label>
        <div id="sastojci">
            @foreach ($sastojci as $s)
                <div class="sas-red">
                    <input type="text" name="kol[]" value="{{ $s['quantity'] ?? '' }}" placeholder="500" maxlength="20" aria-label="Količina" inputmode="decimal">
                    <input type="text" name="jed[]" value="{{ $s['unit'] ?? '' }}" placeholder="g" maxlength="20" aria-label="Jedinica">
                    <input type="text" name="sas[]" value="{{ $s['name'] ?? '' }}" placeholder="mljevenog mesa" maxlength="120" aria-label="Sastojak">
                </div>
            @endforeach
        </div>
        <button type="button" class="btn ghost mali" id="dodajSastojak" style="margin-top:10px;">＋ Dodaj sastojak</button>

        <label for="content">Priprema</label>
        <textarea id="content" name="content" required maxlength="20000" style="min-height:220px;" placeholder="Svaki korak u novi red, npr.:&#10;1. Luk sitno nasjeckaj i popirjaj na ulju.&#10;2. Dodaj meso i …">{{ old('content', $post->content) }}</textarea>
        <div class="hint">Svaki korak piši u novi red. Recepti s detaljnim postupkom bolje se vide na Googleu.</div>

        <label for="image">Slika</label>
        @if ($img)
            <img src="{{ $img }}" alt="" style="max-width:240px;border-radius:12px;margin-bottom:8px;">
            <label class="kvacica" style="margin-top:0;"><input type="checkbox" name="makni_sliku" value="1"> Makni sliku</label>
        @endif
        @include('site._slika-odabir', ['id' => 'image', 'name' => 'image', 'gumb' => $img ? 'Zamijeni fotografiju' : 'Odaberi fotografiju'])
        <div class="hint">Vlastita fotografija jela, do 8 MB.</div>

        <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
            <button class="btn" type="submit">{{ $novi ? 'Objavi recept' : 'Spremi promjene' }}</button>
            <a href="{{ $novi ? route('moj-kulinar') : route('recept', $post->slug) }}" class="btn ghost" style="margin-top:22px;">Odustani</a>
        </div>
    </form>

    @unless ($novi)
        <form method="post" action="{{ route('recept.obrisi', $post->id) }}" onsubmit="return confirm('Sigurno obrisati recept „{{ addslashes($post->title) }}”? To se ne može poništiti.');" style="margin-top:20px;">
            @csrf
            <button class="btn opasno mali" type="submit">Obriši recept</button>
        </form>
    @endunless
@endsection

@push('scripts')
<style>
    .sas-red { display: grid; grid-template-columns: 90px 90px 1fr; gap: 8px; margin-bottom: 8px; }
    @media (max-width: 520px) { .sas-red { grid-template-columns: 70px 64px 1fr; } }
</style>
<script>
document.getElementById('dodajSastojak').addEventListener('click', function () {
    var box = document.getElementById('sastojci'), red = box.lastElementChild.cloneNode(true);
    red.querySelectorAll('input').forEach(function (i) { i.value = ''; });
    box.appendChild(red);
    red.querySelector('input').focus();
});
</script>
@endpush
