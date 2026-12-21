<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/** Popis za kupnju; vlasnik ga može podijeliti s drugim korisnicima (popis_clanovi). */
class Popis extends Model
{
    protected $table = 'popisi';

    protected $fillable = ['user_id', 'naziv'];

    public function vlasnik()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function clanovi()
    {
        return $this->hasMany(PopisClan::class, 'popis_id');
    }

    public function stavke()
    {
        return $this->hasMany(PopisStavka::class, 'popis_id');
    }

    /** Popisi koje korisnik vidi: svoji i podijeljeni s njim. */
    public function scopeDostupni(Builder $q, User $u): Builder
    {
        return $q->where(fn ($w) => $w->where('user_id', $u->id)
            ->orWhereIn('id', PopisClan::where('user_id', $u->id)->select('popis_id')));
    }

    /** @return Collection<int, Popis> svi popisi korisnika (prvo svoji), pozivi na e-mail se povežu s računom */
    public static function zaKorisnika(User $u): Collection
    {
        PopisClan::whereNull('user_id')->where('email', mb_strtolower($u->email))->update(['user_id' => $u->id]);

        return self::dostupni($u)->with('vlasnik:id,name')->orderByRaw('user_id = ? DESC', [$u->id])->orderBy('id')->get();
    }

    /** Odabrani popis (zadnji korišteni), a ako ga nema — prvi ili novi „Kupovina”. */
    public static function aktivni(User $u, ?int $zeljeni = null): self
    {
        $svi = self::zaKorisnika($u);
        $p = $svi->firstWhere('id', $zeljeni ?? $u->zadnji_popis_id) ?? $svi->first();
        if (! $p) {
            $p = self::create(['user_id' => $u->id, 'naziv' => 'Kupovina']);
        }
        if ($u->zadnji_popis_id !== $p->id) {
            $u->forceFill(['zadnji_popis_id' => $p->id])->saveQuietly();
        }

        return $p;
    }

    public function smije(User $u): bool
    {
        return $this->user_id === $u->id || $this->clanovi()->where('user_id', $u->id)->exists();
    }

    /** @return Collection<int, User> svi s pristupom (vlasnik + prihvaćeni članovi) */
    public function korisnici(): Collection
    {
        return User::whereIn('id', $this->clanovi()->whereNotNull('user_id')->pluck('user_id')->push($this->user_id))->get();
    }
}
