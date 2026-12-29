<?php
// Kiralamalar ve rezervasyonlar "veri" klasöründe JSON olarak durur. Veritabanı kurmak gerekmez.
// Dosyaların ilk satırındaki "exit", tarayıcıdan açılırsa içeriğin görünmesini engeller.

date_default_timezone_set('Europe/Istanbul');

const KIRALAMALAR = __DIR__ . '/veri/kiralamalar.php';
const REZERVASYONLAR = __DIR__ . '/veri/rezervasyonlar.php';
const KORUMA = "<?php exit; ?>\n";
const REZERVASYON_GUN = 60;    // en fazla kaç gün sonrasına yer ayrılır
const REZERVASYON_SINIR = 500; // aynı anda bekleyebilecek rezervasyon

function listeCoz(string $metin): array
{
    if ($metin === '') return [];
    return json_decode(substr($metin, strlen(KORUMA)), true, 512, JSON_THROW_ON_ERROR);
}

function listeOku(string $yol): array
{
    if (!is_file($yol)) return [];
    $dosya = fopen($yol, 'r');
    flock($dosya, LOCK_SH);
    $metin = stream_get_contents($dosya);
    fclose($dosya);
    return listeCoz($metin);
}

// Dosyayı kilitler, listeyi değiştirir, geri yazar. Kilit sayesinde
// iki kişi aynı anda kaydederse kayıtlar birbirini silmez.
function listeDegistir(string $yol, callable $degisiklik): bool
{
    $dosya = @fopen($yol, 'c+');
    if (!$dosya) return false;
    flock($dosya, LOCK_EX);
    $liste = $degisiklik(listeCoz(stream_get_contents($dosya)));
    $metin = KORUMA . json_encode(array_values($liste), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    rewind($dosya);
    $tamam = fwrite($dosya, $metin) === strlen($metin)
             && ftruncate($dosya, strlen($metin))
             && fflush($dosya);
    fclose($dosya);
    return $tamam;
}

// --- Kiralamalar ---

function kiralamaEkle(array $girdi, int $toplam): bool
{
    $yeni = ['no' => bin2hex(random_bytes(4)), 'zaman' => date('Y-m-d H:i')] + $girdi + ['toplam' => $toplam];
    return listeDegistir(KIRALAMALAR, fn($liste) => [...$liste, $yeni]);
}

function kiralamaSil(string $no): bool
{
    return listeDegistir(KIRALAMALAR, fn($liste) => array_filter($liste, fn($k) => $k['no'] !== $no));
}

function gununKiralamalari(string $gun): array
{
    $liste = array_filter(listeOku(KIRALAMALAR), fn($k) => str_starts_with($k['zaman'], $gun));
    return array_reverse(array_values($liste)); // en yeni üstte
}

// --- Rezervasyonlar ---

// Günü geçmiş rezervasyonlar listeye alınmaz
function gecerliler(array $liste): array
{
    return array_values(array_filter($liste, fn($r) => $r['tarih'] >= date('Y-m-d')));
}

function rezervasyonlariOku(): array
{
    return gecerliler(listeOku(REZERVASYONLAR));
}

// Müşteriye verilecek kodu döndürür. Yer yoksa ya da yazılamazsa null.
function rezervasyonEkle(array $girdi, string $tarih, int $toplam): ?string
{
    $kod = null;
    $yazildi = listeDegistir(REZERVASYONLAR, function ($liste) use ($girdi, $tarih, $toplam, &$kod) {
        $liste = gecerliler($liste);
        if (count($liste) >= REZERVASYON_SINIR) return $liste;
        do {
            $kod = 'K' . random_int(1000, 9999);
        } while (in_array($kod, array_column($liste, 'kod'), true));
        $liste[] = ['kod' => $kod, 'tarih' => $tarih] + $girdi + ['toplam' => $toplam];
        return $liste;
    });
    return $yazildi ? $kod : null;
}

// Rezervasyonu listeden çıkarır ve kiralama olarak kaydeder
function rezervasyonTeslim(string $kod): bool
{
    $bulunan = null;
    $yazildi = listeDegistir(REZERVASYONLAR, function ($liste) use ($kod, &$bulunan) {
        foreach ($liste as $i => $r) {
            if ($r['kod'] === $kod) {
                $bulunan = $r;
                unset($liste[$i]);
            }
        }
        return $liste;
    });
    if (!$yazildi || !$bulunan) return false;
    $toplam = $bulunan['toplam'];
    unset($bulunan['kod'], $bulunan['tarih'], $bulunan['toplam']);
    return kiralamaEkle($bulunan, $toplam);
}

// --- Tarih ---

function tarihOku(mixed $metin): ?string
{
    if (!is_string($metin)) return null;
    $tarih = DateTime::createFromFormat('!Y-m-d', $metin);
    return $tarih && $tarih->format('Y-m-d') === $metin ? $metin : null;
}

function gunAdi(string $gun): string
{
    $aylar = ['Ocak','Şubat','Mart','Nisan','Mayıs','Haziran','Temmuz','Ağustos','Eylül','Ekim','Kasım','Aralık'];
    [$yil, $ay, $g] = explode('-', $gun);
    return (int) $g . ' ' . $aylar[$ay - 1] . ' ' . $yil;
}
