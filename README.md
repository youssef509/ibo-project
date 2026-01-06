# BTE3003 Web Tabanlı Programlama Projesi

## Proje Açıklaması
Bu proje, BTE3003 Web Tabanlı Programlama dersi için geliştirilmiş dinamik bir web uygulamasıdır.

## Özellikler
1. ✅ **Veritabanı Tabanlı Menü Sistemi** - Menüler veritabanından dinamik olarak yüklenir
2. ✅ **Admin Paneli** - Sadece yöneticiler için giriş yapılabilir dashboard
3. ✅ **Sayfa Yönetimi** - Ana Sayfa, Hakkımda, Foto Galerisi, İletişim
4. ✅ **Foto Galerisi** - En az 3 fotoğraf içeren dinamik galeri
5. ✅ **İletişim Formu** - Mesajları veritabanına kaydeden form
6. ✅ **Public Access** - Ana site herkese açık, yönetim paneli sadece adminlere özel

## Kurulum Adımları

### 1. Veritabanı Kurulumu
1. XAMPP veya WAMP'ı başlatın
2. phpMyAdmin'i açın (http://localhost/phpmyadmin)
3. `database/database.sql` dosyasını içe aktarın
4. Veritabanı otomatik olarak oluşturulacaktır

### 2. Konfigürasyon
`config/config.php` dosyasında veritabanı ayarlarını kontrol edin:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ibo_project');
```

### 3. Projeyi Çalıştırma
1. Projeyi `htdocs` klasörüne kopyalayın
2. Ana siteyi görüntüleyin: `http://localhost/ibo`
3. Admin paneline erişim: `http://localhost/ibo/admin`
4. Admin giriş bilgileri:
   - Kullanıcı adı: **admin**
   - Şifre: **admin123**
   - Doğrulama kodu: Ekranda gösterilen 4 haneli kod

## Proje Yapısı
```
ibo/
├── admin/                     # Admin panel (sadece yöneticiler)
│   ├── pages/
│   │   ├── dashboard.php      # Admin kontrol paneli
│   │   ├── menus.php          # Menü yönetimi
│   │   ├── contents.php       # İçerik yönetimi
│   │   ├── gallery.php        # Galeri yönetimi
│   │   └── messages.php       # Mesaj yönetimi
│   ├── index.php              # Admin ana sayfası
│   ├── login.php              # Admin giriş sayfası
│   └── logout.php             # Admin çıkış
├── assets/
│   ├── css/
│   │   └── style.css          # Stil dosyası
│   └── images/                # Fotoğraflar için klasör
├── config/
│   └── config.php             # Veritabanı ayarları
├── database/
│   └── database.sql           # Veritabanı şeması
├── pages/
│   ├── home.php               # Ana sayfa
│   ├── about.php              # Hakkımda sayfası
│   ├── gallery.php            # Galeri sayfası
│   └── contact.php            # İletişim sayfası
├── index.php                  # Ana site (herkese açık)
└── logout.php                 # Çıkış işlemi
```

## Veritabanı Tabloları
- **users** - Kullanıcı bilgileri
- **menus** - Menü yapısı
- **page_contents** - Sayfa içerikleri
- **gallery** - Fotoğraf galerisi
- **contact_messages** - İletişim mesajları

## Kullanılan Teknolojiler
- PHP 7.4+
- MySQL
- HTML5
- CSS3
- JavaScript

## Gereksinimler
- ✅ PHP 7.4 veya üzeri
- ✅ MySQL 5.7 veya üzeri
- ✅ Apache Web Server (XAMPP/WAMP)

## Test Etme
1. Ana siteyi ziyaret et: http://localhost/ibo/ (Giriş gerekmez)
2. Tüm menü öğelerini test et
3. İletişim formunu doldur ve gönder
4. Admin paneline giriş yap: http://localhost/ibo/admin
5. Dashboard'dan içerikleri, menüleri, galeriyi ve mesajları yönet
6. Değişiklikleri ana sitede kontrol et

## Notlar
- Ana site herkese açıktır, giriş gerektirmez
- Admin paneli: http://localhost/ibo/admin (Giriş gerektirir)
- Varsayılan admin: admin / admin123
- CAPTCHA her giriş denemesinde yenilenir
- Admin panelinden tüm içerikler, menüler ve galeri yönetilebilir
- Mesajlar sadece admin panelinden görüntülenebilir

## Yazar
BTE3003 - Web Tabanlı Programlama
