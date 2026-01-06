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
        
        
    </div>
</div>
