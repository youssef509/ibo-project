<?php
$success = '';
$error = '';

// Menü güncelleme (Update menu)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_menu'])) {
    $menu_id = intval($_POST['menu_id']);
    $menu_name = trim($_POST['menu_name']);
    $slug = trim($_POST['slug']);
    $order_number = intval($_POST['order_number']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if (empty($menu_name) || empty($slug)) {
        $error = 'Menü adı ve slug zorunludur!';
    } else {
        $stmt = $conn->prepare("UPDATE menus SET menu_name = ?, slug = ?, order_number = ?, is_active = ? WHERE id = ?");
        $stmt->bind_param("ssiii", $menu_name, $slug, $order_number, $is_active, $menu_id);
        
        if ($stmt->execute()) {
            $success = 'Menü başarıyla güncellendi!';
        } else {
            $error = 'Menü güncellenirken hata oluştu!';
        }
    }
}

// Yeni menü ekleme (Add new menu)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_menu'])) {
    $menu_name = trim($_POST['menu_name']);
    $slug = trim($_POST['slug']);
    $order_number = intval($_POST['order_number']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if (empty($menu_name) || empty($slug)) {
        $error = 'Menü adı ve slug zorunludur!';
    } else {
        $stmt = $conn->prepare("INSERT INTO menus (menu_name, slug, order_number, is_active) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssii", $menu_name, $slug, $order_number, $is_active);
        
        if ($stmt->execute()) {
            $success = 'Yeni menü başarıyla eklendi!';
        } else {
            $error = 'Menü eklenirken hata oluştu!';
        }
    }
}

// Menü silme (Delete menu)
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM menus WHERE id = $delete_id");
    header('Location: ?page=menus');
    exit;
}

// Tüm menüleri çek (Get all menus)
$menus_query = "SELECT * FROM menus ORDER BY order_number";
$menus_result = $conn->query($menus_query);
?>

<div class="admin-content">
    <div class="page-header">
        <h2>📋 Menü Yönetimi</h2>
        <p>Web sitesi menü yapısını düzenleyin.</p>
    </div>

    <?php if ($success): ?>
        <div class="alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Add New Menu Form -->
    <div class="form-card">
        <h3>🆕 Yeni Menü Ekle</h3>
        <form method="POST" class="admin-form">
            <div class="form-row">
                <div class="form-group">
                    <label>Menü Adı:</label>
                    <input type="text" name="menu_name" placeholder="Ör: Hizmetlerimiz" required>
                </div>
                
                <div class="form-group">
                    <label>Slug (URL):</label>
                    <input type="text" name="slug" placeholder="Ör: services" required>
                    <small>URL'de kullanılacak isim (İngilizce, küçük harf, tire ile)</small>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Sıra No:</label>
                    <input type="number" name="order_number" value="1" min="1" required>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_active" checked>
                        Aktif
                    </label>
                </div>
            </div>
            
            <button type="submit" name="add_menu" class="btn-success">✅ Ekle</button>
        </form>
    </div>

    <!-- Existing Menus -->
    <div class="menus-list">
        <h3>📄 Mevcut Menüler</h3>
        
        <?php if ($menus_result->num_rows > 0): ?>
            <div class="menus-grid">
                <?php while ($menu = $menus_result->fetch_assoc()): ?>
                <div class="menu-card">
                    <form method="POST" class="admin-form">
                        <input type="hidden" name="menu_id" value="<?php echo $menu['id']; ?>">
                        
                        <div class="menu-header">
                            <span class="menu-order">#{<?php echo $menu['order_number']; ?>}</span>
                            <span class="menu-status <?php echo $menu['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                <?php echo $menu['is_active'] ? '✓ Aktif' : '✗ Pasif'; ?>
                            </span>
                        </div>
                        
                        <div class="form-group">
                            <label>Menü Adı:</label>
                            <input type="text" name="menu_name" value="<?php echo htmlspecialchars($menu['menu_name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Slug:</label>
                            <input type="text" name="slug" value="<?php echo htmlspecialchars($menu['slug']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Sıra No:</label>
                            <input type="number" name="order_number" value="<?php echo $menu['order_number']; ?>" min="1" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="is_active" <?php echo $menu['is_active'] ? 'checked' : ''; ?>>
                                Aktif
                            </label>
                        </div>
                        
                        <div class="menu-actions">
                            <button type="submit" name="update_menu" class="btn-primary">💾 Güncelle</button>
                            <a href="?page=menus&delete=<?php echo $menu['id']; ?>" 
                               class="btn-delete" 
                               onclick="return confirm('Bu menüyü silmek istediğinizden emin misiniz?')">
                                🗑️ Sil
                            </a>
                        </div>
                    </form>
                </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-data-box">
                <p>📭 Henüz menü bulunmuyor.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .menus-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    
    .menu-card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border: 1px solid #f0f0f0;
    }
    
    .menu-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f0f0f0;
    }
    
    .menu-order {
        font-weight: bold;
        color: #667eea;
        font-size: 18px;
    }
    
    .menu-status {
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .status-active {
        background: #d4edda;
        color: #155724;
    }
    
    .status-inactive {
        background: #f8d7da;
        color: #721c24;
    }
    
    .menu-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }
    
    .menu-actions button,
    .menu-actions a {
        flex: 1;
        text-align: center;
    }
    
    .checkbox-label {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }
    
    .checkbox-label input[type="checkbox"] {
        width: auto;
        margin: 0;
    }
    
    small {
        display: block;
        color: #666;
        font-size: 12px;
        margin-top: 3px;
    }
</style>
