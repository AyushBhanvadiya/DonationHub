<?php require_once __DIR__ . '/../db.php'; ?>
<nav class="navbar modern">
  <div class="container">
    <a href="index.php" class="brand">Donation<span>Hub</span></a>
    <input type="checkbox" id="nav-toggle">
    <label for="nav-toggle" class="hamburger">&#9776;</label>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="donate.php">Donate</a></li>
      <li><a href="activities.php">Activities</a></li>
      <li><a href="contact.php">Contact</a></li>
      <?php if(isset($_SESSION['user_id'])): ?>
        <li><a href="receipt.php">My Receipts</a></li>
        <li><a href="profile.php">Profile</a></li>
        <?php  
          $uid = intval($_SESSION['user_id']);
          $donation_check = $mysqli->query("SELECT COUNT(*) as cnt FROM donations WHERE user_id={$uid}");
          $donation_row = $donation_check ? $donation_check->fetch_assoc() : ['cnt'=>0];
          if($donation_row['cnt'] > 0): 
        ?>
          <?php 
            $unread = 0; 
            $q = $mysqli->query("SELECT COUNT(*) as c FROM messages WHERE receiver_id={$uid} AND is_read=0"); 
            if($q){ 
              $r = $q->fetch_assoc(); 
              $unread = intval($r['c']); 
            } 
          ?>
          <li><a href="messages.php" id="messages-link">Messages<?php if($unread>0){ echo " <span id=\"msg-count\" style=\"background:#ef4444;color:#fff;border-radius:10px;padding:2px 6px;font-size:12px;\">{$unread}</span>"; } ?></a></li>
          <script>
            // Auto-refresh notification count
            (function() {
              const link = document.getElementById('messages-link');
              const countSpan = document.getElementById('msg-count');
              if (link) {
                setInterval(function() {
                  fetch('messages.php?ajax=count')
                    .then(r => r.json())
                    .then(data => {
                      if (data.count > 0) {
                        if (countSpan) {
                          countSpan.textContent = data.count;
                        } else {
                          link.innerHTML = 'Messages <span id="msg-count" style="background:#ef4444;color:#fff;border-radius:10px;padding:2px 6px;font-size:12px;">' + data.count + '</span>';
                        }
                      } else {
                        if (countSpan) countSpan.remove();
                        link.innerHTML = 'Messages';
                      }
                    })
                    .catch(() => {});
                }, 10000); // Refresh every 10 seconds
              }
            })();
          </script>
        <?php endif; ?>
        <li><a href="logout.php" class="btn btn-outline">Logout</a></li>
      <?php else: ?>
        <li><a href="register.php">Register</a></li>
        <li><a href="login.php" class="btn">Login</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
.navbar.modern { position: sticky; top:0; z-index: 20; background: rgba(255,255,255,0.8); backdrop-filter: blur(10px); border-bottom: 1px solid #eee; }
.navbar.modern .brand { font-weight: 800; letter-spacing: .2px; }
.navbar.modern .nav-links a { position: relative; overflow: hidden; }
.navbar.modern .nav-links a::after { content:""; position:absolute; left:10px; right:10px; bottom:6px; height:2px; background: linear-gradient(90deg,#4f46e5,#7c3aed); transform: scaleX(0); transform-origin: left; transition: transform .25s ease; border-radius: 2px; }
.navbar.modern .nav-links a:hover::after { transform: scaleX(1); }
.navbar.modern .btn { transition: transform .15s ease, box-shadow .15s ease; box-shadow: 0 6px 16px rgba(83,109,254,0.25); }
.navbar.modern .btn:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(83,109,254,0.35); }
</style>
