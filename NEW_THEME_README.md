# Ahost One v25 — YENİ TEMA DOKÜMANTASYONU

## Genel Bakış

Bu güncelleme, Ahost One v25 için sıfırdan yeniden tasarlanmış modern bir tema görünümü sunar. Tüm eski stiller temizlenip, modern bir CSS mimarisi ile baştan oluşturulmuştur.

---

## Oluşturulan Dosyalar

### CSS Dosyaları

| Dosya | Açıklama |
|-------|----------|
| `public/assets/css/ao-new-theme.css` | Ana tema CSS dosyası - tüm temel stiller |
| `public/assets/css/ao-new-theme-customer.css` | Müşteri paneli özel stilleri |
| `public/assets/css/ao-new-theme-admin.css` | Admin panel özel stilleri |

### View Dosyaları

| Dosya | Açıklama |
|-------|----------|
| `app/Views/shared/unified-header-new.php` | Yeni modern header |
| `app/Views/shared/footer-new.php` | Yeni modern footer |
| `app/Views/site/home/index-new.php` | Yeni ana sayfa |
| `app/Views/site/products/index-new.php` | Yeni ürün kataloğu |
| `app/Views/layouts/customer-shell-new.php` | Yeni müşteri paneli layout |
| `app/Views/layouts/admin-shell-new.php` | Yeni admin panel layout |

---

## Tema Özellikleri

### 🎨 Tasarım Sistemi

- **CSS Değişkenleri (Design Tokens)**: Merkezi renk, tipografi ve boşluk sistemi
- **Modern Renk Paleti**: Indigo-Cyan gradient teması
- **Responsive Grid System**: Esnek grid yapısı
- **Shadow System**: Çok katmanlı gölge sistemi

### 📦 Bileşenler

#### Butonlar
```html
<a class="nt-btn nt-btn--primary">Primary</a>
<a class="nt-btn nt-btn--secondary">Secondary</a>
<a class="nt-btn nt-btn--soft">Soft</a>
<a class="nt-btn nt-btn--ghost">Ghost</a>
```

#### Kartlar
```html
<div class="nt-card">İçerik</div>
<div class="nt-feature-card">Özellik kartı</div>
<div class="nt-product-card">Ürün kartı</div>
```

#### Grid
```html
<div class="nt-grid nt-grid--2">2 Kolon</div>
<div class="nt-grid nt-grid--3">3 Kolon</div>
<div class="nt-grid nt-grid--4">4 Kolon</div>
<div class="nt-grid nt-grid--auto">Otomatik</div>
```

### 🖥️ Header
- Sticky header ile scroll efekti
- Glassmorphism blur efekti
- Responsive mobil menü
- Aktif nav link göstergesi

### 📱 Footer
- 4 kolonlu grid layout
- Sosyal medya ikonları
- Mobil alt navigasyon

### 📊 Müşteri Paneli
- Dark sidebar
- Dashboard widget'ları
- Hizmetler listesi
- Mobil responsive

### 🔧 Admin Paneli
- Dark sidebar
- Admin tablo stilleri
- Status badge'leri
- Modal/dialog sistemi

---

## CSS Değişkenleri

```css
:root {
  /* Ana Renkler */
  --nt-primary: #6366f1;
  --nt-primary-dark: #4f46e5;
  --nt-secondary: #06b6d4;
  
  /* Arka Plan */
  --nt-bg-base: #fafbff;
  --nt-bg-page: #f8fafc;
  --nt-bg-surface: #ffffff;
  --nt-bg-dark: #0f172a;
  
  /* Metin */
  --nt-text-primary: #0f172a;
  --nt-text-secondary: #334155;
  --nt-text-muted: #64748b;
  
  /* Kenarlık & Gölge */
  --nt-border: #e2e8f0;
  --nt-shadow-sm: 0 4px 12px rgba(15, 23, 42, 0.06);
  --nt-shadow: 0 8px 30px rgba(15, 23, 42, 0.08);
  
  /* Radius */
  --nt-radius: 16px;
  --nt-radius-lg: 24px;
  --nt-radius-full: 9999px;
}
```

---

## Kullanım

### 1. CSS Dosyalarını Dahil Etme

```html
<link rel="stylesheet" href="assets/css/ao-new-theme.css">
```

### 2. Yeni Header Kullanımı

Mevcut header'ı değiştirmek için view dosyasını güncelleyin:

```php
// Önceki
require __DIR__ . '/../../shared/unified-header.php';

// Yeni
require __DIR__ . '/../../shared/unified-header-new.php';
```

### 3. Yeni Footer Kullanımı

```php
// Önceki
require __DIR__ . '/../../shared/footer.php';

// Yeni
require __DIR__ . '/../../shared/footer-new.php';
```

### 4. Layout Kullanımı

```php
// Müşteri paneli
require __DIR__ . '/../../layouts/customer-shell-new.php';

// Admin paneli
require __DIR__ . '/../../layouts/admin-shell-new.php';
```

---

## Responsive Breakpoints

| Breakpoint | Açıklama |
|------------|----------|
| 1280px+ | Büyük ekranlar |
| 1024px | Tablet landscape |
| 768px | Tablet portrait / Mobil landscape |
| 480px | Mobil portrait |

---

## Animasyonlar

```css
.animate-fade-in      /* Fade in efekti */
.animate-fade-in-up   /* Yukarı fade + slide */
.animate-slide-in     /* Sağdan slide */
```

Stagger animasyonları için:
```html
<div class="stagger">
  <div>1</div>
  <div>2</div>
  <div>3</div>
</div>
```

---

## Legacy Uyumluluk

Eski sınıf isimleri yeni sistemle uyumlu hale getirilmiştir:

| Eski Sınıf | Yeni Sınıf |
|------------|------------|
| `.ao-btn` | `.nt-btn` |
| `.ao-card` | `.nt-card` |
| `.ao-grid` | `.nt-grid` |
| `.ao-header` | `.nt-header` |

---

## Kurulum Notları

1. **Yedekleme**: Mevcut dosyaları yedekleyin
2. **Test**: Yeni temayı staging ortamında test edin
3. **CSS Import**: Yeni CSS dosyalarını `index.php` veya layout dosyalarına ekleyin
4. **View Güncelleme**: Header, footer ve layout dosyalarını güncelleyin
5. **Kontrol**: Tüm sayfaları responsive test edin

---

## Dosya Yapısı

```
zip_content/
├── public/assets/css/
│   ├── ao-new-theme.css              # Ana tema
│   ├── ao-new-theme-customer.css     # Müşteri paneli
│   └── ao-new-theme-admin.css        # Admin panel
├── app/Views/
│   ├── shared/
│   │   ├── unified-header-new.php    # Yeni header
│   │   └── footer-new.php            # Yeni footer
│   ├── site/home/
│   │   └── index-new.php             # Yeni ana sayfa
│   ├── site/products/
│   │   └── index-new.php             # Yeni ürün kataloğu
│   └── layouts/
│       ├── customer-shell-new.php    # Müşteri layout
│       └── admin-shell-new.php       # Admin layout
└── NEW_THEME_README.md               # Bu dosya
```

---

## Geri Alma

Eski temaya dönmek için:

1. CSS dahil etmelerini eski dosyalara değiştirin
2. View dosyalarındaki `require` satırlarını eski haline getirin
3. Layout dosyalarını orijinal halleriyle değiştirin

---

## Destek

Sorularınız için issue açabilirsiniz.

**Tarih**: 2024
**Versiyon**: v25.0.0 RC17