<?php
$success = '';
$error = '';

// Galeri öğesi ekleme (Add gallery item)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_photo'])) {
    $image_name = trim($_POST['image_name']);
    $image_path = trim($_POST['image_path']);
    $description = trim($_POST['description']);
    
    if (empty($image_name) || empty($image_path)) {
        $error = 'Fotoğraf adı ve yolu zorunludur!';
    } else {
        $stmt = $conn->prepare("INSERT INTO gallery (image_name, image_path, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $image_name, $image_path, $description);
        
        if ($stmt->execute()) {
            $success = 'Fotoğraf başarıyla eklendi!';
        } else {
            $error = 'Fotoğraf eklenirken hata oluştu!';
        }
    }
}

// Galeri öğesi güncelleme (Update gallery item)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_photo'])) {
    $photo_id = intval($_POST['photo_id']);
    $image_name = trim($_POST['image_name']);
    $image_path = trim($_POST['image_path']);
    $description = trim($_POST['description']);
    
    if (empty($image_name) || empty($image_path)) {
        $error = 'Fotoğraf adı ve yolu zorunludur!';
    } else {
        $stmt = $conn->prepare("UPDATE gallery SET image_name = ?, image_path = ?, description = ? WHERE id = ?");
        $stmt->bind_param("sssi", $image_name, $image_path, $description, $photo_id);
        
        if ($stmt->execute()) {
            $success = 'Fotoğraf başarıyla güncellendi!';
        } else {
            $error = 'Fotoğraf güncellenirken hata oluştu!';
        }
    }
}

// Galeri öğesi silme (Delete gallery item)
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM gallery WHERE id = $delete_id");
    header('Location: ?page=gallery');
    exit;
}

// Tüm galeri öğelerini çek (Get all gallery items)
$gallery_query = "SELECT * FROM gallery ORDER BY upload_date DESC";
$gallery_result = $conn->query($gallery_query);
?>

<div class="admin-content">
    <div class="page-header">
        <h2>🖼️ Galeri Yönetimi</h2>
        <p>Fotoğraf galerisini düzenleyin.</p>
    </div>

    <?php if ($success): ?>
        <div class="alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Add New Photo Form -->
    <div class="form-card">
        <h3>🆕 Yeni Fotoğraf Ekle</h3>
        <form method="POST" class="admin-form">
            <div class="form-row">
                <div class="form-group">
                    <label>Fotoğraf Adı:</label>
                    <input type="text" name="image_name" placeholder="Ör: Proje Görseli 1" required>
                </div>
                
                <div class="form-group">
                    <label>Fotoğraf Yolu:</label>
                    <input type="text" name="image_path" placeholder="Ör: assets/images/photo1.jpg" required>
                    <small>assets/images/ klasörüne fotoğraf yükleyin ve yolunu buraya yazın</small>
                </div>
            </div>
            
            <div class="form-group">
                <label>Açıklama:</label>
                <textarea name="description" rows="2" placeholder="Fotoğraf açıklaması (opsiyonel)"></textarea>
            </div>
            
            <button type="submit" name="add_photo" class="btn-success">✅ Ekle</button>
        </form>
    </div>

    <!-- Existing Photos -->
    <div class="gallery-list">
        <h3>📷 Mevcut Fotoğraflar</h3>
        
        <?php if ($gallery_result->num_rows > 0): ?>
            <div class="gallery-admin-grid">
                <?php while ($photo = $gallery_result->fetch_assoc()): ?>
                <div class="photo-card">
                    <form method="POST" class="admin-form">
                        <input type="hidden" name="photo_id" value="<?php echo $photo['id']; ?>">
                        
                        <div class="photo-preview">
                            <div class="photo-preview-img">
                                <img src="../<?php echo htmlspecialchars($photo['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($photo['image_name']); ?>"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="photo-placeholder" style="display: none;">
                                    <span>📷</span>
                                </div>
                            </div>
                            <div class="photo-info">
                                <strong><?php echo htmlspecialchars($photo['image_name']); ?></strong>
                                <small>Yüklenme: <?php echo date('d.m.Y', strtotime($photo['upload_date'])); ?></small>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Fotoğraf Adı:</label>
                            <input type="text" name="image_name" value="<?php echo htmlspecialchars($photo['image_name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Fotoğraf Yolu:</label>
                            <input type="text" name="image_path" value="<?php echo htmlspecialchars($photo['image_path']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Açıklama:</label>
                            <textarea name="description" rows="2"><?php echo htmlspecialchars($photo['description']); ?></textarea>
                        </div>
                        
                        <div class="photo-actions">
                            <button type="submit" name="update_photo" class="btn-primary">💾 Güncelle</button>
                            <a href="?page=gallery&delete=<?php echo $photo['id']; ?>" 
                               class="btn-delete" 
                               onclick="return confirm('Bu fotoğrafı silmek istediğinizden emin misiniz?')">
                                🗑️ Sil
                            </a>
                        </div>
                    </form>
                </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-data-box">
                <p>📭 Henüz fotoğraf bulunmuyor.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="info-card">
        <h4>ℹ️ Fotoğraf Yükleme Bilgisi</h4>
        <p>Fotoğrafları <code>assets/images/</code> klasörüne manuel olarak yükleyin.</p>
        <p>Örnek yol formatı: <code>assets/images/photo1.jpg</code></p>
    </div>
</div>

<style>
    .gallery-admin-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    
    .photo-card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border: 1px solid #f0f0f0;
    }
    
    .photo-preview {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }
    
    .photo-preview-img {
        width: 80px;
        height: 80px;
        border-radius: 10px;
        overflow: hidden;
        flex-shrink: 0;
        position: relative;
    }
    
    .photo-preview-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .photo-placeholder {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        flex-shrink: 0;
    }
    
    .photo-info {
        flex: 1;
    }
    
    .photo-info strong {
        display: block;
        color: #333;
        margin-bottom: 5px;
    }
    
    .photo-info small {
        color: #666;
        font-size: 12px;
    }
    
    .photo-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }
    
    .photo-actions button,
    .photo-actions a {
        flex: 1;
        text-align: center;
    }
    
    .info-card {
        background: #e7f3ff;
        border: 1px solid #b3d9ff;
        padding: 20px;
        border-radius: 10px;
        margin-top: 30px;
    }
    
    .info-card h4 {
        margin-top: 0;
        color: #004085;
    }
    
    .info-card p {
        margin: 10px 0;
        color: #004085;
    }
    
    .info-card code {
        background: #cce5ff;
        padding: 2px 6px;
        border-radius: 3px;
        font-family: monospace;
    }
</style>
