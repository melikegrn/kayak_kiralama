<?php
// Her sayfanın üst kısmı. $sayfa: 'site', 'kod', 'kasa' ya da 'rapor'
$basliklar = [
    'site'  => 'Uludağ Kayak Kiralama',
    'kod'   => 'Rezervasyonunuz · Uludağ Kayak Kiralama',
    'kasa'  => 'Yeni kiralama · Personel',
    'rapor' => 'Gün sonu · Personel',
];
$mesajlar = [
    'kaydedildi' => ['iyi', 'Kiralama kaydedildi.'],
    'teslim'     => ['iyi', 'Rezervasyon teslim edildi, kiralama kaydedildi.'],
    'silindi'    => ['iyi', 'Kiralama silindi.'],
    'gecersiz'   => ['kotu', 'Kaydedilmedi. Ekipmanı, süreyi ve tarihi kontrol edip yeniden deneyin.'],
    'bulunamadi' => ['kotu', 'Bu rezervasyon listede yok. Daha önce teslim edilmiş olabilir.'],
    'alinamadi'  => ['kotu', 'Rezervasyon alınamadı. Biraz sonra yeniden deneyin.'],
    'yazilamadi' => ['kotu', 'Kaydedilemedi. Sunucudaki “veri” klasörüne yazma izni verin.'],
];
$durum = $_GET['durum'] ?? '';
$mesaj = is_string($durum) && isset($mesajlar[$durum])
    ? '<p class="mesaj ' . $mesajlar[$durum][0] . '" role="status">' . $mesajlar[$durum][1] . '</p>' : '';
$personel = $sayfa === 'kasa' || $sayfa === 'rapor';
$ana = $sayfa === 'site' ? '' : 'index.php';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $basliklar[$sayfa] ?></title>
<?php if ($sayfa === 'site'): ?>
<meta name="description" content="Uludağ otellerinin yanında kayak, snowboard ve kask kiralama. Saatlik, günlük ve haftalık fiyatlar, internetten yer ayırtma.">
<link rel="preload" as="image" href="foto/hero.jpg">
<?php else: ?>
<meta name="robots" content="noindex">
<?php endif ?>
<link rel="icon" href="ikon.svg" type="image/svg+xml">
<link rel="stylesheet" href="stil.css?v=3">
<?php if (!$personel): ?><link rel="stylesheet" href="site.css?v=2"><?php endif ?>
</head>
<body class="s-<?= $sayfa ?>">
<header class="ust">
  <a class="marka" href="<?= $personel ? 'kasa.php' : 'index.php' ?>"><img src="ikon.svg" alt="" width="40" height="40">Uludağ Kayak Kiralama</a>
  <nav>
    <?php if ($personel): ?>
    <a href="kasa.php"<?= $sayfa === 'kasa' ? ' aria-current="page"' : '' ?>>Yeni kiralama</a>
    <a href="rapor.php"<?= $sayfa === 'rapor' ? ' aria-current="page"' : '' ?>>Gün sonu</a>
    <a href="index.php">Siteye dön</a>
    <?php else: ?>
    <a href="<?= $ana ?>#fiyatlar">Fiyatlar</a>
    <a href="<?= $ana ?>#sorular">Sık sorulanlar</a>
    <a href="<?= $ana ?>#ulasim">Ulaşım</a>
    <a class="dolu" href="<?= $ana ?>#rezervasyon">Yer ayırt</a>
    <?php endif ?>
  </nav>
</header>
<?php if ($personel): ?><main><?= $mesaj ?><?php endif ?>
