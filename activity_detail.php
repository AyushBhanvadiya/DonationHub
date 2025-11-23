<?php include 'partials/header.php'; ?>
<?php include 'partials/navbar.php'; ?>
<?php
require_once __DIR__ . '/db.php';
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: activities.php');
    exit;
}

$stmt = $mysqli->prepare('SELECT * FROM activities WHERE id=?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$activity = $result->fetch_assoc();
$stmt->close();

if (!$activity) {
    header('Location: activities.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($activity['activity_name']); ?> - DonationHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .activity-header {
            text-align: center;
            margin-bottom: 40px;
            color: white;
        }
        .activity-header h1 {
            font-size: 3rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .activity-header .date {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        .activity-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            margin-bottom: 30px;
        }
        .activity-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }
        .activity-content {
            padding: 40px;
        }
        .activity-content h2 {
            color: #1e293b;
            font-size: 2rem;
            margin-bottom: 20px;
            border-bottom: 3px solid #4f46e5;
            padding-bottom: 15px;
        }
        .activity-content p {
            color: #334155;
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 20px;
            white-space: pre-wrap;
        }
        .back-button {
            display: inline-block;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 20px;
        }
        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.4);
        }
        @media (max-width: 768px) {
            .activity-header h1 {
                font-size: 2rem;
            }
            .activity-content {
                padding: 20px;
            }
            .activity-image {
                height: 250px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="activity-header">
            <h1><?php echo htmlspecialchars($activity['activity_name']); ?></h1>
            <div class="date">
                📅 <?php echo date("F j, Y", strtotime($activity['created_at'])); ?>
            </div>
        </div>
        
        <div class="activity-card">
            <?php if (!empty($activity['image'])): ?>
                <img src="<?php echo 'admin/' . htmlspecialchars($activity['image']); ?>" 
                     alt="<?php echo htmlspecialchars($activity['activity_name']); ?>" 
                     class="activity-image">
            <?php else: ?>
                <img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=800&h=400&fit=crop" 
                     alt="Default Activity Image" 
                     class="activity-image">
            <?php endif; ?>
            
            <div class="activity-content">
                <h2>About This Activity</h2>
                <p><?php echo nl2br(htmlspecialchars($activity['content'])); ?></p>
                <a href="activities.php" class="back-button">
                    <i class="fas fa-arrow-left"></i> Back to Activities
                </a>
            </div>
        </div>
    </div>
    <?php include 'partials/footer.php'; ?>
</body>
</html>

