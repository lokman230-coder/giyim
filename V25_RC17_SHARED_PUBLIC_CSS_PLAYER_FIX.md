# Ahost One v25.0.0 RC17 — Shared Public CSS + Builder Player Fix

File-only UI/JS patch. SQL, migration, seed, install ve canlı veri değiştirilmedi.

## Amaç
Bu sürümde tek tek aynı CSS/template kullanan public sayfaları ayrı ayrı yamalamak yerine ortak public component katmanı düzeltildi.

## Düzeltilen alanlar
- Public service renderer ortak stilleri güçlendirildi:
  - /sitebuilder
  - /mobilebuilder
  - /hosting
  - /vps
  - benzer service page renderer kullanan sayfalar
- Public ürün kataloğu ortak stilleri güçlendirildi:
  - /urunler
  - /urunler?group=...
  - ürün kartları, kategori pillleri, fiyat ve özellik alanları
- MobileBuilder radyo önizleme player eklendi:
  - Stream URL alanından HTML audio source atanır.
  - Play/pause tuşu gerçek stream URL üzerinden çalmayı dener.
  - Ses slider audio volume ile bağlıdır.
  - HTTP/HTTPS, CORS veya hatalı stream durumunda kullanıcıya görsel durum mesajı gösterilir.
- GET parametreleri radyo builder form ve önizleme alanına bağlandı.

## Değişen dosyalar
- public/assets/css/ao-full-ui-reset.css
- app/Views/site/builders/mobilebuilder-radio-demo.php
- config/config.php
- config/config.example.php

## Veri güvenliği
- SQL dosyası değiştirilmedi.
- Migration eklenmedi.
- Seed/demo data değiştirilmedi.
- Fresh install akışı değiştirilmedi.
- Canlı müşteri, içerik, ürün, sipariş ve domain verilerine dokunulmadı.

## Yedek
Değişen dosyaların önceki halleri:
`_backup/rc17-before-shared-public-css-player/`
