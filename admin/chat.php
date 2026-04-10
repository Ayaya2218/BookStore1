<?php
require_once '../config/db.php';
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}
$admin_id = $_SESSION['user_id'];

// Daftar customer yang pernah chat atau semua user
$customers = $pdo->query("SELECT DISTINCT u.id, u.name, u.email 
                          FROM users u 
                          WHERE u.role = 'user' 
                          AND (EXISTS (SELECT 1 FROM chat_messages WHERE from_user_id = u.id OR to_user_id = u.id))
                          ORDER BY u.name")->fetchAll();
if(empty($customers)){
    $customers = $pdo->query("SELECT id, name, email FROM users WHERE role='user' ORDER BY name")->fetchAll();
}
$selected_customer_id = isset($_GET['customer_id']) ? (int)$_GET['customer_id'] : ($customers[0]['id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Customer - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        /* Sidebar hitam (akan di-include dari file terpisah, tapi style tambahan biar aman) */
        .sidebar {
            background: #1a1a1a;
            min-height: 100vh;
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s;
            box-shadow: 2px 0 10px rgba(0,0,0,0.3);
        }
        .sidebar .nav-link {
            color: #ccc;
            border-radius: 8px;
            margin: 5px 10px;
            transition: 0.2s;
            padding: 10px 15px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #e67e22;
            color: white;
        }
        .main-content {
            margin-left: 260px;
            padding: 20px 30px;
            transition: all 0.3s;
        }
        .menu-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1100;
            background: #e67e22;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 12px;
        }
        @media (max-width: 768px) {
            .sidebar { left: -260px; }
            .sidebar.show { left: 0; }
            .main-content { margin-left: 0; padding: 15px; }
            .menu-toggle { display: block; }
        }
        /* Chat area putih-oranye */
        .chat-wrapper { display: flex; gap: 20px; margin-top: 20px; flex-wrap: wrap; }
        .customer-list {
            background: white;
            border-radius: 24px;
            width: 280px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            height: 600px;
            overflow-y: auto;
        }
        .customer-list h5 {
            color: #e67e22;
            margin-bottom: 15px;
            border-left: 3px solid #e67e22;
            padding-left: 10px;
        }
        .customer-item {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 12px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: 0.2s;
        }
        .customer-item:hover {
            background: #e67e22;
            color: white;
            transform: translateX(3px);
        }
        .customer-item.active {
            background: #e67e22;
            color: white;
        }
        .customer-name { font-weight: 600; }
        .customer-email { font-size: 0.75rem; color: #aaa; margin-top: 4px; }
        .customer-item.active .customer-email { color: #fff3e0; }
        .chat-area {
            flex: 1;
            background: white;
            border-radius: 24px;
            display: flex;
            flex-direction: column;
            height: 600px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .chat-header {
            background: #f8f9fa;
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
        }
        .chat-header h5 {
            margin: 0;
            color: #e67e22;
        }
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background: #fff;
        }
        .message { margin-bottom: 15px; display: flex; }
        .message-sent { justify-content: flex-end; }
        .message-received { justify-content: flex-start; }
        .message-bubble {
            max-width: 70%;
            padding: 10px 15px;
            border-radius: 20px;
            word-wrap: break-word;
        }
        .message-sent .message-bubble {
            background: #e67e22;
            color: white;
            border-bottom-right-radius: 4px;
        }
        .message-received .message-bubble {
            background: #f1f1f1;
            color: #333;
            border-bottom-left-radius: 4px;
        }
        .message-time {
            font-size: 0.7rem;
            margin-top: 5px;
            opacity: 0.7;
            text-align: right;
        }
        .chat-input {
            padding: 15px;
            background: #f8f9fa;
            border-top: 1px solid #eee;
            display: flex;
            gap: 10px;
        }
        .chat-input input {
            flex: 1;
            background: white;
            border: 1px solid #ddd;
            border-radius: 40px;
            padding: 10px 15px;
            color: #333;
        }
        .chat-input input:focus {
            outline: none;
            border-color: #e67e22;
        }
        .chat-input button {
            background: #e67e22;
            border: none;
            border-radius: 40px;
            padding: 10px 20px;
            color: white;
            font-weight: bold;
            transition: 0.2s;
        }
        .chat-input button:hover {
            background: #d35400;
            transform: scale(1.02);
        }
        .empty-chat {
            text-align: center;
            color: #aaa;
            padding: 50px;
        }
        @media (max-width: 768px) {
            .customer-list { width: 100%; height: auto; max-height: 250px; }
            .chat-area { height: 500px; }
        }
    </style>
</head>
<body>
<button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i> Menu</button>
<?php include 'sidebar_admin.php'; ?>
<div class="main-content">
    <div class="chat-wrapper">
        <!-- Daftar Customer -->
        <div class="customer-list">
            <h5><i class="fas fa-users"></i> Customer</h5>
            <?php foreach($customers as $cust): ?>
                <div class="customer-item <?= $selected_customer_id == $cust['id'] ? 'active' : '' ?>" data-id="<?= $cust['id'] ?>" data-name="<?= htmlspecialchars($cust['name']) ?>">
                    <div class="customer-name"><?= htmlspecialchars($cust['name']) ?></div>
                    <div class="customer-email"><?= htmlspecialchars($cust['email']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
        <!-- Area Chat -->
        <div class="chat-area" id="chatArea">
            <div class="chat-header">
                <h5><i class="fas fa-comment"></i> <span id="customerName"><?= $selected_customer_id ? 'Memuat...' : 'Pilih customer' ?></span></h5>
            </div>
            <div class="chat-messages" id="chatMessages">
                <div class="empty-chat">Pilih customer untuk memulai percakapan</div>
            </div>
            <div class="chat-input">
                <input type="text" id="messageInput" placeholder="Tulis pesan..." autocomplete="off">
                <button id="sendBtn"><i class="fas fa-paper-plane"></i> Kirim</button>
            </div>
        </div>
    </div>
</div>
<script>
let currentCustomerId = <?= $selected_customer_id ?>;
let adminId = <?= $admin_id ?>;
let lastMessageId = 0;
let isFirstLoad = true;

function loadMessages() {
    if(!currentCustomerId) return;
    let url = `../get_messages.php?other_id=${currentCustomerId}`;
    if (!isFirstLoad) {
        url += `&last_id=${lastMessageId}`;
    }
    fetch(url)
        .then(res => res.json())
        .then(data => {
            if(data.success && data.messages.length > 0) {
                const container = document.getElementById('chatMessages');
                if(isFirstLoad) {
                    container.innerHTML = '';
                    isFirstLoad = false;
                }
                data.messages.forEach(msg => {
                    if(msg.id > lastMessageId) {
                        const isSent = (msg.from_user_id == adminId);
                        const div = document.createElement('div');
                        div.className = `message ${isSent ? 'message-sent' : 'message-received'}`;
                        div.innerHTML = `<div class="message-bubble">${escapeHtml(msg.message)}<div class="message-time">${new Date(msg.created_at).toLocaleTimeString()}</div></div>`;
                        container.appendChild(div);
                        lastMessageId = msg.id;
                    }
                });
                container.scrollTop = container.scrollHeight;
            } else if(isFirstLoad && data.success && data.messages.length === 0) {
                document.getElementById('chatMessages').innerHTML = '<div class="empty-chat">Belum ada pesan dengan customer ini.</div>';
                isFirstLoad = false;
            }
        })
        .catch(err => console.error('Load error:', err));
}

function sendMessage() {
    const input = document.getElementById('messageInput');
    const message = input.value.trim();
    if(!currentCustomerId || message === '') return;
    const formData = new FormData();
    formData.append('to_id', currentCustomerId);
    formData.append('message', message);
    fetch('../send_message.php', { method: 'POST', body: formData })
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

document.querySelectorAll('.customer-item').forEach(item => {
    item.addEventListener('click', function() {
        currentCustomerId = this.dataset.id;
        document.getElementById('customerName').innerText = this.dataset.name;
        const container = document.getElementById('chatMessages');
        container.innerHTML = '<div class="empty-chat">Memuat percakapan...</div>';
        lastMessageId = 0;
        isFirstLoad = true;
        loadMessages();
        document.querySelectorAll('.customer-item').forEach(i => i.classList.remove('active'));
        this.classList.add('active');
    });
});
document.getElementById('sendBtn').addEventListener('click', sendMessage);
document.getElementById('messageInput').addEventListener('keypress', function(e) {
    if(e.key === 'Enter') sendMessage();
});
if(currentCustomerId) {
    loadMessages();
    setInterval(loadMessages, 2000);
}
const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');
menuToggle.addEventListener('click', () => sidebar.classList.toggle('show'));
</script>
<?php include 'footer.php'; ?>
</body>
</html>