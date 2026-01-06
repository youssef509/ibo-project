# 📷 Galeri Resim Yükleme Rehberi

## Mevcut Durumlar

✅ **Galeri sistemi hazır ve çalışıyor!**
- Public site: http://localhost/ibo/?page=gallery
- Admin panel: http://localhost/ibo/admin?page=gallery
- 3 örnek SVG resim yüklendi

## Yeni Resim Ekleme Adımları

### Yöntem 1: Admin Paneli Üzerinden (Önerilen)

1. Admin paneline giriş yapın: http://localhost/ibo/admin
2. "Galeri" sekmesine tıklayın
3. "Yeni Fotoğraf Ekle" formunu doldurun:
   - **Fotoğraf Adı**: Resmin başlığı (ör: "Proje Görseli 4")
   - **Fotoğraf Yolu**: `assets/images/dosyaadi.jpg`
   - **Açıklama**: İsteğe bağlı açıklama
4. "Ekle" butonuna tıklayın

### Yöntem 2: Fiziksel Dosya Yükleme

1. Resmi `c:\xampp\htdocs\ibo\assets\images\` klasörüne kopyalayın
2. Admin panelinden "Yeni Fotoğraf Ekle" ile veritabanına kaydedin
3. Yol olarak: `assets/images/dosyaadi.jpg` yazın

## Desteklenen Dosya Formatları

- JPG/JPEG
- PNG
- GIF
- SVG
- WebP

## Önerilen Resim Boyutları

- **Genişlik**: 800px - 1200px
- **Yükseklik**: 600px - 900px
- **En Boy Oranı**: 4:3 veya 16:9
- **Dosya Boyutu**: Maksimum 2MB (daha hızlı yüklenme için)

## Örnek Dosya Yapısı

```
assets/
  images/
    photo1.jpg    ✅ (Mevcut - SVG)
    photo2.jpg    ✅ (Mevcut - SVG)
    photo3.jpg    ✅ (Mevcut - SVG)
    photo4.jpg    ← Yeni resimler buraya
    photo5.png    ← PNG de eklenebilir
    logo.svg      ← SVG de eklenebilir
```

## Resim Optimizasyonu İpuçları

1. **Boyutlandırma**: Resimleri yüklemeden önce 1200px genişliğe indirin
2. **Sıkıştırma**: TinyPNG veya ImageOptim gibi araçlar kullanın
3. **Format**: Web için JPEG veya WebP tercih edin
4. **İsimlendirme**: Türkçe karakter kullanmayın (ör: `foto1.jpg` değil `fotograf-1.jpg`)

## Veritabanı Güncelleme

Eğer doğrudan veritabanına eklemek isterseniz:

```sql
INSERT INTO gallery (image_name, image_path, description) VALUES 
('Yeni Fotoğraf', 'assets/images/yeni-foto.jpg', 'Açıklama buraya');
```

## Resim Görünmüyor mu?

Eğer resim görünmüyorsa:

1. ✅ Dosya yolu doğru mu? (`assets/images/dosyaadi.jpg`)
2. ✅ Dosya gerçekten var mı? Klasörü kontrol edin
3. ✅ Dosya adı doğru yazılmış mı? (büyük/küçük harf önemli)
4. ✅ Dosya izinleri düzgün mü?
5. ✅ Tarayıcı cache'ini temizleyin (Ctrl+F5)

## Fallback Sistemi

❗ Resim bulunamazsa otomatik olarak gri placeholder gösterilir.

## Galeri Özellikleri

- ✅ Responsive tasarım (mobil uyumlu)
- ✅ Hover efekti (zoom)
- ✅ Otomatik grid düzeni
- ✅ Lazy loading desteği
- ✅ Fallback resim gösterimi

## İletişim

Sorun yaşarsanız admin panelinden veya iletişim formu üzerinden ulaşabilirsiniz.
