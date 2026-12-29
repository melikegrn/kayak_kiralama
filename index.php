<?php
require_once __DIR__ . '/fonksiyonlar.php';
date_default_timezone_set('Europe/Istanbul');
$dosya = __DIR__ . '/data/kiralamalar.txt';
$hata = '';
$kod = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kod = trim((string)($_POST['kod'] ?? ''));
    $k = kod_coz($kod);
    $tutar = $k ? ucret_hesapla($k['ekipman'], $k['sure'], $k['adet'], $k['cocuk']) : null;
    if (!$k) {
        $hata = 'Kod anlaşılmadı. Örnek: 1s3 veya 2g2c';
    } elseif ($tutar === null) {
        $hata = 'Bu süre kiralanmıyor. Kask yalnız günlük; saat en fazla 24.';
    } elseif (!kayit_ekle($dosya, strtolower(str_replace(' ', '', $kod)), $tutar)) {
        $hata = 'Kayıt yazılamadı. data klasörünün yazma iznini kontrol edin.';
    } else {
        // Sayfa yenilenince aynı kiralama ikinci kez yazılmasın
        header('Location: index.php?son=' . urlencode(strtolower(str_replace(' ', '', $kod))));
        exit;
    }
}

$son = kod_coz((string)($_GET['son'] ?? ''));
$sonTutar = $son ? ucret_hesapla($son['ekipman'], $son['sure'], $son['adet'], $son['cocuk']) : null;
$ozet = gun_ozeti($dosya, date('Y-m-d'));
function tl($n) { return $n === null ? '–' : number_format($n, fmod($n, 1) ? 2 : 0, ',', '.') . ' TL'; }
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Uludağ Kayak Kiralama</title>
<link rel="stylesheet" href="stil.css">
</head>
<body>
<main>
<h1>Uludağ Kayak Kiralama</h1>

<form method="post">
  <label for="kod">Kiralama kodu</label>
  <input id="kod" name="kod" autofocus autocomplete="off" autocapitalize="off" placeholder="1s3" value="<?= htmlspecialchars($kod) ?>">
  <button>Kirala</button>
</form>
<p>Ekipman (1, 2, 3) + süre (<b>s</b> saat, <b>g</b> gün, <b>h</b> hafta) + kaç tane + çocuksa <b>c</b></p>

<?php if ($hata): ?><p class="hata" role="alert"><?= htmlspecialchars($hata) ?></p><?php endif; ?>
<?php if ($sonTutar !== null): ?>
<p class="sonuc" role="status">
  <?= $TARIFE[$son['ekipman']]['ad'] ?>, <?= $son['adet'] ?> <?= $SURELER[$son['sure']] ?><?= $son['cocuk'] ? ', çocuk' : '' ?>
  <strong><?= tl($sonTutar) ?></strong>
</p>
<?php endif; ?>

<table>
  <tr><th>Tuş</th><th>Saat</th><th>Gün</th><th>Hafta</th></tr>
  <?php foreach ($TARIFE as $no => $e): ?>
  <tr><td><?= $no ?> · <?= $e['ad'] ?></td><td><?= tl($e['s']) ?></td><td><?= tl($e['g']) ?></td><td><?= tl($e['h']) ?></td></tr>
  <?php endforeach; ?>
</table>

<h2>Bugün</h2>
<p><?= $ozet['sayi'] ?> kiralama, toplam ciro <?= tl($ozet['ciro']) ?></p>
</main>
</body>
</html>
