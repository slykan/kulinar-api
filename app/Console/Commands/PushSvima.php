<?php

namespace App\Console\Commands;

use App\Support\MobilePush;
use Illuminate\Console\Command;

/** Npr.: php artisan push:svima "Novi kalkulator" "Izračunaj sarmu za cijelu obitelj" /kalkulatori/sarma */
class PushSvima extends Command
{
    protected $signature = 'push:svima {naslov} {tekst} {putanja=/ : putanja na kulinar.app, npr. /kalkulatori/sarma} {--da : bez potvrde}';

    protected $description = 'Pošalji push obavijest svim korisnicima aplikacije koji imaju uključene obavijesti';

    public function handle(): int
    {
        if (! MobilePush::configured()) {
            $this->error('Firebase nije podešen (storage/app/private/firebase-service-account.json).');

            return self::FAILURE;
        }
        $url = rtrim(config('app.url'), '/').'/'.ltrim((string) $this->argument('putanja'), '/');
        if (! $this->option('da') && ! $this->confirm("Poslati „{$this->argument('naslov')}” svima? ($url)")) {
            return self::SUCCESS;
        }
        $n = MobilePush::svima((string) $this->argument('naslov'), (string) $this->argument('tekst'), $url);
        $this->info("Poslano na $n uređaja.");

        return self::SUCCESS;
    }
}
