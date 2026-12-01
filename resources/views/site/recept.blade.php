@php
    $img = \App\Http\Controllers\SiteController::slika($post->image);
    $ld = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Recipe',
        'name' => $post->title,
        'image' => $img ? [$img] : null,
        'author' => ['@type' => 'Person', 'name' => $post->user?->name ?? 'Kulinar.app'],
        'datePublished' => $post->published_at?->toDateString(),
        'description' => \App\Http\Controllers\SiteController::sazetak($post, 160),
        'recipeYield' => $post->servings ? \App\Http\Controllers\SiteController::osobe($post->servings) : null,
        'recipeIngredient' => $sastojci->all() ?: null,
        'recipeInstructions' => $koraci->map(fn ($k) => ['@type' => 'HowToStep', 'text' => $k])->all() ?: null,
        'inLanguage' => 'hr',
        'aggregateRating' => $post->rating_count > 0 ? ['@type' => 'AggregateRating', 'ratingValue' => $post->rating_average, 'ratingCount' => $post->rating_count] : null,
    ]);
@endphp
@extends('site.layout', [
    'title' => $post->title.' — recept',
    'description' => \App\Http\Controllers\SiteController::sazetak($post, 155),
    'nav' => 'recepti',
    'narrow' => true,
    'index' => $indeksiraj,
    'ads' => true,
    'ogType' => 'article',
    'ogImage' => $img,
    'jsonLd' => $ld,
])

@section('content')
    <div class="crumbs"><a href="/">Kulinar.app</a> › <a href="/recepti">Recepti</a> › {{ $post->title }}</div>
    <h1 class="title">{{ $post->title }}</h1>
    <div class="meta" style="font-size:.95rem;margin-bottom:22px;">
        @if ($post->user?->avatar)<img src="{{ $post->user->avatar }}" alt="" style="width:28px;height:28px;border-radius:50%;" referrerpolicy="no-referrer">@endif
        <span>{{ $post->user?->name }}</span>
        @if ($post->published_at)<span>· {{ $post->published_at->format('d.m.Y.') }}</span>@endif
        @if ($post->servings)<span>· {{ \App\Http\Controllers\SiteController::osobe($post->servings) }}</span>@endif
        @if ($post->rating_count > 0)<span>· <span class="stars">★ {{ number_format($post->rating_average, 1, ',', '') }}</span> ({{ $post->rating_count }} ocjena)</span>@endif
    </div>

    @if ($img)
        @if ($izvor = \App\Http\Controllers\SiteController::izvorSlike($post->image))
            <figure class="slika-izvor" style="margin:0 0 26px;">
                <img src="{{ $img }}" alt="{{ $post->title }}" style="width:100%;max-height:480px;object-fit:cover;border-radius:18px;margin:0;">
                <figcaption>{!! $izvor !!}</figcaption>
            </figure>
        @else
            <img src="{{ $img }}" alt="{{ $post->title }}" style="width:100%;max-height:480px;object-fit:cover;border-radius:18px;margin-bottom:26px;">
        @endif
    @endif

    @if ($post->excerpt)<p class="lead" style="margin-bottom:24px;">{{ $post->excerpt }}</p>@endif

    <div class="prose">
        @if ($sastojci->isNotEmpty())
            <h2>Sastojci @if ($post->servings)<span style="color:var(--dim);font-weight:600;font-size:1rem;">{{ \App\Http\Controllers\SiteController::osobe($post->servings, true) }}</span>@endif</h2>
            <ul>@foreach ($sastojci as $s)<li>{{ $s }}</li>@endforeach</ul>
        @endif

        @if ($koraci->isNotEmpty())
            <h2>Priprema</h2>
            <ol>@foreach ($koraci as $k)<li>{{ $k }}</li>@endforeach</ol>
        @endif
    </div>

    <div class="cta noprint" id="ocjena">
        @auth
            <div>
                <h3>{{ $mojaOcjena ? 'Tvoja ocjena' : 'Ocijeni recept' }}</h3>
                <form method="post" action="{{ route('recept.ocijeni', $post->id) }}" class="zvjezdice">
                    @csrf
                    @for ($i = 1; $i <= 5; $i++)
                        <button type="submit" name="ocjena" value="{{ $i }}" class="{{ $mojaOcjena >= $i ? 'on' : '' }}" aria-label="Ocjena {{ $i }}">★</button>
                    @endfor
                </form>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <form method="post" action="{{ route('recept.spremljen', $post->id) }}">
                    @csrf
                    <button type="submit" class="btn {{ $spremljen ? '' : 'ghost' }}">{{ $spremljen ? '★ Spremljeno' : '☆ Spremi' }}</button>
                </form>
                @if (auth()->id() === $post->user_id)
                    <a href="{{ route('recept.uredi', $post->id) }}" class="btn ghost">Uredi recept</a>
                @endif
            </div>
        @else
            <div><h3>Ocijeni ili spremi recept</h3><p>Prijavi se da ocijeniš recept, spremiš ga u svoje recepte ili objaviš svoj.</p></div>
            <a href="{{ route('prijava', ['dalje' => '/recepti/'.$post->slug]) }}" class="btn">Prijava</a>
        @endauth
    </div>

    @if ($slicni->isNotEmpty())
        <h2 class="sec">Još recepata</h2>
        <div class="grid">@foreach ($slicni as $p) @include('site._recept-card', ['p' => $p]) @endforeach</div>
    @endif
@endsection

@push('scripts')
<style>
    .zvjezdice { display: flex; gap: 2px; margin-top: 4px; }
    .zvjezdice button { background: none; border: 0; cursor: pointer; font-size: 2rem; line-height: 1; color: #555; padding: 2px; }
    .zvjezdice button.on { color: #ffb020; }
    .zvjezdice:hover button { color: #ffb020; }
    .zvjezdice button:hover ~ button { color: #555; }
</style>
@endpush
