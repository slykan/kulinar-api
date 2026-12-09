@extends('site.layout', [
    'title' => $kuhar->name.' — recepti na Kulinar.app',
    'description' => $kuhar->name.' na Kulinar.app: '.$brojRecepata.' '.($brojRecepata % 10 === 1 && $brojRecepata % 100 !== 11 ? 'recept' : 'recepata').' sa sastojcima, postupkom i ocjenama.',
    'nav' => 'recepti',
    'index' => $posts->currentPage() === 1,
])

@section('content')
    <div class="crumbs"><a href="/">Kulinar.app</a> › <a href="/recepti">Recepti</a> › {{ $kuhar->name }}</div>
    <div class="kuhar-glava">
        @include('site._autor-slika', ['u' => $kuhar, 'vel' => 84])
        <div>
            <h1 class="title" style="margin:0;">{{ $kuhar->name }}</h1>
            <div class="meta" style="font-size:.95rem;margin-top:8px;">
                <span><strong>{{ $brojRecepata }}</strong> {{ $brojRecepata % 10 === 1 && $brojRecepata % 100 !== 11 ? 'recept' : 'recepata' }}</span>
                <span>· @include('site._pregledi', ['pregleda' => $pregleda])</span>
                @if ($ocjena)<span>· <span class="stars">★ {{ number_format($ocjena['prosjek'], 1, ',', '') }}</span> ({{ $ocjena['broj'] }} {{ in_array($ocjena['broj'] % 10, [2, 3, 4]) && ! in_array($ocjena['broj'] % 100, [12, 13, 14]) ? 'ocjene' : 'ocjena' }})</span>@endif
                @if ($prvi)<span>· prvi recept {{ \Illuminate\Support\Carbon::parse($prvi)->format('d.m.Y.') }}</span>@endif
            </div>
        </div>
    </div>

    <div class="grid" style="margin-top:28px;">
        @foreach ($posts as $p) @include('site._recept-card', ['p' => $p]) @endforeach
    </div>
    @if ($posts->hasPages())
        <div style="display:flex;gap:12px;justify-content:center;margin-top:32px;">
            @if ($posts->previousPageUrl())<a class="btn ghost" href="{{ $posts->previousPageUrl() }}">← Novije</a>@endif
            @if ($posts->nextPageUrl())<a class="btn ghost" href="{{ $posts->nextPageUrl() }}">Starije →</a>@endif
        </div>
    @endif

    <div class="cta" style="margin-top:40px;">
        <div><h3>Imaš recept koji svi traže?</h3><p>Objavi ga na Kulinaru, sa sastojcima, fotografijom i ocjenama zajednice.</p></div>
        <a href="/moj-kulinar/novi-recept" class="btn">Objavi recept</a>
    </div>
@endsection

@push('scripts')
<style>
    .kuhar-glava { display: flex; gap: 20px; align-items: center; margin-top: 6px; }
    @media (max-width: 560px) { .kuhar-glava { gap: 14px; } .kuhar-glava .autor-slika { width: 64px !important; height: 64px !important; } }
</style>
@endpush