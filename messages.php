<?php include 'partials/header.php'; ?>
<?php include 'partials/navbar.php'; ?>
<?php
// session_start();
require_once __DIR__ . '/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = intval($_SESSION['user_id']);
$ADMIN_USER_ID = 1; // canonical admin user id used everywhere
$admin_id = $ADMIN_USER_ID;

// ----------------- SEND MESSAGE TO ADMIN -----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']==='send_user') {
    $msg = trim($_POST['message'] ?? '');
    if ($msg !== '') {
        $stmt = $mysqli->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $user_id, $admin_id, $msg);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: messages.php");
    exit;
}

// ----------------- FETCH CONVERSATION WITH ADMIN -----------------
$messages = $mysqli->query(
    "SELECT m.id, m.sender_id, m.receiver_id, m.message, m.created_at, m.is_read, u.name AS sender_name
     FROM messages m
     LEFT JOIN users u ON m.sender_id = u.id
     WHERE (m.sender_id = {$user_id} AND m.receiver_id = {$admin_id})
        OR (m.sender_id = {$admin_id} AND m.receiver_id = {$user_id})
     ORDER BY m.created_at ASC"
);

// ----------------- FETCH BROADCASTS (receiver_id IS NULL) -----------------
$broadcasts = $mysqli->query(
    "SELECT m.*, COALESCE(u.name, 'Admin') AS sender_name
     FROM messages m
     LEFT JOIN users u ON u.id = m.sender_id
     WHERE m.receiver_id IS NULL
     ORDER BY m.created_at DESC"
);

// Mark user's unread messages from admin as read when viewing
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'mark_read') {
    @$mysqli->query("UPDATE messages SET is_read=1 WHERE receiver_id={$user_id} AND sender_id={$admin_id} AND is_read=0");
    echo json_encode(['success' => true]);
    exit;
}

// mark user's unread messages from admin as read on page load
@$mysqli->query("UPDATE messages SET is_read=1 WHERE receiver_id={$user_id} AND sender_id={$admin_id} AND is_read=0");

// AJAX endpoint for notification count
if (isset($_GET['ajax']) && $_GET['ajax'] === 'count') {
    header('Content-Type: application/json');
    $unread_count = 0;
    $q = $mysqli->query("SELECT COUNT(*) as c FROM messages WHERE receiver_id={$user_id} AND is_read=0");
    if ($q) {
        $r = $q->fetch_assoc();
        $unread_count = intval($r['c']);
    }
    echo json_encode(['count' => $unread_count]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Messages</title>
    <style>
        :root { --primary:#4f46e5; --primary-600:#4338ca; --card: rgba(255,255,255,0.9); --border: rgba(15,23,42,0.08); --muted:#64748b; }
        body { font-family: "Poppins", system-ui, Arial, sans-serif; margin: 0; color:#0f172a; background:#0b1220; }
        .page-bg { position: fixed; inset:0; background-image:url('images/transeparent-impact.avif'); background-size:cover; background-position:center; z-index:-2; }
        .page-overlay { position:fixed; inset:0; background:linear-gradient(180deg, rgba(2,6,23,0.30), rgba(2,6,23,0.55)); z-index:-1; }
        .wrap { max-width: 900px; margin: 22px auto; padding: 0 16px; }
        .tabbar { display:flex; gap:8px; margin-bottom:10px; }
        .tab { flex:1; text-align:center; padding:10px; border-radius:12px; border:1px solid #e5e7eb; background:#f8fafc; color:#374151; text-decoration:none; }
        .tab.active { background:var(--primary); color:#fff; border-color:var(--primary); }
        .panel { background:var(--card); border:1px solid var(--border); border-radius:16px; backdrop-filter:blur(8px); box-shadow:0 20px 50px rgba(0,0,0,0.1); }
        .chat { display:flex; flex-direction:column; height: 70vh; }
        .chat-header { padding:14px 16px; border-bottom:1px solid #e5e7eb; }
        .chat-title { margin:0; font-size:18px; }
        .chat-box { flex:1; padding:16px; overflow:auto; background:#f8fafc; }
        .msg-row { display:flex; }
        .msg-row.right { justify-content:flex-end; }
        .msg { max-width:72%; padding:10px 14px; border-radius:14px; margin:6px 0; font-size:14px; line-height:1.5; }
        /* User view: User messages on LEFT (green), Admin messages on RIGHT (blue) */
        .msg-row.left { justify-content: flex-start; }
        .msg-row.right { justify-content: flex-end; }
        .outgoing { /* user messages -> left */
            background: linear-gradient(135deg, #10b981, #059669); /* green gradient */
            color: #ffffff;
            border: none;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            margin-right: auto;
        }
        .incoming { /* admin messages -> right */
            background: linear-gradient(135deg, #6366f1, #4f46e5); /* indigo gradient */
            color: #ffffff;
            margin-left: auto;
            border: none;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }
        .meta { font-size:11px; color:#6b7280; margin-top:4px; }
        .msg.unread { border-left: 3px solid #fbbf24; animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.9; } }
        .chat-form { display:flex; gap:10px; padding:12px; border-top:1px solid #e5e7eb; background:#fff; border-radius:0 0 16px 16px; }
        .chat-form input { flex:1; padding:10px 12px; border:1px solid #d1d5db; border-radius:12px; }
        .btn { background:var(--primary); color:#fff; border:0; padding:10px 14px; border-radius:12px; cursor:pointer; }
        .btn:hover { background:var(--primary-600); }
    </style>
</head>

<body>
    <div class="page-bg"></div>
    <div class="page-overlay"></div>
    <div class="wrap">
        <div class="tabbar">
            <a href="messages.php" class="tab active">Chat with Admin</a>
            <a href="messages.php#announcements" class="tab">Announcements</a>
        </div>
        <div class="panel chat">
            <div class="chat-header">
                <h3 class="chat-title">Chat with Admin</h3>
            </div>
            <div class="chat-box" id="chatBox">
                <?php 
                $messages->data_seek(0); // Reset pointer
                while ($row = $messages->fetch_assoc()): 
                    $isUserSender = ($row['sender_id'] == $user_id);
                    $isUnread = isset($row['is_read']) && $row['is_read'] == 0 && !$isUserSender;
                ?>
                    <div class="msg-row <?= $isUserSender ? 'left' : 'right' ?>">
                        <div class="msg <?= $isUserSender ? 'outgoing' : 'incoming' ?><?= $isUnread ? ' unread' : '' ?>">
                            <?php echo htmlspecialchars($row['message']); ?>
                            <div class="meta" style="color: rgba(255,255,255,0.8);"><?php echo htmlspecialchars($row['created_at']); ?></div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <form id="sendForm" method="post" class="chat-form">
                <input type="hidden" name="action" value="send_user" />
                <input id="msgInput" type="text" name="message" placeholder="Type your message..." required />
                <button type="submit" class="btn"><i class="fas fa-paper-plane"></i></button>
            </form>
        </div>

        <div id="announcements" class="panel" style="margin-top:16px;">
            <div class="chat-header">
                <h3 class="chat-title"><i class="fas fa-bullhorn"></i> Admin Announcements</h3>
            </div>
            <div class="chat-box" id="annBox">
                <?php while ($row = $broadcasts->fetch_assoc()): ?>
                    <div class="msg incoming">
                        <?php echo htmlspecialchars($row['message']); ?>
                        <div class="meta">From: <?php echo $row['sender_id'] == $admin_id ? 'Admin' : htmlspecialchars($row['sender_name']); ?> • <?php echo htmlspecialchars($row['created_at']); ?></div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
    <?php include 'partials/footer.php'; ?>

    <script>
      (function(){
        const box = document.getElementById('chatBox');
        const ann = document.getElementById('annBox');
        const form = document.getElementById('sendForm');
        const input = document.getElementById('msgInput');
        function scrollBottom(){ if(box) { box.scrollTop = box.scrollHeight; } }
        function refresh(){
          fetch('messages.php')
            .then(r=>r.text())
            .then(html=>{
              const temp = document.createElement('div');
              temp.innerHTML = html;
              const newBox = temp.querySelector('#chatBox');
              const newAnn = temp.querySelector('#annBox');
              if (newBox && box) box.innerHTML = newBox.innerHTML;
              if (newAnn && ann) ann.innerHTML = newAnn.innerHTML;
              scrollBottom();
            });
        }
        if (box) scrollBottom();
        if (form) {
          form.addEventListener('submit', function(e){
            e.preventDefault();
            if(!input.value.trim()) return;
            const fd = new FormData(form);
            fetch('messages.php', { method:'POST', body: fd }).then(()=>{ input.value=''; refresh(); });
          });
        }
        setInterval(refresh, 5000);
        
        // Mark messages as read when viewing
        function markAsRead() {
            fetch('messages.php?action=mark_read', { method: 'POST' });
        }
        if (box) {
            markAsRead();
            // Mark as read when scrolling to bottom (viewing messages)
            box.addEventListener('scroll', function() {
                if (box.scrollTop + box.clientHeight >= box.scrollHeight - 10) {
                    markAsRead();
                }
            });
        }
      })();
    </script>
</body>

</html>