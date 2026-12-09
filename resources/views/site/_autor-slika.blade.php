{{-- Slika profila autora (ili prvo slovo imena); $u User, $vel px --}}
@php($slikaAutora = $u?->slikaUrl())
@if ($slikaAutora)
    <img src="{{ $slikaAutora }}" alt="" class="autor-slika" style="width:{{ $vel }}px;height:{{ $vel }}px;" referrerpolicy="no-referrer" loading="lazy">
@else
    <span class="autor-slika autor-slovo" style="width:{{ $vel }}px;height:{{ $vel }}px;font-size:{{ round($vel * .45) }}px;">{{ mb_strtoupper(mb_substr($u?->name ?? '?', 0, 1)) }}</span>
@endif