<?php
$ids=[1008=>'kcal',1005=>'uh',2000=>'sec',1079=>'vl',1003=>'prot',1004=>'mast'];
$n=[];$f=fopen('food_nutrient.csv','r');fgetcsv($f,0,',','"','');
while($r=fgetcsv($f,0,',','"','')){ if(isset($ids[$r[2]])) $n[$r[1]][$ids[$r[2]]]=$r[3]; }
$f=fopen('food.csv','r');fgetcsv($f,0,',','"','');$o=fopen('../all.tsv','w');
while($r=fgetcsv($f,0,',','"','')){ $x=$n[$r[0]]??[]; fwrite($o,implode("\t",[$r[0],$r[2],$x['kcal']??'',$x['uh']??'',$x['sec']??'',$x['vl']??'',$x['prot']??'',$x['mast']??''])."\n"); }
