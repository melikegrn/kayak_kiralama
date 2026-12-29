<?php
// Dükkânın ana sayfası
require 'fiyat.php';
require 'kayit.php';
$sayfa = 'site';
require 'ust.php';
?>
<main>
<section class="giris">
  <img src="foto/hero.jpg" alt="Güneşli havada pistten inen kayakçı" width="2000" height="1333">
  <div class="giris-yazi">
    <h1>Otelden çık, takımını al, kay.</h1>
    <div>
      <p>Uludağ otellerinin yanında kayak, snowboard ve kask kiralıyoruz. Saatlik, günlük ya da haftalık.</p>
      <p class="eylem"><a class="dugme" href="#rezervasyon">Yer ayırt</a> <a href="#fiyatlar">Fiyatlara bak</a></p>
    </div>
  </div>
</section>

<section class="bolum" id="fiyatlar">
  <h2>Kiralama fiyatları</h2>
  <table class="fiyatlar">
    <thead><tr><td></td><th scope="col">Saat</th><th scope="col">Gün</th><th scope="col">Hafta</th></tr></thead>
    <tbody>
    <?php foreach (TARIFE as $t): ?>
    <tr>
      <th scope="row"><?= $t['ad'] ?></th>
      <?php foreach (BIRIMLER as $b => $ad): ?>
      <td data-birim="<?= $ad ?>"><?= isset($t[$b]) ? tl($t[$b]) : '<span aria-label="yok">–</span>' ?></td>
      <?php endforeach ?>
    </tr>
    <?php endforeach ?>
    </tbody>
  </table>
  <div class="kurallar">
    <p><b>Çocuklara %<?= COCUK_INDIRIMI ?> indirim</b>Bütün ekipmanlarda ve bütün sürelerde geçerli.</p>
    <p><b>Saatlik ücret günlüğü geçmez</b>Saatlik aldınız ama uzun kaydınız, en fazla günlük fiyatı ödersiniz.</p>
  </div>
</section>

<section class="rezervasyon" id="rezervasyon">
  <div class="bolum">
    <h2>Yerinizi ayırtın</h2>
    <p class="aciklama">Ad ya da telefon istemiyoruz. Size bir kod veriyoruz, dükkânda onu söylüyorsunuz.</p>
    <?= $mesaj ?>
    <form class="kasa" id="kiralama" action="islem.php" method="post">
      <input type="hidden" name="islem" value="rezerve">
<?php $kisayol = false; $ilkBirim = 'gun'; require 'secimler.php' ?>
    </form>
  </div>
</section>

<section class="adimlar">
  <img src="foto/teleferik.jpg" alt="Dışına kayaklar dizilmiş mavi teleferik kabini" width="2000" height="1333" loading="lazy">
  <div>
    <h2>Sabah sırada beklemeyin</h2>
    <ol>
      <li><b>Akşamdan yer ayırtın.</b> Ekipmanı ve süreyi seçin, ücreti baştan görün.</li>
      <li><b>Kodunuzu söyleyin.</b> Rezervasyonunuz kasada hazır, yeniden sormuyoruz.</li>
      <li><b>Ekipmanı deneyip çıkın.</b> Ödeme dükkânda, ekipmanı alırken.</li>
    </ol>
  </div>
</section>

<section class="bolum sorular" id="sorular">
  <h2>Sık sorulanlar</h2>
  <div>
    <details open><summary>Kayak mı, snowboard mu?</summary><p>İlk gün kayakta ayakta durmak genelde daha kolaydır, çünkü iki ayağınız ayrıdır. Snowboard’da ilk gün daha çok düşülür. Kararsızsanız ikisini de birer saat deneyebilirsiniz.</p></details>
    <details><summary>Saatlik aldım, uzun sürdü. Ne öderim?</summary><p>En fazla günlük fiyatı. Örneğin snowboard’da 5 saat <?= tl(5 * TARIFE['snowboard']['saat']) ?> ederdi, siz <?= tl(TARIFE['snowboard']['gun']) ?> ödersiniz.</p></details>
    <details><summary>Kaç günden sonra haftalık daha uygun?</summary><p>6 gün ve üzeri kiralamada haftalık fiyat günlükten ucuza gelir. Formda bunu size de hatırlatıyoruz.</p></details>
    <details><summary>Çocuk indirimi kaskta da var mı?</summary><p>Var. Günlük <?= tl(TARIFE['kask']['gun']) ?> olan kask, çocuklar için <?= tl(ucretHesapla('kask', 'gun', 1, 1, true)['toplam']) ?>.</p></details>
    <details><summary>Rezervasyon yapmadan gelebilir miyim?</summary><p>Evet, doğrudan dükkâna gelebilirsiniz. Rezervasyon, işlemin daha kısa sürmesi için.</p></details>
  </div>
</section>

<section class="ulasim" id="ulasim">
  <img src="foto/pist.jpg" alt="Karlı ağaçların önünde, düzlenmiş pistte kırmızı kayaklar" width="2000" height="1125" loading="lazy">
  <div>
    <h2>Oteller bölgesindeyiz</h2>
    <p><b>Teleferikle</b>Bursa’da Teferrüç istasyonundan binin, Oteller durağında inin. Rüzgârlı havada çalışmayabilir, çıkmadan kontrol edin.</p>
    <p><b>Arabayla</b>Bursa merkezden Uludağ yolunu izleyin. Kışın kar lastiği takın, yanınıza zincir alın.</p>
    <a class="dugme" href="https://www.google.com/maps/search/?api=1&query=Uluda%C4%9F+Kayak+Merkezi" target="_blank" rel="noopener">Haritada aç</a>
  </div>
</section>
</main>
<script src="form.js?v=1"></script>
<?php require 'alt.php' ?>
