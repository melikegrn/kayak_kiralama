<?php
require_once __DIR__ . '/fonksiyonlar.php';
header('Content-Type: text/plain; charset=utf-8');

function test(string $ad, $beklenen, $gelen): void {
    echo ($beklenen === $gelen ? '✓ ' : '✗ ') . $ad . "\n";
}
test('kod_coz çocuk', true, kod_coz('1s3c')['cocuk']);
test('kod_coz hatalı', null, kod_coz('9x1'));
test('kayak 3 saat', 450.0, ucret_hesapla('1','s',3,false));
test('snowboard 5 saat günlüğü geçmez', 700.0, ucret_hesapla('2','s',5,false));
test('çocuk kayak 1 gün', 420.0, ucret_hesapla('1','g',1,true));
test('kask saatlik yok', null, ucret_hesapla('3','s',1,false));

$gecici = tempnam(sys_get_temp_dir(), 'k');
test('kayit_ekle birinci', true, kayit_ekle($gecici, '1g1', 600));
test('kayit_ekle ikinci', true, kayit_ekle($gecici, '3g1', 50));
test('gun_ozeti bugün', ['sayi'=>2,'ciro'=>650.0], gun_ozeti($gecici, date('Y-m-d')));
test('gun_ozeti boş gün', ['sayi'=>0,'ciro'=>0.0], gun_ozeti($gecici, '2000-01-01'));
unlink($gecici);
