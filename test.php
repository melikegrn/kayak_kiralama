<?php
if (PHP_SAPI !== 'cli') exit; // yalnız komut satırından çalışır
// Fiyat kurallarının testi: php test.php
require __DIR__ . '/fiyat.php';
$d = [ // ekipman, birim, süre, adet, çocuk, beklenen
 ['kayak','saat',1,1,false,150], ['kayak','saat',4,1,false,600], ['kayak','saat',5,1,false,600],
 ['snowboard','saat',3,1,false,540], ['snowboard','saat',4,1,false,700], ['snowboard','saat',8,1,true,490],
 ['kayak','gun',2,1,false,1200], ['kayak','gun',6,1,false,3600], ['kayak','hafta',1,1,true,2100],
 ['kask','gun',1,1,true,35], ['kask','gun',3,2,false,300], ['snowboard','hafta',2,3,false,21000],
];
$hata = 0;
foreach ($d as [$e,$b,$s,$a,$c,$bek]) {
  $t = ucretHesapla($e,$b,$s,$a,$c)['toplam'];
  if ($t !== $bek) $hata++;
  echo $t === $bek ? 'TAMAM ' : 'HATA  ', "$e $s $b x$a", $c ? ' çocuk' : '', " = $t (beklenen $bek)\n";
}
$kotu = [[], ['ekipman'=>'kask','birim'=>'saat','sure'=>1,'adet'=>1], ['ekipman'=>'kayak','birim'=>'saat','sure'=>0,'adet'=>1],
 ['ekipman'=>'kayak','birim'=>'saat','sure'=>99,'adet'=>1], ['ekipman'=>['x'],'birim'=>'saat','sure'=>1,'adet'=>1],
 ['ekipman'=>'kayak','birim'=>'ad','sure'=>1,'adet'=>1], ['ekipman'=>'kayak','birim'=>'saat','sure'=>'2.5','adet'=>1]];
foreach ($kotu as $i => $k) { $ok = girdiOku($k) === null; if (!$ok) $hata++; echo $ok ? 'TAMAM ' : 'HATA  ', "geçersiz giriş $i reddedildi\n"; }
echo $hata ? "$hata HATA\n" : "Hepsi geçti\n"; exit($hata ? 1 : 0);
