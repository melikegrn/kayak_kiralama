<?php
require 'fiyat.php';
require 'kayit.php';

// Adresteki tarih geçerli değilse bugünü göster
$gun = tarihOku($_GET['gun'] ?? null) ?? date('Y-m-d');

$kiralamalar = gununKiralamalari($gun);
$ciro = array_sum(array_column($kiralamalar, 'toplam'));

// Ekipmana göre dağılım
$dagilim = [];
foreach (TARIFE as $kod => $t) $dagilim[$kod] = ['adet' => 0, 'ciro' => 0];
foreach ($kiralamalar as $k) {
    $dagilim[$k['ekipman']]['adet'] += $k['adet'];
    $dagilim[$k['ekipman']]['ciro'] += $k['toplam'];
}

$baslik = gunAdi($gun);
$sayfa = 'rapor';
require 'ust.php';
?>
<div class="baslik-satiri">
  <h1>Gün sonu, <?= $baslik ?></h1>
  <form class="tarih" method="get">
    <label for="gun">Başka gün</label>
    <input type="date" id="gun" name="gun" value="<?= $gun ?>" max="<?= date('Y-m-d') ?>">
    <button type="submit">Göster</button>
  </form>
</div>

<div class="rakamlar">
  <p><span>Toplam ciro</span><b><?= tl($ciro) ?></b></p>
  <p><span>Kiralama</span><b><?= count($kiralamalar) ?></b></p>
  <p><span>Verilen parça</span><b><?= array_sum(array_column($kiralamalar, 'adet')) ?></b></p>
</div>

<?php if (!$kiralamalar): ?>
<p class="bos">Bu günde kayıtlı kiralama yok. <a href="kasa.php">Yeni kiralama gir</a></p>
<?php else: ?>
<section class="panel">
  <h2>Ekipmana göre</h2>
  <?php foreach ($dagilim as $kod => $d): ?>
  <div class="cubuk">
    <span><?= TARIFE[$kod]['ad'] ?></span>
    <span class="yol"><i style="width:<?= round($d['ciro'] / $ciro * 100) ?>%"></i></span>
    <span><?= $d['adet'] ?> adet</span>
    <b><?= tl($d['ciro']) ?></b>
  </div>
  <?php endforeach ?>
</section>

<section class="panel">
  <h2>Kiralamalar</h2>
  <ul class="liste">
    <?php foreach ($kiralamalar as $k): ?>
    <li>
      <time><?= substr($k['zaman'], 11) ?></time>
      <span><?= kiralamaAdi($k) ?></span>
      <b class="tutar"><?= tl($k['toplam']) ?></b>
      <form action="islem.php" method="post" onsubmit="return confirm('Bu kiralama silinsin mi?')">
        <input type="hidden" name="islem" value="iptal">
        <input type="hidden" name="gun" value="<?= $gun ?>">
        <input type="hidden" name="no" value="<?= htmlspecialchars($k['no']) ?>">
        <button type="submit">Sil</button>
      </form>
    </li>
    <?php endforeach ?>
  </ul>
</section>
<?php endif ?>
</main>
</body>
</html>
