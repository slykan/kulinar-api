<?php

/*
 * Push obavijesti svim korisnicima aplikacije u zadano vrijeme (zagrebačko). Šalje ih `push:raspored` (scheduler, svakih 5 min).
 * Stavka se šalje jednom, najkasnije 6 sati nakon termina (ako server nije radio, stara se ne šalje).
 * Petkom u 17 h ide i „recept tjedna” (push:recept-tjedna), osim ako je obavijest iz rasporeda poslana u zadnjih 36 sati.
 * Najviše 1–2 obavijesti tjedno. Ključ je trajan: ne mijenjati ga nakon slanja.
 */
return [
    ['kljuc' => '2026-12-sarma', 'kad' => '2026-12-05 17:00', 'naslov' => '🥬 Koliko sarmi za goste?',
        'tekst' => 'Upiši broj osoba i dobiješ meso, rižu i glavice kupusa.', 'putanja' => '/kalkulatori/sarma'],
    ['kljuc' => '2026-12-kolinje', 'kad' => '2026-12-10 17:00', 'naslov' => '🐖 Kolinje ovaj vikend?',
        'tekst' => 'Začini za kobasice, kulen i čvarci, sve preračunato za tvoju količinu mesa.', 'putanja' => '/kolinje'],
    ['kljuc' => '2026-12-pecenje', 'kad' => '2026-12-15 17:00', 'naslov' => '🍖 Odojak ili purica za Božić?',
        'tekst' => 'Koliko kg kupiti i koliko dugo peći za tvoje goste.', 'putanja' => '/kalkulatori/pecenje'],
    ['kljuc' => '2026-12-blagdani', 'kad' => '2026-12-19 10:00', 'naslov' => '🎄 Plan za Badnjak i Božić',
        'tekst' => 'Što pripremiti unaprijed da blagdane ne provedeš u kuhinji.', 'putanja' => '/vodici/advent-badnjak-bozic-stara-godina-jelovnik'],
    ['kljuc' => '2026-12-docek', 'kad' => '2026-12-28 17:00', 'naslov' => '🎉 Doček u kući?',
        'tekst' => 'Koliko hrane, pića i leda za Staru godinu.', 'putanja' => '/kalkulatori/proslava'],
    ['kljuc' => '2027-01-kalorije', 'kad' => '2027-01-02 17:00', 'naslov' => '📊 Koliko kalorija ima sarma?',
        'tekst' => 'Kalorije i ugljikohidrati za 281 namirnicu i piće, na 100 g ili tvoju količinu.', 'putanja' => '/tablica-kalorija'],
];
