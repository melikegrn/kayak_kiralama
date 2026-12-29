<?php
// Dükkânın bütün fiyat kuralları bu dosyada. Fiyat değişirse yalnız TARIFE değişir.

const TARIFE = [
    'kayak'     => ['ad' => 'Kayak takımı', 'saat' => 150, 'gun' => 600, 'hafta' => 3000],
    'snowboard' => ['ad' => 'Snowboard',    'saat' => 180, 'gun' => 700, 'hafta' => 3500],
    'kask'      => ['ad' => 'Kask',         'gun' => 50],
];

const BIRIMLER = ['saat' => 'saat', 'gun' => 'gün', 'hafta' => 'hafta'];

// Yanlışlıkla 100 saat girilmesin diye üst sınırlar
const EN_FAZLA = ['saat' => 10, 'gun' => 30, 'hafta' => 12, 'adet' => 20];

const COCUK_INDIRIMI = 30; // yüzde

function ucretHesapla(string $ekipman, string $birim, int $sure, int $adet, bool $cocuk): array
{
    $tarife = TARIFE[$ekipman];
    $birUcret = $tarife[$birim] * $sure;
    $tavan = false;

    // Saatlik ücret, günlük ücreti hiçbir zaman geçmez
    if ($birim === 'saat') {
        $tavan = $birUcret > $tarife['gun'];
        $birUcret = min($birUcret, $tarife['gun']);
    }

    $araToplam = $birUcret * $adet;
    $indirim = $cocuk ? (int) round($araToplam * COCUK_INDIRIMI / 100) : 0;

    return [
        'araToplam' => $araToplam,
        'indirim'   => $indirim,
        'toplam'    => $araToplam - $indirim,
        'tavan'     => $tavan,
        // 6 gün kayak 3.600 TL, 1 hafta 3.000 TL: çalışana haber verelim
        'haftaUcuz' => $birim === 'gun' && $sure <= 7
                       && isset($tarife['hafta']) && $birUcret > $tarife['hafta'],
    ];
}

// Formdan gelen bilgiyi kontrol eder. Geçersizse null döner.
function girdiOku(array $form): ?array
{
    $ekipman = $form['ekipman'] ?? '';
    $birim   = $form['birim'] ?? '';
    if (!is_string($ekipman) || !is_string($birim)) return null;
    if (!isset(TARIFE[$ekipman], BIRIMLER[$birim], TARIFE[$ekipman][$birim])) return null;

    $sure = tamSayi($form['sure'] ?? null, EN_FAZLA[$birim]);
    $adet = tamSayi($form['adet'] ?? null, EN_FAZLA['adet']);
    if ($sure === null || $adet === null) return null;

    return [
        'ekipman' => $ekipman,
        'birim'   => $birim,
        'sure'    => $sure,
        'adet'    => $adet,
        'cocuk'   => ($form['cocuk'] ?? '') === '1',
    ];
}

function tamSayi(mixed $deger, int $enFazla): ?int
{
    $sayi = filter_var($deger, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => $enFazla]]);
    return $sayi === false ? null : $sayi;
}

function tl(int $tutar): string
{
    return number_format($tutar, 0, ',', '.') . ' TL';
}

// Örnek: "2 × Snowboard, 5 saat, çocuk"
function kiralamaAdi(array $k): string
{
    return ($k['adet'] > 1 ? $k['adet'] . ' × ' : '') . TARIFE[$k['ekipman']]['ad']
         . ', ' . $k['sure'] . ' ' . BIRIMLER[$k['birim']] . ($k['cocuk'] ? ', çocuk' : '');
}
