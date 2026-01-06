<?php
$success = '';
$error = '';

// Form gönderildiğinde (When form is submitted)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Lütfen tüm alanları doldurun!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Geçerli bir e-posta adresi girin!';
    } else {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);
        
        if ($stmt->execute()) {
            $success = 'Mesajınız başarıyla gönderildi!';
            $name = $email = $message = '';
        } else {
            $error = 'Mesaj gönderilirken bir hata oluştu!';
        }
    }
}

// Son 3 mesajı çekme (Get last 3 messages - first 3 words only)
$messages_query = "SELECT id, name, message, created_at FROM contact_messages ORDER BY created_at DESC LIMIT 3";
$messages_result = $conn->query($messages_query);
?>

<div class="page-content">
    <h2>İletişim</h2>
    
    <div class="contact-container">
        <div class="contact-form">
            <h3>Mesaj Gönderin</h3>
            
            <?php if ($success): ?>
                <div class="success-message"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Adınız:</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">E-posta:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="message">Mesajınız:</label>
                    <textarea id="message" name="message" rows="5" required><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                </div>
                
                <button type="submit" name="send_message" class="btn-submit">Gönder</button>
            </form>
        </div>
        
        <div class="messages-list">
            <h3>Son Gönderilen Mesajlar</h3>
            <?php if ($messages_result && $messages_result->num_rows > 0): ?>
                <ul class="message-items">
                    <?php while ($msg = $messages_result->fetch_assoc()): ?>
                        <?php
                        // İlk 3 kelimeyi alma (Get first 3 words)
                        $words = explode(' ', $msg['message']);
                        $first_three = implode(' ', array_slice($words, 0, 3));
                        if (count($words) > 3) {
                            $first_three .= '...';
                        }
                        ?>
                        <li class="message-item">
                            <strong><?php echo htmlspecialchars($msg['name']); ?></strong>
                            <p><?php echo htmlspecialchars($first_three); ?></p>
                            <small><?php echo date('d.m.Y H:i', strtotime($msg['created_at'])); ?></small>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p class="no-messages">Henüz mesaj bulunmamaktadır.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
