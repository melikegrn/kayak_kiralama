# Uludağ Kayak Kiralama

Kayak, snowboard ve kask kiralama ücretini hesaplayan, gün sonu cirosunu gösteren PHP uygulaması.

## Çalıştırma
    php -S localhost:8000
Tarayıcıda `http://localhost:8000`, testler için `http://localhost:8000/testler.php`.
XAMPP kullanıyorsanız klasörü `htdocs` içine koyun.

## Kullanım
Ekipman (1 kayak, 2 snowboard, 3 kask) + süre (s, g, h) + adet + çocuksa c.
Örnek: `1s3` = kayak 3 saat, `2g2c` = çocuk snowboard 2 gün.

## Kontrol listesi
- [x] Ekipman ve süre girilince ücret otomatik çıkıyor
- [x] Çocuk ekipmanında %30 indirim
- [x] Gün sonu kiralama sayısı ve ciro
- [x] Tarife sözlük olarak tutuluyor
- [x] Saatlik ücret `min()` ile günlüğü geçmiyor

## Ekip
- Melike Gören: proje yöneticisi
- Metehan Kızmış: kod
- Ömer Şen: içerik
- Yağmur Akdemir: tasarım
