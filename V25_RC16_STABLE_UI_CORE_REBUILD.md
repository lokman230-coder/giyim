# Ahost One v25.0.0 RC16 — Stable UI Core Rebuild

Bu sürüm yama mantığı yerine file-only görünüm çekirdeği yeniden düzenleme çalışmasıdır.

## Kritik kural
- SQL değişikliği yoktur.
- Migration eklenmedi.
- Seed/demo data değiştirilmedi.
- Fresh install akışı değiştirilmedi.
- Canlı müşteri, içerik, Türkiye verileri, ürün, sipariş, domain ve ayar kayıtlarına dokunulmaz.

## Yapılan ana düzenlemeler
- `public/assets/css/ao-full-ui-reset.css` baştan temiz ve bölümlü Stable UI Core olarak yeniden yazıldı.
- Eski RC katmanlarının üst üste binme riskini azaltmak için tek çekirdek CSS mantığı korundu.
- Public site, admin panel, müşteri paneli, builder önizleme ve ortak component sınıfları aynı tasarım tokenlarıyla yeniden bağlandı.
- Admin sidebar daha ince, zarif ve premium SaaS panel görünümüne alındı.
- Admin topbar, hızlı erişim, arama, butonlar ve içerik container davranışı stabilize edildi.
- Kart, tablo, form, sekme, stat, badge, empty-state, action chip ve grid davranışları ortak çekirdeğe bağlandı.
- SiteBuilder/MobileBuilder public builder sayfaları için eksik companion class stilleri eklendi.
- Builder gate/export kilidi ekranı premium kart/aksiyon/list görünümüne alındı.
- SiteBuilder/MobileBuilder demo ve preview sayfalarında açık zemin üzerinde okunaksız/ham görünen alanları kapsayacak core stiller eklendi.
- Domain, marketplace, public service pages ve content renderer alanları için ortak CSS davranışları güçlendirildi.
- Admin dashboard üzerindeki eski `v24.7.0 Smart Dashboard` etiketi RC16 Stable Dashboard olarak güncellendi.
- Config version ve asset_version `25.0.0-rc16` yapıldı; tarayıcı cache kırılması hedeflendi.

## Yedek
Değiştirilen kritik dosyaların önceki halleri:
`_backup/rc16-before-stable-ui-core/`

## Kontrol
- Tüm `app` ve `config` PHP dosyalarında syntax kontrolü yapıldı.
- CSS brace dengesi kontrol edildi.
- ZIP testi temizdir.
