# Ahost One v25.0.0 RC15 — SiteBuilder + MobileBuilder Preview Rebuild

Bu paket RC14 üzerine hazırlanmış file-only UI patch sürümüdür.

## Kritik kural

- SQL değiştirilmedi.
- Seed/demo data değiştirilmedi.
- Fresh install akışı değiştirilmedi.
- Migration eklenmedi.
- Canlı müşteri, içerik, Türkiye kayıtları ve mevcut veritabanı korunacak şekilde yalnızca view/CSS katmanı düzenlendi.

## Düzeltilen alanlar

### SiteBuilder Önizleme

- Ham link görünen Demo Oluştur / ZIP Oluştur / Paketleri Gör aksiyonları premium buton yapısına alındı.
- Şablon seçimleri kart/chip düzenine bağlandı.
- `Ahost CloudHizmetlerFiyatlarıİletişim` gibi bitişik görünen preview nav metinleri ayrıştırıldı.
- `SEO Skoru92Mobil uyumlu` gibi bitişik alanlar premium skor kartına alındı.
- Canlı site önizleme alanı browser frame + hero + blok kartları şeklinde yeniden kuruldu.

### MobileBuilder / Radyo Uygulaması

- Radyo önizleme alanı gerçek mobil cihaz mockup görünümüne yaklaştırıldı.
- Player, canlı yayın kartı, sosyal linkler ve bottom navigation düzenlendi.
- Radyo ayarları formu kart/section/grid düzenine alındı.
- Sosyal medya alanları dağınık inline yapıdan temiz input row yapısına taşındı.
- Özellik listesi chip grid yapısına dönüştürüldü.

### MobileBuilder Önizleme

- Genel MobileBuilder preview ekranı premium app builder layout ile yenilendi.
- Uygulama tipi seçimi, telefon önizlemesi ve build kilidi bilgisi daha düzenli hale getirildi.

## Değiştirilen dosyalar

- `app/Views/site/builders/sitebuilder-preview.php`
- `app/Views/site/builders/mobilebuilder-radio-demo.php`
- `app/Views/site/builders/mobilebuilder-preview.php`
- `public/assets/css/ao-full-ui-reset.css`

## Yedek

Önceki dosyalar şu klasöre alındı:

- `_backup/rc15-before-builder-preview-rebuild/`
