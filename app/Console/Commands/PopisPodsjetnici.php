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
 *  --jutro: jednom ujutro „☀️ Danas na rasporedu” – svaka današnja stavka u svom retku, plus broj zaostalih;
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
            [$naslov, $tekst] = $this->rasporedDana($dan, $njegove->count() - $dan->count());
            $poslano += MobilePush::korisniku($user, $naslov, $tekst, $this->url($dan), $this->podaci($dan));
        }
        $this->info("Jutarnji podsjetnik: {$poslano} uređaja.");

        return self::SUCCESS;
    }

    public const NAJVISE_REDOVA = 8;

    /**
     * Jutarnji raspored: naslov s brojem, u tekstu svaka stavka u svom retku (sat pa tekst),
     * stavke bez sata na kraju, zatim koliko je zaostalo od prije.
     *
     * @return array{0: string, 1: string}
     */
    private function rasporedDana(Collection $dan, int $zaostalo): array
    {
        $n = $dan->count();
        $naslov = '☀️ Danas na rasporedu: '.$n.' '.self::stavki($n);
        $redovi = $dan->take(self::NAJVISE_REDOVA)->map(fn ($s) => ($s->sat() ?? '•').'  '.$s->tekst);
        if ($n > self::NAJVISE_REDOVA) {
            $redovi->push('… i još '.($n - self::NAJVISE_REDOVA));
        }
        if ($zaostalo) {
            $redovi->push('⚠️ Od prije neobavljeno: '.$zaostalo);
        }

        return [$naslov, $redovi->join("\n")];
    }

    /** 1 stavka, 2–4 stavke, 5+ stavki (11–14 stavki) */
    public static function stavki(int $n): string
    {
        $d = $n % 10;
        $s = $n % 100;

        return $d === 1 && $s !== 11 ? 'stavka' : ($d >= 2 && $d <= 4 && ($s < 12 || $s > 14) ? 'stavke' : 'stavki');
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
