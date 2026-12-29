<?php
// Bütün kaydetme işlemleri. İş bitince başka sayfaya yönlendirir;
// böylece sayfa yenilenince aynı işlem ikinci kez yapılmaz.
require 'fiyat.php';
require 'kayit.php';

function git(string $adres): never
{
    header("Location: $adres");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') git('index.php');

switch ($_POST['islem'] ?? '') {
    // Müşteri: yer ayırtma
    case 'rezerve':
        $girdi = girdiOku($_POST);
        $tarih = tarihOku($_POST['tarih'] ?? null);
        $sonGun = date('Y-m-d', strtotime('+' . REZERVASYON_GUN . ' days'));
        if (!$girdi || !$tarih || $tarih < date('Y-m-d') || $tarih > $sonGun) git('index.php?durum=gecersiz#rezervasyon');
        $kod = rezervasyonEkle($girdi, $tarih, ucretHesapla(...$girdi)['toplam']);
        git($kod ? "rezervasyon.php?kod=$kod" : 'index.php?durum=alinamadi#rezervasyon');

    // Personel: kasadan kiralama. Ücret tarayıcıdan alınmaz, burada yeniden hesaplanır.
    case 'kaydet':
        $girdi = girdiOku($_POST);
        if (!$girdi) git('kasa.php?durum=gecersiz');
        $tamam = kiralamaEkle($girdi, ucretHesapla(...$girdi)['toplam']);
        git('kasa.php?durum=' . ($tamam ? 'kaydedildi' : 'yazilamadi'));

    // Personel: rezervasyonu olan müşteri geldi
    case 'teslim':
        $kod = $_POST['kod'] ?? '';
        $tamam = is_string($kod) && rezervasyonTeslim($kod);
        git('kasa.php?durum=' . ($tamam ? 'teslim' : 'bulunamadi'));

    // Personel: yanlış kaydı silme
    case 'iptal':
        $no = $_POST['no'] ?? '';
        $tamam = is_string($no) && kiralamaSil($no);
        git('rapor.php?gun=' . (tarihOku($_POST['gun'] ?? null) ?? '') . '&durum=' . ($tamam ? 'silindi' : 'yazilamadi'));
}

git('index.php');
