<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 19.12.2026.: fiš paprikaš u kotliću po omjerima vlasnika (po kg ribe: 1 l vode, 70 % šaran, 20 % som, 10 % štuka,
 * ravna žlica soli, velika žlica ljute paprike, velika glavica luka, 1 dl soka od rajčice po litri; 20–25 min).
 * Na korisničkom računu vlasnika, njegova slika. Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'slynetwork@gmail.com';

    private const SLUG = 'fis-paprikas-u-kotlicu';

    public function up(): void
    {
        $userId = DB::table('users')->where('email', self::EMAIL)->value('id');
        if (! $userId || DB::table('posts')->where('slug', self::SLUG)->exists()) {
            return;
        }

        $sastojci = [
            ['1,4', 'kg', 'šarana (70 % ribe)'],
            ['400', 'g', 'soma (20 % ribe)'],
            ['200', 'g', 'štuke (10 % ribe)'],
            ['2', 'l', 'vode (1 l po kg ribe)'],
            ['2', 'kom', 'velike glavice luka (1 po kg ribe)'],
            ['2', 'velike žlice', 'ljute mljevene paprike (1 po kg ribe)'],
            ['2', 'ravne žlice', 'soli (1 po kg ribe)'],
            ['200', 'ml', 'soka od rajčice (1 dl po litri vode)'],
            ['', '', 'ljute feferone ili čili po želji'],
        ];

        $koraci = [
            'Omjer je jednostavan i vrijedi za bilo koju količinu: na 1 kg očišćene ribe ide 1 litra vode, jedna ravna žlica soli, jedna velika žlica ljute paprike, jedna velika glavica luka i 1 dl soka od rajčice na svaku litru vode. Riba je 70 % šaran, 20 % som i 10 % štuka. Ovdje je recept za 2 kg ribe.',
            'Ribu očisti i nareži na odreske debljine 3 do 4 prsta. Šarana možeš zasjeći poprečno svakih pola centimetra, da se sitne kosti razmekšaju dok se kuha. Odreske lagano posoli i ostavi ih sa strane dok pripremiš ostalo.',
            'Luk nareži na tanke polumjesece ili sitno nasjeckaj i stavi ga na dno kotlića. Na luk složi ribu: najdeblje komade šarana i soma na dno, a štuku, koja se najbrže skuha, na vrh.',
            'Ulij vodu, tako da riba bude prekrivena, i dodaj sol. Kotlić stavi na jaku vatru. Kad zakipi, umiješaj ljutu papriku razmućenu u malo vode iz kotlića i dolij sok od rajčice. Ljute feferone dodaj po želji, cijele ako želiš blažu, a izlomljene ako želiš ljuću verziju.',
            'Od trenutka kad zakipi kuhaj najviše 20 do 25 minuta, na jakoj vatri da cijelo vrijeme snažno ključa. Tako se ulje iz ribe i paprike poveže s vodom i paprikaš dobije gustoću bez brašna. Ne miješaj kuhačom jer će se riba raspasti. Umjesto toga povremeno uhvati kotlić i protresi ga ili lagano zavrti.',
            'Makni s vatre, probaj i po potrebi dosoli. Poslužuj odmah, vruće, uz domaće široke rezance (škripavce) preljevene sokom iz kotlića i bijeli kruh za umakanje.',
            'Bolji fiš s temeljcem: od glava, repova i kostiju ribe najprije skuhaj temeljac. Stavi ih u hladnu vodu s jednom glavicom luka i kuhaj lagano sat vremena, pa procijedi. Odreske ribe zatim kuhaj u tom temeljcu umjesto u vodi, kao gore. Paprikaš će biti puniji i gušći.',
        ];

        $kada = Carbon::parse('2026-12-19 15:00:00');
        DB::table('posts')->insert([
            'user_id' => $userId,
            'title' => 'Fiš paprikaš u kotliću (šaran, som i štuka)',
            'slug' => self::SLUG,
            'excerpt' => 'Pravi slavonski i baranjski fiš paprikaš iz kotlića: šaran, som i štuka kuhani na jakoj vatri s lukom, ljutom paprikom i sokom od rajčice, samo 20 do 25 minuta. Uz jednostavan omjer po kilogramu ribe, koji vrijedi za bilo koju količinu.',
            'servings' => 6,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'image' => null,
            'published' => true,
            'published_at' => $kada,
            'created_at' => $kada,
            'updated_at' => $kada,
        ]);

        $izvor = database_path('data/recepti/fis-paprikas.jpg');
        if (is_file($izvor)) {
            Storage::disk('public')->put('posts/recept-fis-paprikas.jpg', file_get_contents($izvor));
            DB::table('posts')->where('slug', self::SLUG)->update(['image' => 'posts/recept-fis-paprikas.jpg']);
        }
    }

    public function down(): void
    {
        DB::table('posts')->where('slug', self::SLUG)->delete();
    }
};
