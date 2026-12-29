<?php
require_once __DIR__ . '/tarife.php';

// "1s3c" => ekipman 1, saat, 3 adet süre, çocuk. Hatalıysa null.
function kod_coz(string $kod): ?array {
    $kod = strtolower(str_replace(' ', '', $kod));
    if (!preg_match('/^([123])([sgh])([1-9]\d?)(c?)$/', $kod, $m)) return null;
    return ['ekipman' => $m[1], 'sure' => $m[2], 'adet' => (int)$m[3], 'cocuk' => $m[4] === 'c'];
}

// Ücreti TL olarak döndürür; o süre kiralanmıyorsa null.
function ucret_hesapla(string $ekipman, string $sure, int $adet, bool $cocuk): ?float {
    global $TARIFE;
    $fiyat = $TARIFE[$ekipman][$sure] ?? null;
    if ($fiyat === null || $adet < 1) return null;
    if ($sure === 's' && $adet > 24) return null;
    $tutar = $fiyat * $adet;
    // Saatlik ücret günlük fiyatı geçmesin
    if ($sure === 's') $tutar = min($tutar, $TARIFE[$ekipman]['g']);
    if ($cocuk) $tutar *= 1 - COCUK_INDIRIMI;
    return round($tutar, 2);
}

function kayit_ekle(string $dosya, string $kod, float $tutar): bool {
    $satir = date('Y-m-d') . ";$kod;$tutar\n";
    return file_put_contents($dosya, $satir, FILE_APPEND | LOCK_EX) !== false;
}

// Verilen günün kiralama sayısı ve cirosu
function gun_ozeti(string $dosya, string $tarih): array {
    $sayi = 0; $ciro = 0.0;
    $satirlar = is_file($dosya) ? file($dosya, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
    foreach ($satirlar as $s) {
        $p = explode(';', $s);
        if (count($p) === 3 && $p[0] === $tarih) { $sayi++; $ciro += (float)$p[2]; }
    }
    return ['sayi' => $sayi, 'ciro' => $ciro];
}
