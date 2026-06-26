# Ahost One v25.0.0 RC5

Premium SaaS hosting ve web yazılımı platformu. WHMCS alternatifı, site builder, mobil builder ve daha fazlası.

## Kurulum

### Minimum Gereksinimler
- PHP 8.1+
- MySQL 5.7+ veya MariaDB 10.3+
- Apache/Nginx web sunucusu
- mod_rewrite etkin

### Hızlı Kurulum

1. ZIP dosyasını sunucuya yükleyin
2. Çıkarın: `unzip ahost-one-v25.0.0-rc5-security-owner-install-fresh-install.zip`
3. `install.php` dosyasını tarayıcıda açın
4. Veritabanı bilgilerini girin
5. Kurulum tamamlandığında admin girişi yapın

```bash
# Örnek
unzip ahost-one-v25.0.0-rc5-security-owner-install-fresh-install.zip
cd ahost-one-v25.0.0-rc5-security-owner-install-fresh-install
chmod 755 .
chmod 755 storage
```

## APK/AAB Build Sistemi

MobileBuilder ile gerçek Android APK ve AAB dosyaları oluşturabilirsiniz.

### Sunucu Gereksinimleri

```bash
# Java JDK 17+
java -version
# >= 17.0.0 olmalı

# Gradle 8.0+
gradle --version
# >= 8.0 olmalı

# Android SDK (ANDROID_HOME ayarlayın)
export ANDROID_HOME=/opt/android-sdk
# minSdk: 21, targetSdk: 34, compileSdk: 34
```

### Kurulum

```bash
# Android SDK yüklü değilse:
mkdir -p /opt/android-sdk/cmdline-tools
cd /opt/android-sdk/cmdline-tools
wget https://dl.google.com/android/repository/commandlinetools-linux-11076708_latest.zip
unzip commandlinetools-linux-11076708_latest.zip
mv cmdline-tools latest

# sdkmanager ile gerekli bileşenleri yükle
export ANDROID_HOME=/opt/android-sdk
export PATH=$PATH:$ANDROID_HOME/cmdline-tools/latest/bin
sdkmanager "platform-tools" "platforms;android-34" "build-tools;34.0.0"
```

### Build Directory

Kurulum sırasında otomatik oluşturulur:
```
storage/builds/mobile-builder/
├── apk/          # APK dosyaları
├── aab/          # AAB dosyaları
├── logs/         # Build logları
├── temp/         # Geçici dosyalar
└── keys/         # Keystore dosyaları (güvenli)
```

### Manuel Oluşturma

```bash
mkdir -p storage/builds/mobile-builder/{apk,aab,logs,temp,keys}
mkdir -p storage/{uploads,exports}
chown -R www-data:www-data storage/
chmod -R 755 storage/
```

### Kalıcı Ortam Değişkenleri

```bash
# /etc/environment veya ~/.bashrc ekleyin
echo 'export ANDROID_HOME=/opt/android-sdk' >> ~/.bashrc
echo 'export JAVA_HOME=/usr/lib/jvm/java-17-openjdk-amd64' >> ~/.bashrc
source ~/.bashrc
```

### Gradle Wrapper Hatası

İlk build'de Gradle wrapper JAR hatası alırsanız:

```bash
cd storage/builds/mobile-builder/temp
# Gradle wrapper JAR indir
wget -O gradle/wrapper/gradle-wrapper.jar https://github.com/gradle/gradle/raw/v8.0.0/gradle/wrapper/gradle-wrapper.jar
```

## MobileBuilder Kullanımı

### Admin Panel

1. **Admin panele girin:** `/admin/mobile-builder`
2. **Sistem gereksinimlerini kontrol edin** (Java, Gradle, SDK yeşil olmalı)
3. **Proje oluşturun:** "Uygulama Tasarla" butonu
4. Veya mevcut projeyi seçin

### Build Center

1. **Build Center'e gidin:** `/admin/mobile-builder/build-center`
2. **Proje seçin** açılır listeden
3. **Build Tipi seçin:** APK veya AAB
4. **"Build Başlat"** butonuna tıklayın
5. Build kuyruğa alınır ve arka planda derlenir

### Build Log İzleme

1. **Build log'a gidin:** `/admin/mobile-builder/build-log?id=X`
2. **Build durumunu izleyin:**
   - ⏳ Bekliyor
   - ⚙ Buildleniyor
   - ✓ Başarılı
   - ✗ Başarısız
3. **Hata durumunda** log detaylarını inceleyin

### APK/AAB İndirme

1. Build başarılı olduktan sonra **"İndir"** butonu aktif olur
2. İndirme URL: `/mobilebuilder/download?id=X`
3. Güvenli indirme - kullanıcı sadece kendi build'ini indirebilir

## Özellikler

### SiteBuilder
- Sürükle-bırak sayfa editörü
- Hazır şablonlar (Hosting, Ajans, Kurumsal, Radyo, Haber...)
- Header/Footer editörü
- SEO ayarları
- ZIP export

### MobileBuilder
- Mobil uygulama tasarımı
- 8 hazır şablon (Radyo, Restoran, Emlak, E-Ticaret...)
- PWA export
- APK/AAB build (Android SDK gerektirir)
- Stream URL desteği (Radyo şablonu)

### Teklif Sistemi
- Web sitesi/mobil uygulama teklif talepleri
- Bütçe ve zamanlama seçenekleri
- Admin panelde yönetim

### Rotalar

| URL | Açıklama |
|-----|----------|
| `/teklif` | Teklif formu |
| `/sitebuilder` | SiteBuilder demo |
| `/mobilebuilder` | MobileBuilder demo |
| `/admin/mobile-builder` | MobileBuilder panel |
| `/admin/mobile-builder/build-center` | APK/AAB Build Center |
| `/admin/mobile-builder/build-log` | Build log görüntüleme |
| `/admin/quotations` | Admin teklif listesi |

## Güvenlik

- Kurulumdan sonra `install.php` otomatik silinir
- config.php dosyası web'den erişilemez olmalı
- storage dizini yazılabilir ama web'den erişilemez olmalı
- .htaccess korumalı
- APK/AAB dosyaları doğrudan public erişime açık değil

## Lisans

Ahost One lisans koşullarına göre kullanılmalıdır.


## Ahost One v25.0.0 RC5
Bu paket v25 Final adayı fresh install test paketidir. Müşteri kaydı, ürün/sepet akışı, SiteBuilder/MobileBuilder önizleme ve yetki kontrolleri test edilmelidir.


## v25.0.0 RC5 Notu

Güvenlik, fresh install ve kurulum kalitesi düzeltmeleri için `V25_RC4_CHANGELOG_AND_TESTS.md` dosyasına bakın.


## v25.0.0 RC5 Header Unification

- Site ana menü, admin giriş, müşteri giriş ve müşteri panel üst header katmanı tek PHP component üzerinden çalışır: `app/Views/shared/unified-header.php`.
- Header CSS tek kanonik dosyaya taşındı: `public/assets/css/ao-unified-header.css`.
- Ortak `<head>` yükleyici eklendi: `app/Views/shared/layout-head.php`.
- `ao-premium-header.css` geriye dönük uyumluluk wrapper'ı olarak bırakıldı.
- Admin panel iç sidebar/topbar sistemi ayrı bırakıldı; bu bölüm site header yapısından farklı bir panel layout'udur.
