# Uludağ Kayak Kiralama

Kayak, snowboard ve kask kiralama ücretini hesaplayan, gün sonu cirosunu gösteren PHP uygulaması.

## Çalıştırma
   http://localhost/kayak-kiralama/

   .örnek
   1. Depoyu indirin (Code > Download ZIP) ve zip'i açın.
2. Klasörün adını `kayak-kiralama` yapıp `C:\xampp\htdocs\` içine koyun.
3. XAMPP'te Apache'yi başlatın.
4. Tarayıcıda `http://localhost/kayak-kiralama/` adresini açın.

Testler: `http://localhost/kayak-kiralama/testler.php`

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
