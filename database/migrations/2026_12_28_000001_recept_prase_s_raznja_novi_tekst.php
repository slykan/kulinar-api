<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * 28.12.2026.: recept "Prase s ražnja" zamijenjen tekstom koji je dao vlasnik (odojak 15–20 kg, 4–6 sati,
 * otvorena utroba, faza zagrijavanja, odmor na zraku i slaganje bez poklapanja). Slika i nutritivne vrijednosti ostaju.
 * down() vraća tekst iz 2026_12_26_000001.
 */
return new class extends Migration
{
    private const SLUG = 'prase-s-raznja';

    public function up(): void
    {
        $sastojci = [
            ['1', 'kom', 'očišćeno prase (odojak) od oko 15–20 kg, bez iznutrica'],
            ['', '', 'sol: 2–3 % težine mesa (za 15 kg oko 300–450 g; dio ostavi za kasnije dosoljavanje ili premazivanje)'],
            ['', '', 'za premazivanje pred kraj (po želji): malo piva ili ulja sa začinima'],
            ['', '', 'aluminijska folija za uši i rep'],
            ['', '', 'žica ili špaga za učvršćivanje trupa'],
            ['', '', 'suho tvrdo drvo za žar (bukva ili grab, bez crnogoričnog drva za glavnu vatru)'],
        ];

        $koraci = [
            'Za klasično pečeno prase (odojak) na ražnju najvažniji su dobra priprema dan ranije, ravnomjerno okretanje i kontrola žara. Za očišćeno prase od oko 15–20 kg obično treba 4–6 sati pečenja, ovisno o jačini žara i udaljenosti.',
            'Čišćenje i sušenje (dan ranije): dobro operi i osuši prase izvana i iznutra.',
            'Soljenje: utri sol izvana, iznutra te ispod plećki i butova. Po želji dodaj začine.',
            'Odmor na hladnom: ostavi prase preko noći na hladnom ili u hladnjaku da sol ravnomjerno odradi svoje.',
            'Nabijanje na ražanj: prase čvrsto i centrirano nabij na ražanj da ne "baca" pri okretanju. Fiksiraj kralježnicu i noge.',
            'Utroba otvorena ili zatvorena: mnogi majstori ražnja, posebno u Slavoniji i Dalmaciji, ostavljaju trbuh otvorenim ili ga samo lagano povežu na jednom-dva mjesta da ne mlatara pri okretanju. Prednost je što toplina i dim ulaze izravno u trup, pa se meso oko kralježnice i rebara peče brže i ravnomjernije, unutrašnjost dobije bolji miris dima, a višak masnoće lakše istječe. Mana je što se tanji dijelovi potrbušnice mogu brže isušiti ako je vatra prejaka, a masnoća koja kapa iz trbuha češće izaziva plamen na žaru.',
            'Faza zagrijavanja: na početku ražanj postavi nešto više nego inače, oko 40–50 cm od žara, ili vatru loži malo dalje, sa strane, oko 50 cm od trupa. U ovoj fazi ne smije biti otvorenog plamena: toplina mora biti blaga i postojana kako bi polako prodirala kroz masnoću i mišiće prema kralježnici i zglobovima. Uši i rep odmah zamotaj u aluminijsku foliju jer se oni prvi zagriju i najbrže izgore.',
            'Žar i visina: za pečenje ražanj postavi otprilike 25–40 cm iznad žara, nikako na direktan, divlji plamen. Više žara rasporedi kod butova i plećki jer su deblji.',
            'Okretanje: okreći stalno i ravnomjerno da se toplina rasporedi.',
            'Kožica i prskanje: ako koža prebrzo tamni, podigni ražanj ili smanji žar. Pivo ili ulje nisu nužni, ali se povremeno mogu koristiti u završnoj fazi. Izbjegavaj gašenje plamena vodom jer para omekšava koricu.',
            'Provjera gotovosti: kad je pečeno, nema curenja sukrvice, a zglobovi i meso se lakše odvajaju. Ako sukrvica još curi, vrati prase na vatru.',
            'Odmor na zraku (prvih 20–30 minuta): nakon skidanja s ražnja pusti prase da odstoji otkriveno na sobnoj temperaturi ili u zatvorenoj prostoriji bez propuha. Para tako slobodno izlazi, a masnoća ispod kože se stabilizira.',
            'Cijeđenje masti: ako možeš, nasloni prase pod kutom, glavom prema dolje ili lagano nagnuto, na drvenu podlogu ili pleh, kako bi se višak otopljene masti i sokova iscijedio iz unutrašnjosti, umjesto da natapa donju stranu kožice.',
            'Rezanje: reži tek kad se malo smiri. Ako počneš rezati odmah dok je vrelo, iscurit će previše sokova po dasci i kožici, zato pričekaj barem 15–20 minuta.',
            'Slaganje: narezane komade (bajadere) nemoj trpati u duboku zdjelu ili slojeve. Slaži ih na široke pladnjeve kožicom okrenutom prema gore, tako da zrak slobodno struji oko nje.',
            'Na stolu: ako meso čeka goste, eventualno ga samo vrlo lagano prebaci čistim, suhim papirnatim ubrusom ili suhom pamučnom krpom, nikako aluminijskom folijom. Koliko odojka treba za tvoje goste izračunaj u kalkulatoru za janje i odojak na ražnju na Kulinaru.',
        ];

        DB::table('posts')->where('slug', self::SLUG)->update([
            'excerpt' => 'Klasično pečeno prase (odojak) na ražnju: priprema i soljenje dan ranije, blaga faza zagrijavanja, ravnomjerno okretanje i kontrola žara, pa odmor na zraku da kožica ostane hrskava. Za prase od 15 do 20 kg i 4 do 6 sati pečenja.',
            'servings' => 25,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        // Stari tekst je u 2026_12_26_000001_add_recept_prase_s_raznja.php; ponovno ga upiše kad se taj red obriše i pokrene.
    }
};
