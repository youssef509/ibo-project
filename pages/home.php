<?php
// Ana Sayfa içeriği (Home page content)
$content_query = "SELECT * FROM page_contents WHERE menu_id = 1";
$content_result = $conn->query($content_query);
$content = $content_result->fetch_assoc();
?>

<div class="page-content">
    <h2><?php echo $content['title'] ?? 'Ana Sayfa'; ?></h2>
    <div class="content-box">
        <p><?php echo $content['content'] ?? 'Hoş geldiniz!'; ?></p>
    </div>
    
    <div class="welcome-info">
        <h3>Proje Özellikleri:</h3>
        <ul>
            <li>✓ Veritabanı tabanlı dinamik menü sistemi</li>
            <li>✓ Profesyonel web tasarımı</li>
            <li>✓ Fotoğraf galerisi (en az 3 fotoğraf)</li>
            <li>✓ İletişim formu ve mesaj sistemi</li>
        </ul>
    </div>
</div>
