<?php
// Personel ekranı: kiralama girişi ve bugünkü rezervasyonların teslimi
require 'fiyat.php';
require 'kayit.php';

$bugun = gununKiralamalari(date('Y-m-d'));
$rezervasyonlar = rezervasyonlariOku();
$bugunku = array_filter($rezervasyonlar, fn($r) => $r['tarih'] === date('Y-m-d'));
$sonraki = count($rezervasyonlar) - count($bugunku);
$sayfa = 'kasa';
require 'ust.php';
?>
<h1>Yeni kiralama</h1>

<form class="kasa" id="kiralama" action="islem.php" method="post" data-kisayol>
  <input type="hidden" name="islem" value="kaydet">
<?php $kisayol = true; $ilkBirim = 'saat'; require 'secimler.php' ?>
</form>

<section class="bugun">
  <h2>Bugünkü rezervasyonlar</h2>
  <?php if ($bugunku): ?>
  <ul class="liste">
    <?php foreach ($bugunku as $r): ?>
    <li>
      <b class="kod"><?= $r['kod'] ?></b>
      <span><?= kiralamaAdi($r) ?></span>
      <b class="tutar"><?= tl($r['toplam']) ?></b>
      <form action="islem.php" method="post">
        <input type="hidden" name="islem" value="teslim">
        <input type="hidden" name="kod" value="<?= $r['kod'] ?>">
        <button type="submit">Teslim et</button>
      </form>
    </li>
    <?php endforeach ?>
  </ul>
  <?php else: ?>
  <p>Bugün için bekleyen rezervasyon yok.</p>
  <?php endif ?>
  <?php if ($sonraki): ?><p class="soluk">Sonraki günler için <?= $sonraki ?> rezervasyon var.</p><?php endif ?>
</section>

<section class="bugun">
  <h2>Bugün</h2>
  <p><b><?= count($bugun) ?></b> kiralama, <b><?= tl(array_sum(array_column($bugun, 'toplam'))) ?></b> ciro. <a href="rapor.php">Gün sonunu aç</a></p>
</section>
</main>
<script src="form.js?v=1"></script>
</body>
</html>
