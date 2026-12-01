<?php
$all = [];
foreach (file(($argv[3] ?? __DIR__.'/all.tsv'), FILE_IGNORE_NEW_LINES) as $l) { $p = explode("\t", $l); $all[$p[1]] = $p; }
$miss = 0; $out = [];
foreach (file(__DIR__.'/lista.txt', FILE_IGNORE_NEW_LINES) as $l) {
    if ($l === '' || $l[0] === '#') continue;
    [$k, $hr, $d] = explode('|', $l);
    if (!isset($all[$d])) {
        $miss++; echo "MISS: $hr | $d\n";
        $w = preg_split('/[ ,]+/', $d); $q = strtolower($w[0]).'.*'.strtolower($w[1] ?? '');
        $c = 0; foreach ($all as $desc => $_) { if (preg_match('~^'.preg_quote(strtolower($w[0]), '~').',? .*'.preg_quote(strtolower($w[1] ?? ''), '~').'~', strtolower($desc)) && $c++ < 6) echo "     ? $desc\n"; }
        continue;
    }
    if ($all[$d][2] === '' || $all[$d][3] === '') echo "EMPTY: $hr | $d | ".implode(' ', array_slice($all[$d], 2))."\n";
    $out[] = [$k, $hr, $all[$d]];
}
echo "miss $miss, ok ".count($out)."\n";
if (($argv[1] ?? '') === 'out') {
    $kat = [];
    foreach ($out as [$k, $hr, $p]) {
        $r = fn ($v) => $v === '' ? null : round((float) $v, 1);
        $kat[$k][] = ['n' => $hr, 'kcal' => (int) round((float) $p[2]), 'uh' => $r($p[3]), 'sec' => $r($p[4]), 'vl' => $r($p[5]), 'prot' => $r($p[6]), 'mast' => $r($p[7]), 'fdc' => (int) $p[0]];
    }
    file_put_contents($argv[2], "<?php\n\n// Nutritivne vrijednosti na 100 g (pića na 100 ml ≈ 100 g). Izvor: USDA FoodData Central, SR Legacy (javna domena). Generirano skriptom, ne uređivati ručno.\nreturn ".var_export($kat, true).";\n");
}
