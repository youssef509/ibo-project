<?php
// Mesaj silme işlemi (Delete message)
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM contact_messages WHERE id = $delete_id");
    header('Location: ?page=messages');
    exit;
}

// Mesajları listeleme (List messages)
$messages_query = "SELECT * FROM contact_messages ORDER BY created_at DESC";
$messages_result = $conn->query($messages_query);
?>

<div class="admin-content">
    <div class="page-header">
        <h2>✉️ İletişim Mesajları</h2>
        <p>Ziyaretçilerden gelen mesajları görüntüleyin ve yönetin.</p>
    </div>

    <?php if ($messages_result->num_rows > 0): ?>
    <div class="table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>İsim</th>
                    <th>Email</th>
                    <th>Mesaj</th>
                    <th>Tarih</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($msg = $messages_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $msg['id']; ?></td>
                    <td><?php echo htmlspecialchars($msg['name']); ?></td>
                    <td><?php echo htmlspecialchars($msg['email']); ?></td>
                    <td>
                        <div class="message-preview" title="<?php echo htmlspecialchars($msg['message']); ?>">
                            <?php 
                            $words = explode(' ', $msg['message']);
                            $first_three = implode(' ', array_slice($words, 0, 3));
                            echo htmlspecialchars($first_three) . '...'; 
                            ?>
                        </div>
                        <button class="btn-view-full" onclick="showFullMessage(<?php echo $msg['id']; ?>, '<?php echo htmlspecialchars(addslashes($msg['message'])); ?>')">Tamamını Gör</button>
                    </td>
                    <td><?php echo date('d.m.Y H:i', strtotime($msg['created_at'])); ?></td>
                    <td>
                        <a href="?page=messages&delete=<?php echo $msg['id']; ?>" 
                           class="btn-delete" 
                           onclick="return confirm('Bu mesajı silmek istediğinizden emin misiniz?')">
                            🗑️ Sil
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="no-data-box">
        <p>📭 Henüz hiç mesaj bulunmuyor.</p>
    </div>
    <?php endif; ?>
</div>

<!-- Modal for full message -->
<div id="messageModal" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal()">&times;</span>
        <h3>Mesaj Detayı</h3>
        <div id="fullMessageContent"></div>
    </div>
</div>

<style>
    .admin-content {
        animation: fadeIn 0.5s;
    }
    
    .page-header {
        margin-bottom: 30px;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 20px;
    }
    
    .page-header h2 {
        margin: 0 0 10px 0;
        color: #333;
    }
    
    .page-header p {
        margin: 0;
        color: #666;
    }
    
    .table-container {
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        overflow: auto;
    }
    
    .message-preview {
        max-width: 300px;
        cursor: help;
    }
    
    .btn-view-full {
        margin-top: 5px;
        padding: 4px 8px;
        background: #667eea;
        color: white;
        border: none;
        border-radius: 3px;
        cursor: pointer;
        font-size: 12px;
    }
    
    .btn-view-full:hover {
        background: #5568d3;
    }
    
    .btn-delete {
        padding: 6px 12px;
        background: #dc3545;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-size: 14px;
        display: inline-block;
    }
    
    .btn-delete:hover {
        background: #c82333;
    }
    
    .no-data-box {
        background: #f8f9fa;
        padding: 60px;
        text-align: center;
        border-radius: 10px;
        color: #999;
        font-size: 18px;
    }
    
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
    }
    
    .modal-content {
        background-color: white;
        margin: 10% auto;
        padding: 30px;
        border-radius: 10px;
        max-width: 600px;
        position: relative;
        box-shadow: 0 5px 25px rgba(0,0,0,0.3);
    }
    
    .modal-close {
        position: absolute;
        right: 15px;
        top: 10px;
        font-size: 28px;
        font-weight: bold;
        color: #999;
        cursor: pointer;
    }
    
    .modal-close:hover {
        color: #333;
    }
    
    #fullMessageContent {
        margin-top: 20px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 5px;
        line-height: 1.6;
    }
</style>

<script>
function showFullMessage(id, message) {
    document.getElementById('fullMessageContent').innerText = message;
    document.getElementById('messageModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('messageModal').style.display = 'none';
}

window.onclick = function(event) {
    const modal = document.getElementById('messageModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
</script>
