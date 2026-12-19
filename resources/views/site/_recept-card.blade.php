@php($img = \App\Http\Controllers\SiteController::slika($p->image))
<a href="/recepti/{{ $p->slug }}" class="card">
    <div class="img" @if ($img) style="background-image:url('{{ $img }}')" @endif>@unless ($img)🍽️@endunless @if ($p->kcal)<span class="kcal-cip">{{ $p->kcal }} kcal{{ $p->poPorciji() ? '' : ' / 100 g' }}</span>@endif @if ($p->user)<span class="autor-cip">@include('site._autor-slika', ['u' => $p->user, 'vel' => 22])<span>{{ $p->user->name }}</span></span>@endif</div>
    <div class="body">
        @include('site._oznake', ['p' => $p])
        <h3>{{ $p->title }}</h3>
        <p>{{ \App\Http\Controllers\SiteController::sazetak($p, 110) }}</p>
        <div class="meta" style="margin-top:auto;padding-top:8px;">
            @if ($p->rating_count > 0)
                <span class="stars">★ {{ number_format($p->rating_average, 1, ',', '') }}</span><span>({{ $p->rating_count }})</span>
            @endif
            @if ($p->servings)<span>{{ $p->servings }} os.</span>@endif
            @include('site._pregledi', ['pregleda' => \App\Support\Pregledi::broj('recept', $p->slug), 'kratko' => true])
        </div>
    </div>
</a>
