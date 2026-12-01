@if ($errors->any())
    <div class="greske" role="alert"><ul>@foreach ($errors->all() as $g)<li>{{ $g }}</li>@endforeach</ul></div>
@endif
