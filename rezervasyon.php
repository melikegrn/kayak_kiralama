<?php
// Müşteri yer ayırttıktan sonra gördüğü sayfa
require 'fiyat.php';
require 'kayit.php';

$rezervasyon = null;
foreach (rezervasyonlariOku() as $r) {
    if ($r['kod'] === ($_GET['kod'] ?? '')) $rezervasyon = $r;
}
if (!$rezervasyon) http_response_code(404);
$sayfa = 'kod';
require 'ust.php';
?>
<main class="onay">
<?php if ($rezervasyon): ?>
  <h1>Yeriniz ayrıldı</h1>
  <p>Dükkânda bu kodu söyleyin:</p>
  <p class="buyuk-kod"><?= $rezervasyon['kod'] ?></p>
  <dl>
    <div><dt>Ekipman</dt><dd><?= kiralamaAdi($rezervasyon) ?></dd></div>
    <div><dt>Gün</dt><dd><?= gunAdi($rezervasyon['tarih']) ?></dd></div>
    <div><dt>Dükkânda ödenecek</dt><dd><?= tl($rezervasyon['toplam']) ?></dd></div>
  </dl>
  <p>Kodun ekran görüntüsünü alın. <a href="index.php#rezervasyon">Bir ekipman daha ekleyin</a></p>
<?php else: ?>
  <h1>Rezervasyon bulunamadı</h1>
  <p>Kod yanlış olabilir, günü geçmiş ya da ekipman teslim alınmış olabilir. <a href="index.php#rezervasyon">Yeni rezervasyon yapın</a></p>
<?php endif ?>
</main>
<?php require 'alt.php' ?>
