<?php
session_start();
include '../middleware/admin_auth.php';
include_once '../config.php';

// ================== HANDLE STATUS UPDATE ==================
if (isset($_GET['fulfill_id'])) {
    $id = intval($_GET['fulfill_id']);
    
    // Get donation details before updating
    $donation_query = mysqli_query($mysqli, "SELECT d.*, u.name as user_name FROM donations d JOIN users u ON d.user_id = u.id WHERE d.id = $id AND d.status = 'pledged'");
    $donation = mysqli_fetch_assoc($donation_query);
    
    if ($donation) {
        // Update donation status
        $update_result = mysqli_query($mysqli, "UPDATE donations SET status='completed' WHERE id=$id AND status='pledged'");
        
        if ($update_result) {
            // Create receipt for the donation
            $receipt_number = 'RCT-' . str_pad(rand(100000, 999999), 6, '0', STR_PAD_LEFT);
            $receipt_result = mysqli_query($mysqli, "INSERT INTO receipts (donation_id, receipt_number) VALUES ($id, '$receipt_number')");
            
            if ($receipt_result) {
                // Get the receipt ID
                $receipt_id = mysqli_insert_id($mysqli);
                
                // Send notification to user about receipt availability
                $base_url = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI'], 1);
                $receipt_url = $base_url . "/receipt.php?id=" . $receipt_id;
                $message = "Your donation (ID: {$donation['id']}, Category: {$donation['category']}) has been fulfilled! You can now download your receipt: " . $receipt_url;
                
                $message_result = mysqli_query($mysqli, "INSERT INTO messages (sender_id, receiver_id, message) VALUES (0, {$donation['user_id']}, '" . mysqli_real_escape_string($mysqli, $message) . "')");
                
                if (!$message_result) {
                    error_log("Failed to send notification: " . mysqli_error($mysqli));
                }
            } else {
                error_log("Failed to create receipt: " . mysqli_error($mysqli));
            }
        } else {
            error_log("Failed to update donation status: " . mysqli_error($mysqli));
        }
    } else {
        error_log("Donation not found or not in pledged status: ID $id");
    }
    
    header("Location: index.php"); // reload page to update stats
    exit;
}

// ================== HANDLE DONATION DELETE ==================
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    
    // Get donation details before deleting
    $donation_query = mysqli_query($mysqli, "SELECT d.*, u.name as user_name FROM donations d JOIN users u ON d.user_id = u.id WHERE d.id = $id AND d.status = 'pledged'");
    $donation = mysqli_fetch_assoc($donation_query);
    
    if ($donation) {
        // Delete the donation
        mysqli_query($mysqli, "DELETE FROM donations WHERE id = $id AND status = 'pledged'");
        
        // Add notification message to user
        $message = "Your donation (ID: {$donation['id']}, Category: {$donation['category']}) has been removed by admin.";
        mysqli_query($mysqli, "INSERT INTO messages (sender_id, receiver_id, message) VALUES (0, {$donation['user_id']}, '" . mysqli_real_escape_string($mysqli, $message) . "')");
    }
    
    header("Location: index.php");
    exit;
}

// ================== DASHBOARD STATS ==================
$total_donations = mysqli_fetch_assoc(mysqli_query($mysqli, "SELECT COUNT(*) as count FROM donations"))['count'];
$total_amount = mysqli_fetch_assoc(mysqli_query($mysqli, "SELECT SUM(amount) as sum FROM donations"))['sum'];
$pending_donations = mysqli_fetch_assoc(mysqli_query($mysqli, "SELECT COUNT(*) as count FROM donations WHERE status='pledged'"))['count'];
$completed_donations = mysqli_fetch_assoc(mysqli_query($mysqli, "SELECT COUNT(*) as count FROM donations WHERE status='completed'"))['count'];

// ================== RECENT DONATIONS ==================
$query_search = '';
if (isset($_GET['q'])) {
    $q_raw = trim($_GET['q']);
    if ($q_raw !== '') {
        $q = mysqli_real_escape_string($mysqli, $q_raw);
        $numeric_filter = is_numeric($q_raw) ? " OR d.id = {$q} OR d.amount = {$q} OR d.quantity = {$q}" : '';
        $query_search = "WHERE u.name LIKE '%{$q}%' OR c.category_name LIKE '%{$q}%' OR d.payment_id LIKE '%{$q}%' OR d.status LIKE '%{$q}%'{$numeric_filter}";
    }
}
$result = mysqli_query(
    $mysqli,
    "SELECT d.id, u.name AS user_name, c.category_name, d.amount, d.quantity, d.payment_id, d.status, d.created_at
     FROM donations d
     LEFT JOIN categories c ON d.category = c.id
     JOIN users u ON d.user_id = u.id
     {$query_search}
     ORDER BY d.created_at DESC 
     " . ($query_search !== '' ? "" : "LIMIT 10") . ""
);
// ================== AJAX ROWS RESPONSE ==================
if (isset($_GET['ajax'])) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<tr>';
        echo '<td>' . $row['id'] . '</td>';
        echo '<td>' . htmlspecialchars($row['user_name']) . '</td>';
        echo '<td>' . htmlspecialchars($row['category_name']) . '</td>';
        echo '<td>' . $row['amount'] . '</td>';
        echo '<td>' . $row['quantity'] . '</td>';
        echo '<td>' . $row['payment_id'] . '</td>';
        echo '<td>' . ($row['status'] === 'pledged' ? '<span class="status-pill status-pledged">Pledged</span>' : '<span class="status-pill status-completed">Completed</span>') . '</td>';
        echo '<td>' . $row['created_at'] . '</td>';
        if ($row['status'] === 'pledged') {
            echo '<td class="action-buttons">';
            echo '<a href="?fulfill_id=' . $row['id'] . '" class="btn-fulfill">Mark Fulfilled</a>';
            echo '<a href="?delete_id=' . $row['id'] . '" class="btn-delete" onclick="return confirm(\'Are you sure you want to delete this donation?\')">Delete</a>';
            echo '</td>';
        } else {
            echo '<td>✔</td>';
        }
        echo '</tr>';
    }
    exit;
}
// ================== DONATIONS BY CATEGORY ==================
$cat_result = mysqli_query(
    $mysqli,
    "SELECT c.category_name, COUNT(d.id) as total
     FROM donations d
     LEFT JOIN categories c ON d.category = c.id
     GROUP BY c.category_name"
);

$categories = [];
$cat_counts = [];
while ($row = mysqli_fetch_assoc($cat_result)) {
    $categories[] = $row['category_name'];
    $cat_counts[] = $row['total'];
}


?>
<?php include __DIR__ . '/partials/navbar.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!DOCTYPE html>
<html lang="en">

<head>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <meta charset="UTF-8">
    <title>Admin Dashboard - Donations</title>
    <style>
        :root {
            --bg-overlay: rgba(255, 255, 255, 0.65);
            --primary: #4f46e5;
            --primary-600: #4338ca;
            --text: #0f172a;
            --muted: #64748b;
            --card: rgba(255, 255, 255, 0.85);
            --border: rgba(15, 23, 42, 0.08);
        }

        body {
            font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: var(--text);
            background: #0b1220;
            background-attachment: fixed;
            min-height: 100dvh;
        }

        .page-bg {
            position: fixed;
            inset: 0;
            background-image: url('../images/admindashboard.jpeg');
            background-size: cover;
            background-position: center;
            filter: saturate(1.05);
            z-index: -2;
        }

        .page-overlay {
            position: fixed;
            inset: 0;
            background: linear-gradient(180deg, rgba(2, 6, 23, 0.30), rgba(2, 6, 23, 0.55));
            z-index: -1;
        }

        .container {
            width: min(1200px, 92%);
            margin: 22px auto 40px;
        }

        h1 {
            text-align: center;
            color: #e2e8f0;
            margin: 10px 0 18px;
            font-size: 28px;
            letter-spacing: 0.3px;
        }

        .grid-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 18px;
            backdrop-filter: blur(8px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .stat-label {
            font-size: 13px;
            color: var(--muted);
            letter-spacing: 0.2px;
        }

        .stat-value {
            margin-top: 6px;
            font-size: 26px;
            font-weight: 800;
            color: #111827;
        }

        .panels {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 16px;
            margin-top: 20px;
        }

        .panel {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 16px;
            backdrop-filter: blur(8px);
        }

        .panel h2 {
            margin: 2px 0 12px;
            font-size: 18px;
            color: #111827;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 10px 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            color: #111827;
        }

        .table th {
            background: #f8fafc;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        .table tr:hover td {
            background: #f8fafc;
        }

        .status-pill {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .status-pledged {
            background: #fff7ed;
            color: #9a3412;
            border: 1px solid #fed7aa;
        }

        .status-completed {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #bbf7d0;
        }

        .btn-fulfill {
            padding: 6px 10px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            white-space: nowrap;
            display: inline-block;
            margin-right: 6px;
        }

        .btn-fulfill:hover {
            background: var(--primary-600);
        }

        .btn-delete {
            padding: 6px 10px;
            background: #dc2626;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            white-space: nowrap;
            display: inline-block;
        }

        .btn-delete:hover {
            background: #b91c1c;
        }

        .action-buttons {
            white-space: nowrap;
            min-width: 180px;
        }

        .table-wrap {
            max-height: 520px;
            overflow: auto;
            border-radius: 12px;
        }

        @media (max-width: 980px) {
            .grid-stats {
                grid-template-columns: 1fr 1fr;
            }

            .panels {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 540px) {
            .grid-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="page-bg"></div>
    <div class="page-overlay"></div>
    <div class="container">
        <div style="display:flex; align-items:center; justify-content: space-between; gap:12px; margin: 6px 0 18px;">
            <h1 style="margin:0;">Admin Dashboard</h1>
            <form id="searchForm" method="get" action="index.php"
                style="display:flex; gap:8px; align-items:center; background: rgba(255,255,255,0.9); border: 1px solid #e5e7eb; border-radius: 12px; padding: 6px 10px; min-width: 280px;">
                <i class="fas fa-search" style="color:#64748b;"></i>
                <input id="qInput" type="text" name="q"
                    value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>"
                    placeholder="Search user, category, status, payment ID..."
                    style="border:0; outline:0; background:transparent; width: 260px; font-size:14px; color:#111827;" />
                <?php if (isset($_GET['q']) && trim($_GET['q']) !== ''): ?>
                    <a href="index.php" title="Clear" style="color:#64748b; text-decoration:none; padding: 4px 6px;">✕</a>
                <?php endif; ?>

            </form>
        </div>

        <!-- ================== STATS CARDS ================== -->
        <div class="grid-stats">
            <div class="stat-card">
                <div class="stat-label">Total Donations</div>
                <div class="stat-value"><?= $total_donations ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Amount</div>
                <div class="stat-value"><?= $total_amount ? $total_amount : 0 ?> ₹</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Pending Donations</div>
                <div class="stat-value"><?= $pending_donations ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Completed Donations</div>
                <div class="stat-value"><?= $completed_donations ?></div>
            </div>
        </div>

        <div class="panels">
            <div class="panel">
                <h2>Donations by Category</h2>
                <canvas id="donationPieChart" height="240"></canvas>
            </div>
            <div class="panel">
                <h2>Recent Donations</h2>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Category</th>
                                <th>Amount</th>
                                <th>Quantity</th>
                                <th>Payment ID</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="rowsContainer">
                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['user_name']) ?></td>
                                    <td><?= htmlspecialchars($row['category_name']) ?></td>
                                    <td><?= $row['amount'] ?></td>
                                    <td><?= $row['quantity'] ?></td>
                                    <td><?= $row['payment_id'] ?></td>
                                    <td>
                                        <?php if ($row['status'] === 'pledged'): ?>
                                            <span class="status-pill status-pledged">Pledged</span>
                                        <?php else: ?>
                                            <span class="status-pill status-completed">Completed</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $row['created_at'] ?></td>
                                    <td class="action-buttons">
                                        <?php if ($row['status'] === 'pledged'): ?>
                                            <a href="?fulfill_id=<?= $row['id'] ?>" class="btn-fulfill">Mark Fulfilled</a>
                                            <a href="?delete_id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this donation?')">Delete</a>
                                        <?php else: ?>
                                            ✔
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>
        const ctx = document.getElementById('donationPieChart').getContext('2d');
        const dataValues = <?= json_encode($cat_counts) ?>;
        const labelsValues = <?= json_encode($categories) ?>;
        const totalSum = dataValues.reduce((a, b) => a + Number(b || 0), 0);
        const donationPieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labelsValues,
                datasets: [{
                    label: 'Donations by Category',
                    data: dataValues,
                    backgroundColor: [
                        '#ff6384', '#36a2eb', '#ffcd56', '#4bc0c0', '#9966ff', '#ff9f40'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const percentage = totalSum ? ((value / totalSum) * 100).toFixed(1) : 0;
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
        // Live search (debounced)
        (function () {
            const form = document.getElementById('searchForm');
            const input = document.getElementById('qInput');
            const rows = document.getElementById('rowsContainer');
            if (!form || !input || !rows) return;
            let t;
            const fetchRows = () => {
                const q = (input.value || '').trim();
                const params = new URLSearchParams();
                if (q) params.set('q', q);
                params.set('ajax', '1');
                fetch('index.php?' + params.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(r => r.text())
                    .then(html => {
                        rows.innerHTML = html;
                        const url = new URL(window.location.href);
                        if (q) url.searchParams.set('q', q); else url.searchParams.delete('q');
                        window.history.replaceState({}, '', url.toString());
                    })
                    .catch(() => { });
            };
            input.addEventListener('input', function () {
                clearTimeout(t);
                t = setTimeout(fetchRows, 300);
            });
            input.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); fetchRows(); }
            });
            // Clear control click (delegated) — if user clicks ✕, prevent navigation
            form.addEventListener('click', function (e) {
                const target = e.target.closest('a');
                if (target && target.getAttribute('href') === 'index.php') {
                    e.preventDefault();
                    input.value = '';
                    fetchRows();
                }
            });
        })();
    </script>

</body>

</html>