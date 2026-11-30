<?php

/*
 * Plaćeni oglasi na javnim stranicama (banner na dnu sadržaja).
 * Kad na nekom mjestu nema aktivnog oglasa, prikazuje se naš banner „Oglašavajte se na Kulinaru" (→ /oglasavanje).
 *
 * Primjer oglasa (slike u public/images/oglasi/, preporuka 1200×250 i za mobitel 600×400):
 *   [
 *       'id' => 'mesnica-primjer',            // kratko ime, ostaje isto (koristi se u statistici)
 *       'naziv' => 'Mesnica Primjer',
 *       'slika' => 'images/oglasi/mesnica-primjer.webp',
 *       'slika_mobitel' => 'images/oglasi/mesnica-primjer-mobitel.webp',   // neobavezno
 *       'url' => 'https://www.primjer.hr/',
 *       'od' => '2026-12-01', 'do' => '2026-12-31',                       // neobavezno, oba dana se računaju
 *       'mjesta' => ['naslovna', 'recepti', 'kolinje', 'kalkulatori', 'vodici'],
 *   ],
 *
 * Statistika (prikazi i klikovi po danu): php artisan oglasi:statistika
 */
return [
    'mjesta' => ['naslovna', 'recepti', 'kolinje', 'kalkulatori', 'vodici'],

    'oglasi' => [
    ],
];
