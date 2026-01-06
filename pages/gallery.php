<?php
// Foto Galerisi sayfası (Photo Gallery page)
$gallery_query = "SELECT * FROM gallery ORDER BY upload_date DESC";
$gallery_result = $conn->query($gallery_query);
?>

<div class="page-content">
    <h2>Foto Galerisi</h2>
    
    <div class="gallery-grid">
        <?php if ($gallery_result && $gallery_result->num_rows > 0): ?>
            <?php while ($photo = $gallery_result->fetch_assoc()): ?>
                <div class="gallery-item">
                    <div class="gallery-image-wrapper">
                        <img src="<?php echo htmlspecialchars($photo['image_path']); ?>" 
                             alt="<?php echo htmlspecialchars($photo['image_name']); ?>"
                             class="gallery-image"
                             onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg width=%22400%22 height=%22300%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Crect width=%22400%22 height=%22300%22 fill=%22%23ddd%22/%3E%3Ctext x=%22200%22 y=%22150%22 font-family=%22Arial%22 font-size=%2220%22 fill=%22%23999%22 text-anchor=%22middle%22%3EResim bulunamadı%3C/text%3E%3C/svg%3E';">
                    </div>
                    <div class="gallery-info">
                        <h3><?php echo htmlspecialchars($photo['image_name']); ?></h3>
                        <?php if ($photo['description']): ?>
                            <p class="photo-description"><?php echo htmlspecialchars($photo['description']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Henüz fotoğraf eklenmemiş.</p>
        <?php endif; ?>
    </div>
    
    <div class="info-box">
        <p><strong>Not:</strong> Fotoğraflar veritabanından dinamik olarak yüklenmektedir.</p>
    </div>
</div>
