<?php
// Dashboard İstatistikleri (Dashboard Statistics)
$stats = [];

// Toplam menü sayısı (Total menus)
$menu_count = $conn->query("SELECT COUNT(*) as count FROM menus")->fetch_assoc()['count'];

// Toplam içerik sayısı (Total contents)
$content_count = $conn->query("SELECT COUNT(*) as count FROM page_contents")->fetch_assoc()['count'];

// Toplam galeri fotoğrafı (Total gallery photos)
$gallery_count = $conn->query("SELECT COUNT(*) as count FROM gallery")->fetch_assoc()['count'];

// Toplam mesaj sayısı (Total messages)
$message_count = $conn->query("SELECT COUNT(*) as count FROM contact_messages")->fetch_assoc()['count'];

// Okunmamış mesaj sayısı (Unread messages - son 7 günün mesajları)
$recent_messages = $conn->query("SELECT COUNT(*) as count FROM contact_messages WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch_assoc()['count'];
?>

<div class="admin-dashboard">
    <h2>📊 Yönetim Paneli</h2>
    
    <div class="stats-grid">
        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="stat-icon">📋</div>
            <div class="stat-number"><?php echo $menu_count; ?></div>
            <div class="stat-label">Toplam Menü</div>
        </div>

        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="stat-icon">📝</div>
            <div class="stat-number"><?php echo $content_count; ?></div>
            <div class="stat-label">Sayfa İçeriği</div>
        </div>

        <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="stat-icon">🖼️</div>
            <div class="stat-number"><?php echo $gallery_count; ?></div>
            <div class="stat-label">Galeri Fotoğrafı</div>
        </div>

        <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
            <div class="stat-icon">✉️</div>
            <div class="stat-number"><?php echo $message_count; ?></div>
            <div class="stat-label">Toplam Mesaj</div>
        </div>
    </div>

    <div class="dashboard-sections">
        <div class="dashboard-section">
            <h3>🆕 Son Mesajlar (Son 7 Gün: <?php echo $recent_messages; ?>)</h3>
            <?php
            $recent_query = "SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5";
            $recent_result = $conn->query($recent_query);
            
            if ($recent_result->num_rows > 0):
            ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>İsim</th>
                        <th>Email</th>
                        <th>Mesaj Önizleme</th>
                        <th>Tarih</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($msg = $recent_result->fetch_assoc()): 
                        $preview = substr($msg['message'], 0, 50) . '...';
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($msg['name']); ?></td>
                        <td><?php echo htmlspecialchars($msg['email']); ?></td>
                        <td><?php echo htmlspecialchars($preview); ?></td>
                        <td><?php echo date('d.m.Y H:i', strtotime($msg['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p class="no-data">Henüz mesaj bulunmuyor.</p>
            <?php endif; ?>
            <a href="?page=messages" class="btn-primary">Tüm Mesajları Görüntüle →</a>
        </div>

        <div class="dashboard-section">
            <h3>📊 Hızlı İşlemler</h3>
            <div class="quick-actions">
                <a href="?page=menus" class="action-btn">
                    <span class="action-icon">📋</span>
                    <span>Menü Yönetimi</span>
                </a>
                <a href="?page=contents" class="action-btn">
                    <span class="action-icon">📝</span>
                    <span>İçerik Düzenle</span>
                </a>
                <a href="?page=gallery" class="action-btn">
                    <span class="action-icon">🖼️</span>
                    <span>Galeri Yönet</span>
                </a>
                <a href="../index.php" target="_blank" class="action-btn">
                    <span class="action-icon">🌐</span>
                    <span>Siteyi Görüntüle</span>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .admin-dashboard {
        animation: fadeIn 0.5s;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin: 30px 0;
    }
    
    .stat-card {
        padding: 30px;
        border-radius: 15px;
        color: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        text-align: center;
        transition: transform 0.3s;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
    }
    
    .stat-icon {
        font-size: 40px;
        margin-bottom: 10px;
    }
    
    .stat-number {
        font-size: 36px;
        font-weight: bold;
        margin: 10px 0;
    }
    
    .stat-label {
        font-size: 14px;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .dashboard-sections {
        display: grid;
        gap: 30px;
        margin-top: 30px;
    }
    
    .dashboard-section {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .dashboard-section h3 {
        margin-top: 0;
        color: #333;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 10px;
    }
    
    .admin-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }
    
    .admin-table th {
        background: #f8f9fa;
        padding: 12px;
        text-align: left;
        font-weight: 600;
        color: #495057;
        border-bottom: 2px solid #dee2e6;
    }
    
    .admin-table td {
        padding: 12px;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .admin-table tbody tr:hover {
        background: #f8f9fa;
    }
    
    .btn-primary {
        display: inline-block;
        padding: 10px 20px;
        background: #667eea;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: background 0.3s;
    }
    
    .btn-primary:hover {
        background: #5568d3;
    }
    
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        margin-top: 20px;
    }
    
    .action-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 20px;
        background: #f8f9fa;
        border: 2px solid #dee2e6;
        border-radius: 10px;
        text-decoration: none;
        color: #495057;
        transition: all 0.3s;
        text-align: center;
    }
    
    .action-btn:hover {
        background: #667eea;
        color: white;
        border-color: #667eea;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }
    
    .action-icon {
        font-size: 32px;
        margin-bottom: 10px;
    }
    
    .no-data {
        text-align: center;
        color: #999;
        padding: 20px;
        font-style: italic;
    }
</style>
