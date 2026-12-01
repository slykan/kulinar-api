<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('oglasi:statistika {--dana=30 : koliko zadnjih dana}', function () {
    $od = now()->subDays(max(1, (int) $this->option('dana')) - 1)->toDateString();
    $redovi = \Illuminate\Support\Facades\DB::table('oglas_statistika')->where('datum', '>=', $od)
        ->selectRaw('oglas, mjesto, sum(prikazi) as prikazi, sum(klikovi) as klikovi')->groupBy('oglas', 'mjesto')->orderBy('oglas')->orderByDesc('prikazi')->get();
    $this->table(['Oglas', 'Mjesto', 'Prikazi', 'Klikovi', 'CTR'], $redovi->map(fn ($r) => [$r->oglas, $r->mjesto, $r->prikazi, $r->klikovi, $r->prikazi ? round($r->klikovi / $r->prikazi * 100, 2).' %' : '-'])->all());
    $this->line('Od '.\Illuminate\Support\Carbon::parse($od)->format('d.m.Y.').' do danas.');
})->purpose('Prikazi i klikovi oglasa po mjestu');

// Push obavijesti svima: raspored iz config/push_raspored.php i „recept tjedna” petkom u 17 h (zagrebačko vrijeme).
\Illuminate\Support\Facades\Schedule::command('push:raspored')->everyFiveMinutes()->withoutOverlapping();
\Illuminate\Support\Facades\Schedule::command('push:recept-tjedna')->fridays()->at('17:00')->timezone('Europe/Zagreb')->withoutOverlapping();
