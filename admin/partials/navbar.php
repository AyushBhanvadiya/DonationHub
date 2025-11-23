<?php
$activePage = basename($_SERVER['PHP_SELF']);
?>
<style>
.navbar {
    background: rgba(255,255,255,0.8);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid #e5e7eb;
    position: relative;
}
.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 14px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.nav-brand {
    font-size: 22px;
    font-weight: 800;
    letter-spacing: 0.3px;
    text-decoration: none;
    color: #111827;
}
.nav-brand span {
    color: #4f46e5;
}
.nav-links {
    display: flex;
    gap: 14px;
    align-items: center;
}
.nav-link {
    text-decoration: none;
    color: #111827;
    padding: 8px 10px;
    border-radius: 10px;
    transition: all 0.2s;
}
.nav-link:hover {
    background: rgba(79,70,229,0.1);
}
.nav-link.active {
    background: rgba(79,70,229,0.1);
}
.nav-link.logout {
    padding: 8px 14px;
    border: 1px solid #4f46e5;
    border-radius: 10px;
    font-size: 15px;
    color: #4f46e5;
    background: transparent;
}
.nav-link.logout:hover {
    background: #4f46e5;
    color: white;
}
.mobile-toggle {
    display: none;
    background: none;
    border: none;
    font-size: 20px;
    color: #111827;
    cursor: pointer;
    padding: 8px;
}
@media (max-width: 768px) {
    .nav-links {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(10px);
        flex-direction: column;
        gap: 8px;
        padding: 16px 20px;
        border-bottom: 1px solid #e5e7eb;
        transform: translateY(-100%);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }
    .nav-links.open {
        transform: translateY(0);
        opacity: 1;
        visibility: visible;
    }
    .mobile-toggle {
        display: block;
    }
    .nav-link {
        width: 100%;
        text-align: center;
        padding: 12px;
    }
}
</style>
<nav class="navbar">
    <div class="nav-container">
        <a href="index.php" class="nav-brand">Admin<span>Hub</span></a>
        <button class="mobile-toggle" id="mobileToggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="nav-links" id="navLinks">
            <a href="index.php" class="nav-link <?= $activePage==='index.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="catagories.php" class="nav-link <?= $activePage==='catagories.php' ? 'active' : '' ?>">Categories</a>
            <a href="activities.php" class="nav-link <?= $activePage==='activities.php' ? 'active' : '' ?>">Activities</a>
            <?php 
            // unread from users to admin
            $unreadAdmin = 0;
            if (isset($mysqli)) {
                $res = $mysqli->query("SELECT COUNT(*) c FROM messages WHERE receiver_id=1 AND is_read=0");
                if ($res) { $row=$res->fetch_assoc(); $unreadAdmin = intval($row['c']); }
            }
            ?>
            <a href="messages.php" class="nav-link <?= $activePage==='messages.php' ? 'active' : '' ?>" title="Messages" id="admin-messages-link">
                <i class="fas fa-envelope"></i> Messages<?php if($unreadAdmin>0){ echo " <span id=\"admin-msg-count\" style=\"background:#ef4444;color:#fff;border-radius:10px;padding:2px 6px;font-size:12px;\">{$unreadAdmin}</span>"; } ?>
            </a>
            <script>
              // Auto-refresh admin notification count
              (function() {
                const link = document.getElementById('admin-messages-link');
                const countSpan = document.getElementById('admin-msg-count');
                if (link) {
                  setInterval(function() {
                    fetch('messages.php?ajax=count')
                      .then(r => r.json())
                      .then(data => {
                        if (data.count > 0) {
                          if (countSpan) {
                            countSpan.textContent = data.count;
                          } else {
                            link.innerHTML = '<i class="fas fa-envelope"></i> Messages <span id="admin-msg-count" style="background:#ef4444;color:#fff;border-radius:10px;padding:2px 6px;font-size:12px;">' + data.count + '</span>';
                          }
                        } else {
                          if (countSpan) countSpan.remove();
                          link.innerHTML = '<i class="fas fa-envelope"></i> Messages';
                        }
                      })
                      .catch(() => {});
                  }, 10000); // Refresh every 10 seconds
                }
              })();
            </script>
            <a href="logout.php" class="nav-link logout">Logout</a>
        </div>
    </div>
</nav>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('mobileToggle');
    const navLinks = document.getElementById('navLinks');
    
    if (toggle && navLinks) {
        toggle.addEventListener('click', function() {
            navLinks.classList.toggle('open');
            const icon = toggle.querySelector('i');
            if (navLinks.classList.contains('open')) {
                icon.className = 'fas fa-times';
            } else {
                icon.className = 'fas fa-bars';
            }
        });
        
        // Close menu when clicking on a link
        navLinks.addEventListener('click', function(e) {
            if (e.target.classList.contains('nav-link')) {
                navLinks.classList.remove('open');
                const icon = toggle.querySelector('i');
                icon.className = 'fas fa-bars';
            }
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!toggle.contains(e.target) && !navLinks.contains(e.target)) {
                navLinks.classList.remove('open');
                const icon = toggle.querySelector('i');
                icon.className = 'fas fa-bars';
            }
        });
    }
});
</script>

