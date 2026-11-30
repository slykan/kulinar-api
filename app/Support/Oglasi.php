<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Oglasi na javnim stranicama: najviše jedan banner po stranici. Ako je na mjestu aktivno više plaćenih oglasa,
 * bira se nasumično jedan; ako nema nijednog, prikazuje se naš banner „Oglašavajte se" (id 'rezervni').
 * Brojanje prikaza i klikova je zbirno po danu, bez kolačića i podataka o osobi.
 */
class Oglasi
{
    public const REZERVNI = 'rezervni';

    /** Plaćeni oglas za mjesto, ili null (tada se prikazuje rezervni banner). */
    public static function za(?string $mjesto): ?array
    {
        if (! self::mjestoPostoji($mjesto)) {
            return null;
        }
        $danas = now()->toDateString();
        $aktivni = collect(config('oglasi.oglasi', []))->filter(fn ($o) => in_array($mjesto, $o['mjesta'] ?? [], true)
            && (empty($o['od']) || $o['od'] <= $danas)
            && (empty($o['do']) || $o['do'] >= $danas)
            && ! empty($o['id']) && ! empty($o['slika']) && ! empty($o['url']));

        return $aktivni->isNotEmpty() ? $aktivni->random() : null;
    }

    public static function mjestoPostoji(?string $mjesto): bool
    {
        return $mjesto !== null && in_array($mjesto, config('oglasi.mjesta', []), true);
    }

    /** Odredište za klik: plaćeni oglas ili stranica Oglašavanje. */
    public static function url(string $id): ?string
    {
        if ($id === self::REZERVNI) {
            return route('oglasavanje');
        }
        $o = collect(config('oglasi.oglasi', []))->firstWhere('id', $id);

        return $o['url'] ?? null;
    }

    /** Pretraživači i alati ne ulaze u brojke koje vidi oglašivač. */
    public static function jeBot(?string $ua): bool
    {
        return blank($ua) || preg_match('/bot|crawl|spider|slurp|mediapartners|facebookexternalhit|preview|headless|lighthouse|curl|wget|python/i', $ua) === 1;
    }

    /** @param 'prikazi'|'klikovi' $stupac */
    public static function zabiljezi(string $id, string $mjesto, string $stupac): void
    {
        DB::table('oglas_statistika')->upsert(
            [['oglas' => $id, 'mjesto' => $mjesto, 'datum' => now()->toDateString(), 'prikazi' => $stupac === 'prikazi' ? 1 : 0, 'klikovi' => $stupac === 'klikovi' ? 1 : 0]],
            ['oglas', 'mjesto', 'datum'],
            [$stupac => DB::raw($stupac.' + 1')],
        );
    }
}
