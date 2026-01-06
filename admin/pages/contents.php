<?php
$success = '';
$error = '';

// İçerik güncelleme (Update content)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_content'])) {
    $content_id = intval($_POST['content_id']);
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $menu_id = intval($_POST['menu_id']);
    
    if (empty($title) || empty($content)) {
        $error = 'Tüm alanlar zorunludur!';
    } else {
        $stmt = $conn->prepare("UPDATE page_contents SET title = ?, content = ?, menu_id = ? WHERE id = ?");
        $stmt->bind_param("ssii", $title, $content, $menu_id, $content_id);
        
        if ($stmt->execute()) {
            $success = 'İçerik başarıyla güncellendi!';
        } else {
            $error = 'İçerik güncellenirken hata oluştu!';
        }
    }
}

// Yeni içerik ekleme (Add new content)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_content'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $menu_id = intval($_POST['menu_id']);
    
    if (empty($title) || empty($content)) {
        $error = 'Tüm alanlar zorunludur!';
    } else {
        $stmt = $conn->prepare("INSERT INTO page_contents (menu_id, title, content) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $menu_id, $title, $content);
        
        if ($stmt->execute()) {
            $success = 'Yeni içerik başarıyla eklendi!';
        } else {
            $error = 'İçerik eklenirken hata oluştu!';
        }
    }
}

// İçerik silme (Delete content)
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM page_contents WHERE id = $delete_id");
    header('Location: ?page=contents');
    exit;
}

// Tüm menüleri çek (Get all menus)
$menus_query = "SELECT * FROM menus ORDER BY order_number";
$menus_result = $conn->query($menus_query);
$menus = [];
while ($menu = $menus_result->fetch_assoc()) {
    $menus[] = $menu;
}

// Tüm içerikleri çek (Get all contents)
$contents_query = "SELECT pc.*, m.menu_name FROM page_contents pc 
                   LEFT JOIN menus m ON pc.menu_id = m.id 
                   ORDER BY pc.id";
$contents_result = $conn->query($contents_query);
?>

<div class="admin-content">
    <div class="page-header">
        <h2>📝 Sayfa İçerikleri</h2>
        <p>Web sitesi sayfalarınızın içeriklerini düzenleyin.</p>
    </div>

    <?php if ($success): ?>
        <div class="alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Add New Content Form -->
    <div class="form-card">
        <h3>🆕 Yeni İçerik Ekle</h3>
        <form method="POST" class="admin-form">
            <div class="form-row">
                <div class="form-group">
                    <label>Menü:</label>
                    <select name="menu_id" required>
                        <option value="">Menü Seçin</option>
                        <?php foreach ($menus as $menu): ?>
                            <option value="<?php echo $menu['id']; ?>">
                                <?php echo htmlspecialchars($menu['menu_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Başlık:</label>
                    <input type="text" name="title" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>İçerik:</label>
                <textarea name="content" rows="4" required></textarea>
            </div>
            
            <button type="submit" name="add_content" class="btn-success">✅ Ekle</button>
        </form>
    </div>

    <!-- Existing Contents -->
    <div class="contents-list">
        <h3>📄 Mevcut İçerikler</h3>
        
        <?php if ($contents_result->num_rows > 0): ?>
            <?php while ($content = $contents_result->fetch_assoc()): ?>
            <div class="content-card">
                <form method="POST" class="admin-form">
                    <input type="hidden" name="content_id" value="<?php echo $content['id']; ?>">
                    
                    <div class="content-header">
                        <span class="content-badge"><?php echo htmlspecialchars($content['menu_name']); ?></span>
                        <a href="?page=contents&delete=<?php echo $content['id']; ?>" 
                           class="btn-delete-small" 
                           onclick="return confirm('Bu içeriği silmek istediğinizden emin misiniz?')">
                            🗑️ Sil
                        </a>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Menü:</label>
                            <select name="menu_id" required>
                                <?php foreach ($menus as $menu): ?>
                                    <option value="<?php echo $menu['id']; ?>" 
                                            <?php echo ($menu['id'] == $content['menu_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($menu['menu_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Başlık:</label>
                            <input type="text" name="title" value="<?php echo htmlspecialchars($content['title']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>İçerik:</label>
                        <textarea name="content" rows="4" required><?php echo htmlspecialchars($content['content']); ?></textarea>
                    </div>
                    
                    <button type="submit" name="update_content" class="btn-primary">💾 Güncelle</button>
                </form>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-data-box">
                <p>📭 Henüz içerik bulunmuyor.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .alert-success, .alert-error {
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    
    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .form-card, .content-card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }
    
    .form-card h3, .contents-list h3 {
        margin-top: 0;
        color: #333;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 10px;
    }
    
    .admin-form {
        margin-top: 20px;
    }
    
    .form-row {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 20px;
        margin-bottom: 15px;
    }
    
    .form-group {
        margin-bottom: 15px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        color: #495057;
    }
    
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        font-size: 14px;
    }
    
    .form-group textarea {
        resize: vertical;
        font-family: inherit;
    }
    
    .btn-success {
        background: #28a745;
        color: white;
        padding: 10px 25px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
    }
    
    .btn-success:hover {
        background: #218838;
    }
    
    .content-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .content-badge {
        background: #667eea;
        color: white;
        padding: 5px 15px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .btn-delete-small {
        background: #dc3545;
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 12px;
    }
    
    .btn-delete-small:hover {
        background: #c82333;
    }
    
    .contents-list {
        margin-top: 40px;
    }
</style>
