<?php

namespace App\Console\Commands;

use App\Models\MobilePushDevice;
use App\Support\MobilePush;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/** Šalje dospjele obavijesti iz config/push_raspored.php (jednom, najkasnije 6 h nakon termina). */
class PushRaspored extends Command
{
    protected $signature = 'push:raspored {--popis : samo prikaži raspored i što je poslano}';

    protected $description = 'Pošalji dospjele push obavijesti iz rasporeda (config/push_raspored.php)';

    public function handle(): int
    {
        $sad = now('Europe/Zagreb');
        $poslano = DB::table('push_poslano')->pluck('uredjaja', 'kljuc');

        if ($this->option('popis')) {
            $this->table(['Termin', 'Naslov', 'Stranica', 'Status'], collect(config('push_raspored'))->map(fn ($s) => [
                Carbon::parse($s['kad'], 'Europe/Zagreb')->format('d.m.Y. H:i'), $s['naslov'], $s['putanja'],
                $poslano->has($s['kljuc']) ? 'poslano ('.$poslano[$s['kljuc']].' uređaja)' : (Carbon::parse($s['kad'], 'Europe/Zagreb')->addHours(6)->lt($sad) ? 'propušteno' : 'čeka'),
            ])->all());

            return self::SUCCESS;
        }
        if (! MobilePush::configured() || ! MobilePushDevice::exists()) {
            return self::SUCCESS; // nema kome slati: stavke ostaju neposlane dok ne isteknu
        }

        foreach (config('push_raspored') as $s) {
            $kad = Carbon::parse($s['kad'], 'Europe/Zagreb');
            if ($poslano->has($s['kljuc']) || $kad->gt($sad) || $kad->copy()->addHours(6)->lt($sad)) {
                continue;
            }
            // zapis prije slanja, da dva pokretanja ne pošalju isto
            if (! DB::table('push_poslano')->insertOrIgnore(['kljuc' => $s['kljuc'], 'naslov' => $s['naslov'], 'poslano_at' => now()])) {
                continue;
            }
            $n = MobilePush::svima($s['naslov'], $s['tekst'], rtrim(config('app.url'), '/').$s['putanja']);
            DB::table('push_poslano')->where('kljuc', $s['kljuc'])->update(['uredjaja' => $n]);
            $this->info("{$s['naslov']}: $n uređaja");
            break; // najviše jedna obavijest po pokretanju
        }

        return self::SUCCESS;
    }
}
