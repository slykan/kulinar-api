<?php
/**
 * Slike za dijeljenje kalkulatora (og:image 1200×630) → public/og/kalkulatori/{slug}.png
 * Pokretanje (lokalno, pa commit): php tools/og-kalkulatori.php
 * Naziv i opis iz SiteController::KALKULATORI; font DejaVu (resources/fonts, slobodna licenca).
 */
require __DIR__.'/../vendor/autoload.php';

$kalk = (new ReflectionClass(\App\Http\Controllers\SiteController::class))->getConstant('KALKULATORI');
$fB = __DIR__.'/../resources/fonts/DejaVuSans-Bold.ttf';
$fR = __DIR__.'/../resources/fonts/DejaVuSans.ttf';
// ikona aplikacije: lokalno iz Flutter weba (na serveru je u public/icons, a u repou nije)
$ikona = imagecreatefrompng(getenv('KULINAR_IKONA') ?: 'C:/Users/Korisnik/Desktop/CLAUDE/kulinar.app/web/icons/Icon-192.png');
$izlaz = __DIR__.'/../public/og/kalkulatori';
@mkdir($izlaz, 0775, true);

/** Prelamanje teksta u retke zadane širine. */
function retci(string $t, string $font, float $vel, int $sirina): array
{
    $r = [];
    $red = '';
    foreach (preg_split('/\s+/u', trim($t)) as $rijec) {
        $proba = $red === '' ? $rijec : $red.' '.$rijec;
        $b = imagettfbbox($vel, 0, $font, $proba);
        if ($b[2] - $b[0] > $sirina && $red !== '') {
            $r[] = $red;
            $red = $rijec;
        } else {
            $red = $proba;
        }
    }
    if ($red !== '') {
        $r[] = $red;
    }

    return $r;
}

foreach ($kalk as $slug => $k) {
    $im = imagecreatetruecolor(1200, 630);
    imagesavealpha($im, true);
    $bg = imagecolorallocate($im, 24, 24, 24);
    $kartica = imagecolorallocate($im, 36, 36, 36);
    $nar = imagecolorallocate($im, 232, 93, 4);
    $bijela = imagecolorallocate($im, 242, 239, 233);
    $siva = imagecolorallocate($im, 181, 174, 164);
    imagefilledrectangle($im, 0, 0, 1200, 630, $bg);

    // narančasti sjaj u kutu i traka lijevo
    for ($i = 0; $i < 28; $i++) {
        $c = imagecolorallocatealpha($im, 232, 93, 4, 123);
        imagefilledellipse($im, 1200, 0, 760 - $i * 24, 760 - $i * 24, $c);
    }
    imagefilledrectangle($im, 0, 0, 14, 630, $nar);

    // logo + Kulinar.app
    imagecopyresampled($im, $ikona, 70, 60, 0, 0, 72, 72, imagesx($ikona), imagesy($ikona));
    imagettftext($im, 30, 0, 160, 110, $bijela, $fB, 'Kulinar');
    $b = imagettfbbox(30, 0, $fB, 'Kulinar');
    imagettftext($im, 30, 0, 160 + $b[2] - $b[0], 110, $nar, $fB, '.app');

    // oznaka KALKULATOR
    imagettftext($im, 19, 0, 72, 205, $nar, $fB, 'KALKULATOR');

    // naslov
    $y = 285;
    $vel = 54;
    $naslov = retci($k['naziv'], $fB, $vel, 1040);
    if (count($naslov) > 2) {
        $vel = 44;
        $naslov = retci($k['naziv'], $fB, $vel, 1040);
    }
    foreach ($naslov as $red) {
        imagettftext($im, $vel, 0, 70, $y, $bijela, $fB, $red);
        $y += (int) ($vel * 1.35);
    }

    // opis (najviše 3 retka)
    $y += 18;
    $opis = retci($k['opis'], $fR, 25, 1040);
    if (count($opis) > 3) {
        $opis = array_slice($opis, 0, 3);
        $opis[2] = rtrim($opis[2], ' ,.').'…';
    }
    foreach ($opis as $red) {
        imagettftext($im, 25, 0, 72, $y, $siva, $fR, $red);
        $y += 40;
    }

    // dno: adresa
    imagettftext($im, 21, 0, 72, 585, $siva, $fR, 'kulinar.app/kalkulatori/'.$slug);

    imagepng($im, "$izlaz/$slug.png", 9);
    echo "$slug\n";
}
