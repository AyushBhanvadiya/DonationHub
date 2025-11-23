<?php
session_start();
include '../middleware/admin_auth.php';
include_once '../config.php';

// Use a single canonical admin user ID across site for messaging
$ADMIN_USER_ID = 1;
$adminId = $ADMIN_USER_ID;

// ----------------- HANDLE SEND (USER) -----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send_user') {
    $msg = trim($_POST['message'] ?? '');
    $receiverId = intval($_POST['receiver_id'] ?? 0);
    if ($adminId > 0 && $receiverId > 0 && $msg !== '') {
        $stmt = $mysqli->prepare("INSERT INTO messages (sender_id, receiver_id, message, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iis", $adminId, $receiverId, $msg);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: messages.php?user=" . $receiverId);
    exit;
}

// ----------------- HANDLE SEND (BROADCAST) -----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send_broadcast') {
    $msg = trim($_POST['message'] ?? '');
    if ($adminId > 0 && $msg !== '') {
        // Store broadcast with NULL receiver_id so all users can see it
        $stmt = $mysqli->prepare("INSERT INTO messages (sender_id, receiver_id, message, created_at) VALUES (?, NULL, ?, NOW())");
        if ($stmt) {
            $stmt->bind_param("is", $adminId, $msg);
            $stmt->execute();
            $stmt->close();
        } else {
            // Fallback: if NULL not allowed, use a special admin broadcast user ID
            $stmt = $mysqli->prepare("INSERT INTO messages (sender_id, receiver_id, message, created_at) VALUES (?, 0, ?, NOW())");
            $stmt->bind_param("is", $adminId, $msg);
            $stmt->execute();
            $stmt->close();
        }
    }
    header("Location: messages.php?tab=broadcast");
    exit;
}

// ----------------- USER LIST (participants with admin) -----------------
$users = [];
$userQuery = $mysqli->query("SELECT u.id, u.name, MAX(m.created_at) AS last_time,
    (SELECT COUNT(*) FROM messages WHERE sender_id = u.id AND receiver_id = {$adminId} AND is_read = 0) AS unread_count
    FROM users u
    JOIN messages m ON (m.sender_id = u.id AND m.receiver_id = {$adminId}) OR (m.sender_id = {$adminId} AND m.receiver_id = u.id)
    GROUP BY u.id, u.name
    ORDER BY last_time DESC");
while ($row = mysqli_fetch_assoc($userQuery)) { $users[] = $row; }

// ----------------- SELECTED VIEW -----------------
$activeTab = isset($_GET['tab']) && $_GET['tab'] === 'broadcast' ? 'broadcast' : 'chat';
$activeUserId = isset($_GET['user']) ? intval($_GET['user']) : (count($users) ? intval($users[0]['id']) : 0);

// ----------------- FETCH MESSAGES FOR VIEW -----------------
if ($activeTab === 'broadcast') {
    $messages = $mysqli->query("SELECT m.*, u.name AS sender_name
        FROM messages m
        LEFT JOIN users u ON u.id = m.sender_id
        WHERE m.receiver_id IS NULL
        ORDER BY m.created_at ASC");
} else {
    $messages = $mysqli->query("SELECT m.*, su.name AS sender_name, ru.name AS receiver_name
        FROM messages m
        LEFT JOIN users su ON su.id = m.sender_id
        LEFT JOIN users ru ON ru.id = m.receiver_id
        WHERE (m.sender_id = {$adminId} AND m.receiver_id = {$activeUserId})
           OR (m.sender_id = {$activeUserId} AND m.receiver_id = {$adminId})
        ORDER BY m.created_at ASC");
    
    // Mark messages as read when admin views them
    if ($activeUserId > 0) {
        @$mysqli->query("UPDATE messages SET is_read=1 WHERE receiver_id={$adminId} AND sender_id={$activeUserId} AND is_read=0");
    }
}

// ----------------- AJAX COUNT RESPONSE -----------------
if (isset($_GET['ajax']) && $_GET['ajax'] === 'count') {
    header('Content-Type: application/json');
    $unread_count = 0;
    $q = $mysqli->query("SELECT COUNT(*) as c FROM messages WHERE receiver_id={$adminId} AND is_read=0");
    if ($q) {
        $r = $q->fetch_assoc();
        $unread_count = intval($r['c']);
    }
    echo json_encode(['count' => $unread_count]);
    exit;
}

// ----------------- AJAX UNREAD COUNTS FOR ALL USERS -----------------
if (isset($_GET['ajax']) && $_GET['ajax'] === 'unread_counts') {
    header('Content-Type: application/json');
    $counts = [];
    $q = $mysqli->query("SELECT sender_id, COUNT(*) as c FROM messages WHERE receiver_id={$adminId} AND is_read=0 GROUP BY sender_id");
    while ($row = mysqli_fetch_assoc($q)) {
        $counts[strval($row['sender_id'])] = intval($row['c']); // Convert to string for JS matching
    }
    echo json_encode($counts);
    exit;
}

// ----------------- AJAX LIST RESPONSE -----------------
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    if ($activeTab === 'broadcast') {
        while($row = mysqli_fetch_assoc($messages)) {
            $isAdminSender = ($row['sender_id'] == $adminId);
            echo '<div class="msg-row ' . ($isAdminSender ? 'left' : 'right') . '">';
            echo '<div class="msg ' . ($isAdminSender ? 'outgoing' : 'incoming') . '">';
            echo htmlspecialchars($row['message']);
            echo '<div class="meta">' . htmlspecialchars($row['created_at']) . '</div>';
            echo '</div></div>';
        }
    } else {
        while($row = mysqli_fetch_assoc($messages)) {
            $isAdminSender = ($row['sender_id'] == $adminId);
            echo '<div class="msg-row ' . ($isAdminSender ? 'left' : 'right') . '">';
            echo '<div class="msg ' . ($isAdminSender ? 'outgoing' : 'incoming') . '">';
            echo htmlspecialchars($row['message']);
            echo '<div class="meta">' . htmlspecialchars($row['created_at']) . '</div>';
            echo '</div></div>';
        }
    }
    exit;
}
?>
<?php include __DIR__ . '/partials/navbar.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Messages</title>
  <style>
    :root { --primary:#4f46e5; --primary-600:#4338ca; --card: rgba(255,255,255,0.85); --border: rgba(15,23,42,0.08); --muted:#64748b; }
    body { font-family: "Poppins", system-ui, Arial, sans-serif; margin: 0; color:#0f172a; background:#0b1220; min-height:100vh; }
    .page-bg { position: fixed; inset:0; background-image:url('../images/admindashboard.jpeg'); background-size:cover; background-position:center; z-index:-2; }
    .page-overlay { position:fixed; inset:0; background:linear-gradient(180deg, rgba(2,6,23,0.30), rgba(2,6,23,0.55)); z-index:-1; }
    .wrapper { max-width:1200px; margin:20px auto; padding:0 16px; display:grid; grid-template-columns: 300px 1fr; gap:16px; }
    .panel { background:var(--card); border:1px solid var(--border); border-radius:16px; backdrop-filter:blur(8px); box-shadow:0 20px 50px rgba(0,0,0,0.1); }
    .sidebar { padding:14px; display:flex; flex-direction:column; gap:12px; }
    .sidebar .tabbar { display:flex; gap:8px; }
    .tab { flex:1; text-align:center; padding:8px 10px; border-radius:10px; border:1px solid #e5e7eb; background:#f8fafc; color:#374151; text-decoration:none; font-size:14px; }
    .tab.active { background:var(--primary); color:#fff; border-color:var(--primary); }
    .users { margin-top:6px; display:flex; flex-direction:column; gap:6px; }
    .user { display:flex; align-items:center; gap:10px; padding:10px; border-radius:12px; text-decoration:none; color:#111827; border:1px solid #e5e7eb; background:#fff; position: relative; }
    .user.active { background:#eef2ff; border-color:var(--primary); }
    .unread-badge { position: absolute; top: 8px; right: 8px; background: #ef4444; color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 600; }
    .user .avatar { width:32px; height:32px; border-radius:50%; background:#e0e7ff; display:flex; align-items:center; justify-content:center; font-weight:700; color:var(--primary); }
    .chat { display:flex; flex-direction:column; height:78vh; }
    .chat-header { padding:14px 16px; border-bottom:1px solid #e5e7eb; display:flex; align-items:center; justify-content:space-between; }
    .chat-title { margin:0; font-size:18px; }
    .chat-box { flex:1; padding:16px; overflow:auto; background:#f8fafc; }
    .msg-row { display:flex; }
    .msg-row.right { justify-content:flex-end; }
    .msg { max-width:72%; padding:10px 14px; border-radius:14px; margin:6px 0; font-size:14px; line-height:1.5; }
    /* Admin view: Admin messages on LEFT (blue), User messages on RIGHT (green) */
    .msg-row.left { justify-content: flex-start; }
    .msg-row.right { justify-content: flex-end; }
    .outgoing { /* admin messages -> left */
      background: linear-gradient(135deg, #6366f1, #4f46e5); /* indigo gradient */
      color: #ffffff;
      border: none;
      box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
      margin-right: auto;
    }
    .incoming { /* user messages -> right */
      background: linear-gradient(135deg, #10b981, #059669); /* green gradient */
      color: #ffffff;
      margin-left: auto;
      border: none;
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }
    .msg.unread { border-left: 3px solid #fbbf24; animation: pulse 2s infinite; }
    @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.9; } }
    .meta { font-size:11px; color:#6b7280; margin-top:4px; }
    .chat-form { display:flex; gap:10px; padding:12px; border-top:1px solid #e5e7eb; background:#fff; border-radius:0 0 16px 16px; }
    .chat-form input { flex:1; padding:10px 12px; border:1px solid #d1d5db; border-radius:12px; }
    .btn { background:var(--primary); color:#fff; border:0; padding:10px 14px; border-radius:12px; cursor:pointer; }
    .btn:hover { background:var(--primary-600); }
    @media (max-width: 900px){ .wrapper { grid-template-columns: 1fr; } .chat { height: 72vh; } }
  </style>
</head>
<body>
  <div class="page-bg"></div>
  <div class="page-overlay"></div>
  <div class="wrapper">
    <!-- Sidebar -->
    <div class="panel sidebar">
      <div class="tabbar">
        <a class="tab <?= $activeTab==='chat' ? 'active' : '' ?>" href="messages.php">Chats</a>
        <a class="tab <?= $activeTab==='broadcast' ? 'active' : '' ?>" href="messages.php?tab=broadcast">Broadcast</a>
      </div>
      <?php if ($activeTab==='chat'): ?>
        <div class="users">
          <?php if (empty($users)): ?>
            <div style="color:#64748b; padding:8px; text-align:center;">No conversations yet</div>
          <?php else: ?>
            <?php foreach ($users as $u): 
              $unreadCount = isset($u['unread_count']) ? intval($u['unread_count']) : 0;
            ?>
              <a class="user <?= ($activeUserId == $u['id']) ? 'active' : '' ?>" href="messages.php?user=<?= $u['id'] ?>">
                <div class="avatar"><?= strtoupper(substr($u['name'],0,1)) ?></div>
                <div style="flex: 1;">
                  <div style="font-weight:600; font-size:14px;"><?= htmlspecialchars($u['name']) ?></div>
                  <div style="font-size:12px; color:#64748b;">Last: <?= htmlspecialchars($u['last_time']) ?></div>
                </div>
                <?php if ($unreadCount > 0): ?>
                  <span class="unread-badge"><?= $unreadCount > 9 ? '9+' : $unreadCount ?></span>
                <?php endif; ?>
              </a>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <div style="color:#64748b; padding:8px 4px; font-size:13px;">Broadcast messages are visible to all users.</div>
      <?php endif; ?>
    </div>

    <!-- Chat Area -->
    <div class="panel chat">
      <div class="chat-header">
        <?php if ($activeTab==='broadcast'): ?>
          <h3 class="chat-title"><i class="fas fa-bullhorn"></i> General Broadcast</h3>
        <?php else: ?>
          <h3 class="chat-title"><i class="fas fa-user"></i> 
            <?php 
            $title = 'Select a user';
            foreach ($users as $u) { if ($u['id'] == $activeUserId) { $title = $u['name']; break; } }
            echo htmlspecialchars($title);
            ?>
          </h3>
        <?php endif; ?>
      </div>
      <div class="chat-box" id="chatBox">
        <?php if ($activeTab==='broadcast'): ?>
          <?php while($row = mysqli_fetch_assoc($messages)): ?>
            <?php $isAdminSender = ($row['sender_id'] == $adminId); ?>
            <div class="msg-row <?= $isAdminSender ? 'left' : 'right' ?>">
              <div class="msg <?= $isAdminSender ? 'outgoing' : 'incoming' ?>">
                <?= htmlspecialchars($row['message']) ?>
                <div class="meta">From: <?= $isAdminSender ? 'Admin' : htmlspecialchars($row['sender_name'] ?? 'User') ?> • <?= htmlspecialchars($row['created_at']) ?></div>
              </div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <?php if ($activeUserId === 0): ?>
            <div style="color:#64748b; text-align:center; margin-top:12px;">Pick a conversation from the left.</div>
          <?php endif; ?>
          <?php 
          mysqli_data_seek($messages, 0); // Reset pointer
          while($row = mysqli_fetch_assoc($messages)): 
            $isAdminSender = ($row['sender_id'] == $adminId);
            $isUnread = isset($row['is_read']) && $row['is_read'] == 0 && !$isAdminSender;
          ?>
            <div class="msg-row <?= $isAdminSender ? 'left' : 'right' ?>">
              <div class="msg <?= $isAdminSender ? 'outgoing' : 'incoming' ?><?= $isUnread ? ' unread' : '' ?>">
                <?= htmlspecialchars($row['message']) ?>
                <div class="meta" style="color: rgba(255,255,255,0.8);"><?= htmlspecialchars($row['created_at']) ?></div>
              </div>
            </div>
          <?php endwhile; ?>
        <?php endif; ?>
      </div>

      <?php if ($activeTab==='broadcast'): ?>
        <form id="sendForm" method="post" class="chat-form">
          <input type="hidden" name="action" value="send_broadcast" />
          <input id="msgInput" type="text" name="message" placeholder="Write a general message for all users..." required />
          <button type="submit" class="btn"><i class="fas fa-paper-plane"></i></button>
        </form>
      <?php else: ?>
        <?php if ($activeUserId > 0): ?>
          <form id="sendForm" method="post" class="chat-form">
            <input type="hidden" name="action" value="send_user" />
            <input type="hidden" name="receiver_id" value="<?= $activeUserId ?>" />
            <input id="msgInput" type="text" name="message" placeholder="Type a message to <?= htmlspecialchars($title) ?>..." required />
            <button type="submit" class="btn"><i class="fas fa-paper-plane"></i></button>
          </form>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
  <?php // Mark as read is handled above in the message fetching section ?>
  <script>
    (function(){
      const box = document.getElementById('chatBox');
      const form = document.getElementById('sendForm');
      const input = document.getElementById('msgInput');
      const params = new URLSearchParams(window.location.search);
      function scrollBottom(){ if(box) { box.scrollTop = box.scrollHeight; } }
      function refresh(){
        const p = new URLSearchParams(window.location.search);
        p.set('ajax','1');
        fetch('messages.php?' + p.toString()).then(r=>r.text()).then(html=>{ box.innerHTML = html; scrollBottom(); });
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
      
      // Refresh unread counts in sidebar
      function refreshUnreadCounts() {
        fetch('messages.php?ajax=unread_counts').then(r=>r.json()).then(data=>{
          // Update sidebar badges
          document.querySelectorAll('.user').forEach(userEl => {
            const href = userEl.getAttribute('href');
            if (!href) return;
            const url = new URL(href, window.location.origin);
            const userId = url.searchParams.get('user');
            if (!userId) return;
            
            const badge = userEl.querySelector('.unread-badge');
            const count = data[userId] || data[String(userId)] || 0;
            if (count > 0) {
              if (!badge) {
                const newBadge = document.createElement('span');
                newBadge.className = 'unread-badge';
                userEl.appendChild(newBadge);
              }
              userEl.querySelector('.unread-badge').textContent = count > 9 ? '9+' : count;
            } else if (badge) {
              badge.remove();
            }
          });
        }).catch(() => {});
      }
      setInterval(refreshUnreadCounts, 3000);
      refreshUnreadCounts(); // Initial load
    })();
  </script>
</body>
</html>
