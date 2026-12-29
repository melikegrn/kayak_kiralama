# Uludağ Kayak Kiralama

Uludağ'da kayak, snowboard ve kask kiralayan bir dükkân için hazırladığımız PHP sitesi. Okul projesidir, gerçek kiralama yapılmaz.

**Canlı site:** https://omersenim.info

![Ana sayfa](ekran/ana-sayfa.jpg)

## Neler var

**Müşteri için**
- Saatlik, günlük ve haftalık fiyatlar
- Ücreti anında gösteren rezervasyon formu
- Ad ve telefon istemeden rezervasyon: müşteriye bir kod verilir

**Personel için**
- Klavye kısayollu kasa ekranı (`1` `2` `3` ekipman, `S` `G` `H` süre, `C` çocuk, `Enter` kaydet)
- Bugünkü rezervasyonları tek tuşla teslim etme
- Gün sonunda kiralama sayısı ve toplam ciro

| Kasa | Gün sonu |
|---|---|
| ![Kasa ekranı](ekran/kasa.jpg) | ![Gün sonu ekranı](ekran/gun-sonu.jpg) |

## Fiyat kuralları

| Ekipman | Saat | Gün | Hafta |
|---|---|---|---|
| Kayak takımı | 150 TL | 600 TL | 3.000 TL |
| Snowboard | 180 TL | 700 TL | 3.500 TL |
| Kask | – | 50 TL | – |

- Çocuk ekipmanında %30 indirim var.
- Saatlik ücret günlük fiyatı geçmez. Bunu `min()` sağlar: snowboard 5 saat 900 TL değil, 700 TL.
- Tarife, `fiyat.php` içinde sözlük (ilişkisel dizi) olarak durur.

## Çalıştırma

1. **Code > Download ZIP** ile indirin.
2. Klasörü `C:\xampp\htdocs\kayak_kiralama` olarak kopyalayın.
3. XAMPP'te Apache'yi başlatın.
4. `http://localhost/kayak_kiralama/` adresini açın.

Veritabanı gerekmez. Fiyat testleri için: `php test.php`

## Dosyalar

| Dosya | Görevi |
|---|---|
| `index.php` | Ana sayfa ve rezervasyon formu |
| `rezervasyon.php` | Müşteriye kodunu gösteren sayfa |
| `kasa.php` | Personelin kasa ekranı |
| `rapor.php` | Gün sonu raporu |
| `fiyat.php` | Tarife ve ücret hesabı |
| `kayit.php` | Kayıtları `veri/` klasörüne JSON olarak yazar |
| `islem.php` | Formlardan gelen kaydetme, teslim ve silme işlemleri |

## Eksikler

Personel ekranında şifre yok. Gerçek bir dükkânda eklenmesi gerekir.

## Notlar

Kod, yapay zekâ (Claude) yardımıyla yazıldı. Fotoğraflar: Maarten Duineveld, Kipras Štreimikis ve Hendrik Morkel ([Unsplash](https://unsplash.com)).
