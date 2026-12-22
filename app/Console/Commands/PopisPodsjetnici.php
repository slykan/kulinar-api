<?php

namespace App\Console\Commands;

use App\Models\Popis;
use App\Models\PopisStavka;
use App\Models\User;
use App\Support\MobilePush;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Podsjetnici za zakazane stavke popisa (push svim članovima popisa):
 *  --jutro: jednom ujutro „☀️ Danas je tvoj dan” sa svim današnjim terminima i brojem zaostalih;
 *  inače (svakih 5 min): MINUTA prije termina sa satom, stavke u isto vrijeme u jednom podsjetniku.
 */
class PopisPodsjetnici extends Command
{
    public const MINUTA = 30;

    protected $signature = 'popis:podsjetnici {--jutro : jutarnji pregled dana}';

    protected $description = 'Push podsjetnici za zakazane stavke popisa';

    public function handle(): int
    {
        $sad = Carbon::now(PopisStavka::ZONA);

        return $this->option('jutro') ? $this->jutro($sad) : $this->prije($sad);
    }

    private function jutro(Carbon $sad): int
    {
        $danas = $sad->toDateString();
        $stavke = PopisStavka::where('kupljeno', false)->whereNotNull('rok_datum')
            ->whereDate('rok_datum', '>=', $sad->copy()->subDays(7)->toDateString())->whereDate('rok_datum', '<=', $danas)->poRoku()->get();
        $poslano = 0;
        foreach ($this->poKorisniku($stavke) as [$user, $njegove]) {
            $dan = $njegove->filter(fn ($s) => $s->rok_datum->toDateString() === $danas);
            if ($dan->isEmpty()) {
                continue;   // samo zaostale: ne budi ga svako jutro
            }
            $zaostalo = $njegove->count() - $dan->count();
            $redovi = $dan->map(fn ($s) => trim($s->sat().' '.$s->tekst));
            $tekst = ($dan->count() === 1 ? $redovi->first() : $dan->count().' zakazano: '.$redovi->take(6)->join(' · ').($dan->count() > 6 ? ' …' : ''))
                .($zaostalo ? ' · i '.$zaostalo.' od prije' : '');
            $poslano += MobilePush::korisniku($user, '☀️ Danas je tvoj dan', $tekst, $this->url($dan), $this->podaci($dan));
        }
        $this->info("Jutarnji podsjetnik: {$poslano} uređaja.");

        return self::SUCCESS;
    }

    private function prije(Carbon $sad): int
    {
        $do = $sad->copy()->addMinutes(self::MINUTA);
        $stavke = PopisStavka::where('kupljeno', false)->whereNull('podsjetnik_at')->whereNotNull('rok_vrijeme')
            ->whereDate('rok_datum', '>=', $sad->toDateString())->whereDate('rok_datum', '<=', $do->toDateString())->poRoku()->get()
            ->filter(function (PopisStavka $s) use ($sad, $do) {
                $kada = Carbon::parse($s->rok_datum->format('Y-m-d').' '.$s->sat(), PopisStavka::ZONA);

                return $kada->gte($sad->copy()->startOfMinute()) && $kada->lte($do);
            });
        if ($stavke->isEmpty()) {
            return self::SUCCESS;
        }
        $poslano = 0;
        foreach ($this->poKorisniku($stavke) as [$user, $njegove]) {
            foreach ($njegove->groupBy(fn ($s) => $s->rok_datum->format('Y-m-d').' '.$s->sat()) as $isto) {
                $sat = $isto->first()->sat();
                $minuta = (int) ceil($sad->diffInMinutes(Carbon::parse($isto->first()->rok_datum->format('Y-m-d').' '.$sat, PopisStavka::ZONA)));
                $naslov = '⏰ U '.$sat.': '.($isto->count() === 1 ? $isto->first()->tekst : $isto->count().' stavke');
                $tekst = ($isto->count() === 1 ? '' : $isto->pluck('tekst')->join(' · ').' · ').'za '.max(1, $minuta).' min';
                $poslano += MobilePush::korisniku($user, $naslov, $tekst, $this->url($isto), $this->podaci($isto));
            }
        }
        PopisStavka::whereIn('id', $stavke->pluck('id'))->update(['podsjetnik_at' => now()]);
        $this->info("Podsjetnici: {$stavke->count()} stavki, {$poslano} uređaja.");

        return self::SUCCESS;
    }

    /**
     * Stavke raspoređene korisnicima koji ih vide (vlasnik i članovi popisa).
     *
     * @return list<array{0: User, 1: Collection<int, PopisStavka>}>
     */
    private function poKorisniku(Collection $stavke): array
    {
        $po = [];
        foreach (Popis::whereIn('id', $stavke->pluck('popis_id')->unique())->get() as $p) {
            foreach ($p->korisnici() as $u) {
                $po[$u->id] ??= [$u, collect()];
                $po[$u->id][1] = $po[$u->id][1]->merge($stavke->where('popis_id', $p->id));
            }
        }

        return array_values(array_map(fn ($x) => [$x[0], $x[1]->sortBy(fn ($s) => $s->rok_datum->format('Y-m-d').' '.($s->sat() ?? '99:99').sprintf('%09d', $s->id))->values()], $po));
    }

    /** Jedan popis: ravno na njega; više popisa: na popise. */
    private function url(Collection $stavke): string
    {
        $popisi = $stavke->pluck('popis_id')->unique();

        return route('moj-kulinar', ['tab' => 'popis'] + ($popisi->count() === 1 ? ['popis' => $popisi->first()] : []));
    }

    /** popis = osvježi widget tog popisa u aplikaciji */
    private function podaci(Collection $stavke): array
    {
        return ['popis' => (int) $stavke->first()->popis_id];
    }
}
