<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/** Stavka popisa (iz recepta ili upisana ručno), po želji s rokom: datum i sat u lokalnom vremenu (Zagreb). */
class PopisStavka extends Model
{
    public const ZONA = 'Europe/Zagreb';

    private const DANI = ['ned', 'pon', 'uto', 'sri', 'čet', 'pet', 'sub'];

    protected $table = 'popis_stavke';

    protected $fillable = ['user_id', 'popis_id', 'post_id', 'recept', 'tekst', 'rok_datum', 'rok_vrijeme', 'podsjetnik_at', 'kupljeno', 'kupio_id', 'kupljeno_at'];

    protected $casts = ['kupljeno' => 'boolean', 'kupljeno_at' => 'datetime', 'rok_datum' => 'date:Y-m-d'];

    public function dodao()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    /** Stavke s rokom prve (najraniji rok gore), zatim ostale od najnovije prema starijoj. */
    public function scopePoRoku(Builder $q): Builder
    {
        return $q->orderByRaw('rok_datum IS NULL')->orderBy('rok_datum')->orderByRaw('rok_vrijeme IS NULL')->orderBy('rok_vrijeme')->orderByDesc('id');
    }

    /** Sat roka kao HH:MM ili null. */
    public function sat(): ?string
    {
        return $this->rok_vrijeme ? substr((string) $this->rok_vrijeme, 0, 5) : null;
    }

    /**
     * Rok za prikaz: „Jučer”, „Danas 15:15”, „Sutra”, „čet, 31.12.”, „pet, 15.01.2027.”, i je li prošao.
     *
     * @return array{tekst: string, stanje: string}|null stanje: kasni | danas | kasnije
     */
    public function rok(): ?array
    {
        if (! $this->rok_datum) {
            return null;
        }
        $sad = Carbon::now(self::ZONA);
        $d = Carbon::parse($this->rok_datum->format('Y-m-d'), self::ZONA)->startOfDay();
        $razlika = (int) $sad->copy()->startOfDay()->diffInDays($d, false);
        $tekst = match (true) {
            $razlika === 0 => 'Danas',
            $razlika === 1 => 'Sutra',
            $razlika === -1 => 'Jučer',
            default => self::DANI[$d->dayOfWeek].', '.$d->format($d->year === $sad->year ? 'd.m.' : 'd.m.Y.'),
        };
        $sat = $this->sat();
        if ($sat) {
            $tekst .= ' '.$sat;
        }
        $kada = $sat ? Carbon::parse($d->format('Y-m-d').' '.$sat, self::ZONA) : $d->copy()->endOfDay();

        return ['tekst' => $tekst, 'stanje' => $kada->lt($sad) ? 'kasni' : ($razlika === 0 ? 'danas' : 'kasnije')];
    }
}
