{{-- Oznake recepta (🔥 Ispod 500 kcal, 💪 Fitness, 🥗 Zdravo, 🥩 Low carb); $p = Post, $link = vode na popis --}}
@php($ozn = $p->oznake())
@if ($ozn)
    <div class="oznake">
        @foreach ($ozn as $k)
            @php([$ik, $naziv] = \App\Models\Post::OZNAKE[$k])
            @if ($link ?? false)
                <a href="/recepti/{{ $k }}" class="oznaka oz-{{ $k }}">{{ $ik }} {{ $naziv }}</a>
            @else
                <span class="oznaka oz-{{ $k }}">{{ $ik }} {{ $naziv }}</span>
            @endif
        @endforeach
    </div>
@endif
