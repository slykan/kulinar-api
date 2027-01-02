<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'excerpt',
        'servings',
        'ingredients',
        'content',
        'image',
        'published',
        'published_at',
    ];

    protected $casts = [
        'published' => 'boolean',
        'skriven_prijavom' => 'boolean',
        'obrok' => 'boolean',
        'zdravo' => 'boolean',
        'published_at' => 'datetime',
        'ingredients' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    /** Oznake recepta: ključ (ujedno /recepti/{ključ}) => [ikona, naziv]. */
    public const OZNAKE = [
        'ispod-500-kcal' => ['🔥', 'Ispod 500 kcal'],
        'fitness' => ['💪', 'Fitness'],
        'zdravi-obroci' => ['🥗', 'Zdravo'],
        'low-carb' => ['🥩', 'Low carb'],
    ];

    /** Low carb: obrok s najviše 20 g ugljikohidrata po porciji. Fitness: obrok s barem 25 g bjelančevina i najviše 600 kcal po porciji. */
    public function oznake(): array
    {
        $o = [];
        if ($this->poPorciji() && $this->obrok && $this->kcal && $this->kcal <= 500) {
            $o[] = 'ispod-500-kcal';
        }
        if ($this->poPorciji() && $this->obrok && $this->kcal && $this->kcal <= 600 && $this->bjelancevine >= 25) {
            $o[] = 'fitness';
        }
        if ($this->zdravo) {
            $o[] = 'zdravi-obroci';
        }
        if ($this->poPorciji() && $this->obrok && $this->ugljikohidrati !== null && $this->ugljikohidrati <= 20) {
            $o[] = 'low-carb';
        }

        return $o;
    }

    /** „1 osoba”, „2 osobe”, „5 osoba”, „21 osoba”, „22 osobe”. */
    public function osobaTekst(): string
    {
        $n = (int) $this->servings;
        $rijec = ($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 12 || $n % 100 > 14)) ? 'osobe' : 'osoba';

        return $n.' '.$rijec;
    }

    /** Vrijednosti po porciji (osobi); inače na 100 g. */
    public function poPorciji(): bool
    {
        return ($this->nutri_po ?? 'porcija') !== '100g';
    }

    /** Upit za popis recepata s oznakom (ista pravila kao oznake()). */
    public function scopeSOznakom($q, string $oznaka)
    {
        return match ($oznaka) {
            'ispod-500-kcal' => $q->where('obrok', true)->where('nutri_po', 'porcija')->whereNotNull('kcal')->where('kcal', '<=', 500),
            'fitness' => $q->where('obrok', true)->where('nutri_po', 'porcija')->whereNotNull('kcal')->where('kcal', '<=', 600)->where('bjelancevine', '>=', 25),
            'zdravi-obroci' => $q->where('zdravo', true),
            'low-carb' => $q->where('obrok', true)->where('nutri_po', 'porcija')->whereNotNull('ugljikohidrati')->where('ugljikohidrati', '<=', 20),
        };
    }

    /** Objavljeni recepti koje prijavljeni korisnik smije vidjeti (bez kuhara koje je blokirao). */
    public function scopeVidljivo($q)
    {
        $q->where('published', true);
        if ($u = auth()->user()) {
            $q->whereNotIn('user_id', fn ($b) => $b->select('blokiran_id')->from('blokade')->where('user_id', $u->id));
        }

        return $q;
    }
}
