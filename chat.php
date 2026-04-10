<?php
require_once 'config/db.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
if($_SESSION['user_role'] == 'admin'){
    header("Location: admin/chat.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$admin = $pdo->query("SELECT id, name FROM users WHERE role = 'admin' LIMIT 1")->fetch();
if(!$admin){
    die("Admin tidak ditemukan");
}
$admin_id = $admin['id'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Admin - Toko Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #1a1a1a; font-family: 'Segoe UI', 'Poppins', sans-serif; }
        /* Sidebar */
        .sidebar { background: #2c2c2c; min-height: 100vh; width: 260px; position: fixed; top: 0; left: 0; z-index: 1000; transition: all 0.3s; box-shadow: 2px 0 15px rgba(0,0,0,0.3); }
        .sidebar .nav-link { color: #ccc; border-radius: 8px; margin: 5px 10px; transition: 0.2s; padding: 10px 15px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: #e67e22; color: white; }
        .main-content { margin-left: 260px; padding: 20px 30px; transition: all 0.3s; }
        .menu-toggle { display: none; position: fixed; top: 15px; left: 15px; z-index: 1100; background: #e67e22; color: white; border: none; border-radius: 8px; padding: 8px 12px; }
        @media (max-width: 768px) { .sidebar { left: -260px; } .sidebar.show { left: 0; } .main-content { margin-left: 0; padding: 15px; } .menu-toggle { display: block; } }
        /* Chat Container */
        .chat-card { background: #2c2c2c; border-radius: 24px; overflow: hidden; box-shadow: 0 15px 30px rgba(0,0,0,0.3); }
        .chat-header { background: #1a1a1a; padding: 15px 20px; border-bottom: 1px solid #3a3a3a; }
        .chat-header h3 { color: #e67e22; margin: 0; font-size: 1.3rem; }
        .chat-header p { color: #aaa; margin: 0; font-size: 0.8rem; }
        .chat-messages { height: 450px; overflow-y: auto; padding: 20px; background: #1a1a1a; }
        .message { margin-bottom: 15px; display: flex; }
        .message-sent { justify-content: flex-end; }
        .message-received { justify-content: flex-start; }
        .message-bubble { max-width: 70%; padding: 10px 15px; border-radius: 20px; word-wrap: break-word; }
        .message-sent .message-bubble { background: #e67e22; color: white; border-bottom-right-radius: 4px; }
        .message-received .message-bubble { background: #2c2c2c; color: #ddd; border-bottom-left-radius: 4px; }
        .message-time { font-size: 0.7rem; margin-top: 5px; opacity: 0.7; text-align: right; }
        .chat-input { padding: 15px; background: #1a1a1a; border-top: 1px solid #3a3a3a; display: flex; gap: 10px; }
        .chat-input input { flex: 1; background: #2c2c2c; border: none; border-radius: 40px; padding: 10px 15px; color: white; }
        .chat-input input:focus { outline: none; border: 1px solid #e67e22; }
        .chat-input button { background: #e67e22; border: none; border-radius: 40px; padding: 10px 20px; color: white; font-weight: bold; transition: 0.2s; }
        .chat-input button:hover { background: #d35400; transform: scale(1.02); }
        .online-status { font-size: 0.75rem; color: #2ecc71; margin-left: 10px; }
        .empty-chat { text-align: center; color: #aaa; padding: 50px; }
        @media (max-width: 768px) { .chat-messages { height: 350px; } }
    </style>
</head>
<body>
<button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i> Menu</button>
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="chat-card">
        <div class="chat-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3><i class="fas fa-headset"></i> Chat Admin</h3>
                    <p>Berbicara dengan <?= htmlspecialchars($admin['name']) ?></p>
                </div>
                <div class="online-status"><i class="fas fa-circle"></i> Online</div>
            </div>
        </div>
        <div class="chat-messages" id="chatMessages">
            <div class="empty-chat">Memulai percakapan...</div>
        </div>
        <div class="chat-input">
            <input type="text" id="messageInput" placeholder="Tulis pesan Anda..." autocomplete="off">
            <button id="sendBtn"><i class="fas fa-paper-plane"></i> Kirim</button>
        </div>
    </div>
</div>
<script>
const adminId = <?= $admin_id ?>;
const userId = <?= $user_id ?>;
let lastMessageId = 0;

function loadMessages() {
    fetch(`get_messages.php?other_id=${adminId}&last_id=${lastMessageId}`)
        .then(res => res.json())
        .then(data => {
            if(data.success && data.messages.length > 0) {
                const container = document.getElementById('chatMessages');
                if(container.children.length === 1 && container.children[0].classList.contains('empty-chat')) {
                    container.innerHTML = '';
                }
                data.messages.forEach(msg => {
                    const isSent = (msg.from_user_id == userId);
                    const div = document.createElement('div');
                    div.className = `message ${isSent ? 'message-sent' : 'message-received'}`;
                    div.innerHTML = `<div class="message-bubble">${escapeHtml(msg.message)}<div class="message-time">${new Date(msg.created_at).toLocaleTimeString()}</div></div>`;
                    container.appendChild(div);
                    if(msg.id > lastMessageId) lastMessageId = msg.id;
                });
                container.scrollTop = container.scrollHeight;
            }
        })
        .catch(err => console.error('Load error:', err));
}

function sendMessage() {
    const input = document.getElementById('messageInput');
    const message = input.value.trim();
    if(message === '') return;
    const formData = new FormData();
    formData.append('to_id', adminId);
    formData.append('message', message);
    fetch('send_message.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                input.value = '';
                loadMessages();
            } else { alert('Gagal: ' + data.error); }
        })
        .catch(err => alert('Error: ' + err));
}

function escapeHtml(str) {
    return str.replace(/[&<>]/g, function(m) {
        if(m === '&') return '&amp;';
        if(m === '<') return '&lt;';
        if(m === '>') return '&gt;';
        return m;
    });
}

document.getElementById('sendBtn').addEventListener('click', sendMessage);
document.getElementById('messageInput').addEventListener('keypress', function(e) {
    if(e.key === 'Enter') sendMessage();
});
loadMessages();
setInterval(loadMessages, 2000);

// Toggle sidebar mobile
const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');
menuToggle.addEventListener('click', () => sidebar.classList.toggle('show'));
document.addEventListener('click', (e) => {
    if(window.innerWidth <= 768 && sidebar.classList.contains('show') && !sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
        sidebar.classList.remove('show');
    }
});
</script>
<?php include 'footer.php'; ?>
</body>
</html>