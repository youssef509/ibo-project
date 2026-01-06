<?php
// Hakkımda sayfası içeriği (About page content)
$content_query = "SELECT * FROM page_contents WHERE menu_id = 2";
$content_result = $conn->query($content_query);
$content = $content_result->fetch_assoc();
?>

<div class="page-content">
    <h2><?php echo $content['title'] ?? 'Hakkımda'; ?></h2>
    <div class="content-box">
        <p><?php echo $content['content'] ?? 'Hakkımda sayfası içeriği'; ?></p>
        
        <h3>Proje Hakkında</h3>
        <p>Bu proje BTE3003 Web Tabanlı Programlama dersi kapsamında geliştirilmiştir.</p>
        
        <h3>Kullanılan Teknolojiler:</h3>
        <ul>
            <li>PHP (Backend)</li>
            <li>MySQL (Veritabanı)</li>
            <li>HTML5 & CSS3 (Frontend)</li>
            <li>JavaScript (İnteraktivite)</li>
        </ul>
        
        <h3>Özellikler:</h3>
        <ul>
            <li>Güvenli kullanıcı girişi sistemi</li>
            <li>4 haneli doğrulama kodu</li>
            <li>Dinamik menü yönetimi</li>
            <li>Fotoğraf galerisi</li>
            <li>İletişim formu ve mesaj yönetimi</li>
        </ul>
    </div>
</div>
