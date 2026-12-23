{{-- Odabir slike: pravi gumb s ikonom umjesto sistemskog „Odaberi datoteku”, ime datoteke i pregled u novom redu.
     @include('site._slika-odabir', ['id' => 'image', 'name' => 'image', 'gumb' => 'Odaberi fotografiju']) --}}
<div class="slika-odabir">
    <input id="{{ $id }}" type="file" name="{{ $name }}" accept="image/*" class="slika-input">
    <label for="{{ $id }}" class="slika-gumb">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 8h3l2-3h6l2 3h3a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"/><circle cx="12" cy="13.5" r="3.5"/></svg>
        <span>{{ $gumb ?? 'Odaberi fotografiju' }}</span>
    </label>
    <div class="slika-ime">Nije odabrana nijedna slika</div>
    <img class="slika-pregled" alt="" hidden>
</div>
