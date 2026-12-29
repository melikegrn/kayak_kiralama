<?php
// Ekipman, süre, kişi ve adet seçimi. Hem müşterinin rezervasyon formu
// hem de personelin kasa ekranı bunu kullanır.
// $kisayol: kasada klavye kısayolları görünür. $ilkBirim: açılışta seçili süre türü.
$ilk = ucretHesapla('kayak', $ilkBirim, 1, 1, false);
?>
  <div class="secimler">
    <fieldset>
      <legend>Ekipman</legend>
      <div class="secenekler ekipman">
        <?php $tus = 1; foreach (TARIFE as $kod => $t): ?>
        <label class="secenek">
          <input type="radio" name="ekipman" value="<?= $kod ?>" data-tus="<?= $tus ?>"
                 data-birimler="<?= implode(' ', array_keys(array_intersect_key(BIRIMLER, $t))) ?>"<?= $tus === 1 ? ' checked' : '' ?>>
          <span class="kutu">
            <b><?= $t['ad'] ?></b>
            <?php foreach (BIRIMLER as $b => $birimAdi): if (isset($t[$b])): ?>
            <small><?= tl($t[$b]) ?> / <?= $birimAdi ?></small>
            <?php endif; endforeach ?>
            <?php if ($kisayol): ?><kbd><?= $tus ?></kbd><?php endif; $tus++ ?>
          </span>
        </label>
        <?php endforeach ?>
      </div>
    </fieldset>

    <fieldset>
      <legend>Süre</legend>
      <div class="sure-satiri">
        <div class="secenekler">
          <?php foreach (['saat' => ['Saatlik', 'S'], 'gun' => ['Günlük', 'G'], 'hafta' => ['Haftalık', 'H']] as $kod => [$ad, $harf]): ?>
          <label class="secenek">
            <input type="radio" name="birim" value="<?= $kod ?>" data-tus="<?= strtolower($harf) ?>"
                   data-ad="<?= BIRIMLER[$kod] ?>" data-en-fazla="<?= EN_FAZLA[$kod] ?>"<?= $kod === $ilkBirim ? ' checked' : '' ?>>
            <span class="kutu"><b><?= $ad ?></b><?php if ($kisayol): ?><kbd><?= $harf ?></kbd><?php endif ?></span>
          </label>
          <?php endforeach ?>
        </div>
        <div class="sayac">
          <button type="button" data-hedef="sure" data-adim="-1" aria-label="Süreyi azalt">−</button>
          <label><input type="number" id="sure" name="sure" value="1" min="1" max="<?= EN_FAZLA[$ilkBirim] ?>" inputmode="numeric" required aria-label="Süre"><span id="sure-birim"><?= BIRIMLER[$ilkBirim] ?></span></label>
          <button type="button" data-hedef="sure" data-adim="1" aria-label="Süreyi artır">+</button>
        </div>
      </div>
    </fieldset>

    <div class="ikili">
      <fieldset>
        <legend>Kime</legend>
        <div class="secenekler">
          <label class="secenek"><input type="radio" name="cocuk" value="0" checked><span class="kutu"><b>Yetişkin</b></span></label>
          <label class="secenek"><input type="radio" name="cocuk" value="1"><span class="kutu"><b>Çocuk</b><small>%<?= COCUK_INDIRIMI ?> indirim</small><?php if ($kisayol): ?><kbd>C</kbd><?php endif ?></span></label>
        </div>
      </fieldset>
      <fieldset>
        <legend>Adet</legend>
        <div class="sayac">
          <button type="button" data-hedef="adet" data-adim="-1" aria-label="Adedi azalt">−</button>
          <label><input type="number" id="adet" name="adet" value="1" min="1" max="<?= EN_FAZLA['adet'] ?>" inputmode="numeric" required aria-label="Adet"><span>adet</span></label>
          <button type="button" data-hedef="adet" data-adim="1" aria-label="Adedi artır">+</button>
        </div>
      </fieldset>
    </div>
  </div>

  <aside class="fis">
    <p class="fis-ozet" id="ozet">Kayak takımı, 1 <?= BIRIMLER[$ilkBirim] ?></p>
    <p class="fis-tutar" id="toplam" aria-live="polite"><?= tl($ilk['toplam']) ?></p>
    <dl id="indirim-satiri" hidden>
      <div><dt>Ara toplam</dt><dd id="ara-toplam"></dd></div>
      <div><dt>Çocuk indirimi</dt><dd id="indirim"></dd></div>
    </dl>
    <p class="fis-not" id="not" hidden></p>
    <?php if (!$kisayol): ?>
    <label class="tarih-sec">Alacağınız gün
      <input type="date" name="tarih" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d', strtotime('+' . REZERVASYON_GUN . ' days')) ?>" required>
    </label>
    <?php endif ?>
    <button class="kaydet" type="submit"><?= $kisayol ? 'Kaydet <kbd>Enter</kbd>' : 'Yer ayırt' ?></button>
  </aside>
