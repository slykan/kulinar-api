@extends('site.layout', ['title' => 'Prijava recepta', 'description' => 'Odluka o prijavljenom receptu.', 'narrow' => true, 'index' => false])

@section('content')
    <span class="eyebrow">Moderacija</span>
    <h1 class="title">{{ $prijava->post->title }}</h1>
    <div class="prose" style="margin-top:18px;">
        <p><strong>Autor:</strong> {{ $prijava->post->user?->name ?? '—' }} · <strong>Razlog:</strong> {{ $prijava->razlogTekst() }}</p>
        @if ($prijava->poruka)<p><strong>Poruka:</strong> {{ $prijava->poruka }}</p>@endif
        <p><a href="{{ route('recept', $prijava->post->slug) }}" style="color:var(--o);">Pogledaj recept</a>@unless ($prijava->post->published) (trenutno sakriven)@endunless</p>

        @if ($gotovo)
            <p style="font-size:1.1em;"><strong>{{ $akcija === 'sakrij' ? '✓ Recept je sakriven.' : '✓ Prijava je odbačena'.($prijava->post->published ? ', recept je vidljiv.' : '.') }}</strong></p>
        @else
            <form method="post" action="{{ request()->fullUrl() }}">
                @csrf
                <button type="submit" class="btn {{ $akcija === 'sakrij' ? 'opasno' : '' }}">{{ $akcija === 'sakrij' ? 'Sakrij recept' : 'Odbaci prijavu' }}</button>
            </form>
        @endif
    </div>
@endsection
