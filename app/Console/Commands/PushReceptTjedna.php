<?php

namespace App\Console\Commands;

use App\Http\Controllers\SiteController;
use App\Models\MobilePushDevice;
use App\Models\Post;
use App\Support\MobilePush;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Petkom: „Recept tjedna” svima. Bira objavljen recept sa slikom i dovoljno teksta koji još nije bio recept tjedna,
 * najprije najbolje ocijenjene, pa najnovije. Preskače blagdane i tjedan u kojem je upravo poslana obavijest iz rasporeda.
 */
class PushReceptTjedna extends Command
{
    protected $signature = 'push:recept-tjedna {--proba : samo prikaži koji bi recept bio poslan}';

    protected $description = 'Pošalji „recept tjedna” svim korisnicima aplikacije';

    private const BEZ_SLANJA = ['12-24', '12-25', '12-26', '12-31', '01-01'];

    public function handle(): int
    {
        $sad = now('Europe/Zagreb');
        $kljuc = 'recept-tjedna-'.$sad->format('o-\WW');
        $post = $this->odaberi();

        if ($this->option('proba')) {
            $this->line($post ? "Recept tjedna bio bi: {$post->title} (/recepti/{$post->slug})" : 'Nema prikladnog recepta.');

            return self::SUCCESS;
        }
        if (! $post || in_array($sad->format('m-d'), self::BEZ_SLANJA, true) || ! MobilePush::configured() || ! MobilePushDevice::exists()
            || DB::table('push_poslano')->where('kljuc', 'not like', 'recept-tjedna-%')->where('poslano_at', '>=', now()->subHours(36))->exists()
            || ! DB::table('push_poslano')->insertOrIgnore(['kljuc' => $kljuc, 'post_id' => $post->id, 'naslov' => $post->title, 'poslano_at' => now()])) {
            return self::SUCCESS;
        }

        $n = MobilePush::svima('🍲 Recept tjedna: '.$post->title, SiteController::sazetak($post, 140), route('recept', $post->slug));
        DB::table('push_poslano')->where('kljuc', $kljuc)->update(['uredjaja' => $n]);
        $this->info("{$post->title}: $n uređaja");

        return self::SUCCESS;
    }

    private function odaberi(): ?Post
    {
        $bili = DB::table('push_poslano')->whereNotNull('post_id')->pluck('post_id');
        $ocjene = DB::table('ratings')->groupBy('post_id')->selectRaw('post_id, AVG(rating) as prosjek, COUNT(*) as broj')->get()->keyBy('post_id');
        // bodovi: prosječna ocjena × broj ocjena (najviše 5), pa noviji recept
        $bodovi = fn (Post $p) => isset($ocjene[$p->id]) ? (float) $ocjene[$p->id]->prosjek * min((int) $ocjene[$p->id]->broj, 5) : 0;

        return Post::where('published', true)->whereNotNull('image')->whereNotIn('id', $bili)->get()
            ->filter(fn (Post $p) => SiteController::duljina($p) >= SiteController::MIN_INDEX_CHARS && Str::length((string) $p->title) <= 60)
            ->sortBy([fn ($a, $b) => $bodovi($b) <=> $bodovi($a), fn ($a, $b) => $b->published_at <=> $a->published_at])
            ->first();
    }
}
