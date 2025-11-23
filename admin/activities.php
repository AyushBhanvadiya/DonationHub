<?php
session_start();
require '../db.php';

// ================== ADD ACTIVITY ==================
if (isset($_POST['add_activity'])) {
    $activity_name = trim($_POST['activity_name']);
    $content = trim($_POST['content']);

    // Handle image upload
    $imagePath = "";
    if (!empty($_FILES["image"]["name"])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
            $imagePath = $targetFilePath;
        }
    }

    $stmt = $mysqli->prepare("INSERT INTO activities (activity_name, content, image) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $activity_name, $content, $imagePath);
    $stmt->execute();
    
    header("Location: activities.php");
    exit();
}

// ================== DELETE ACTIVITY ==================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Delete image file if exists
    $stmt = $mysqli->prepare("SELECT image FROM activities WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    if (!empty($row['image']) && file_exists($row['image'])) {
        unlink($row['image']);
    }

    $stmt = $mysqli->prepare("DELETE FROM activities WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    header("Location: activities.php");
    exit();
}

// ================== UPDATE ACTIVITY ==================
if (isset($_POST['update_activity'])) {
    $id = intval($_POST['id']);
    $activity_name = trim($_POST['activity_name']);
    $content = trim($_POST['content']);

    // Handle image update
    $imagePath = $_POST['old_image']; // keep old image
    if (!empty($_FILES["image"]["name"])) {
        $targetDir = "uploads/";
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
            // Delete old image
            if (!empty($imagePath) && file_exists($imagePath)) {
                unlink($imagePath);
            }
            $imagePath = $targetFilePath;
        }
    }

    $stmt = $mysqli->prepare("UPDATE activities SET activity_name=?, content=?, image=? WHERE id=?");
    $stmt->bind_param("sssi", $activity_name, $content, $imagePath, $id);
    $stmt->execute();
    
    header("Location: activities.php");
    exit();
}

// ================== FETCH ACTIVITIES ==================
$result = $mysqli->query("SELECT * FROM activities ORDER BY id DESC");
$activities = $result->fetch_all(MYSQLI_ASSOC);

// Get selected activity for details view
$selected_activity = null;
if (isset($_GET['view']) && is_numeric($_GET['view'])) {
    $view_id = intval($_GET['view']);
    $stmt = $mysqli->prepare("SELECT * FROM activities WHERE id=?");
    $stmt->bind_param("i", $view_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $selected_activity = $result->fetch_assoc();
}
?>
<?php include __DIR__ . '/partials/navbar.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Manage Activities</title>
    <style>
        :root {
            --primary: #4f46e5;
            --primary-600: #4338ca;
            --text: #0f172a;
            --muted: #64748b;
            --card: rgba(255,255,255,0.85);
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
            background: linear-gradient(180deg, rgba(2,6,23,0.30), rgba(2,6,23,0.55));
            z-index: -1;
        }
        .main-container {
            display: flex;
            min-height: calc(100vh - 80px);
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
            gap: 20px;
        }
        .sidebar {
            width: 300px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 20px;
            backdrop-filter: blur(8px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
            height: fit-content;
        }
        .content-area {
            flex: 1;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 24px;
            backdrop-filter: blur(8px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #111827;
            margin: 0 0 20px;
            font-size: 24px;
            font-weight: 700;
        }
        .sidebar h2 {
            color: var(--primary);
            margin: 0 0 16px;
            font-size: 18px;
            font-weight: 600;
        }
        .activity-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .activity-item {
            margin-bottom: 8px;
        }
        .activity-link {
            display: block;
            padding: 12px 16px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            text-decoration: none;
            color: #374151;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .activity-link:hover {
            background: #e0e7ff;
            border-color: var(--primary);
            color: var(--primary);
        }
        .activity-link.active {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }
        .add-form {
            background: rgba(79, 70, 229, 0.05);
            border: 1px solid rgba(79, 70, 229, 0.2);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 24px;
        }
        .add-form h3 {
            margin: 0 0 12px;
            color: var(--primary);
            font-size: 16px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
        }
        input, textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            font-size: 14px;
            background: #fff;
            transition: border-color 0.2s;
            box-sizing: border-box;
        }
        input:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        .btn {
            padding: 12px 20px;
            border: none;
            background: var(--primary);
            color: #fff;
            border-radius: 12px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn:hover {
            background: var(--primary-600);
            transform: translateY(-1px);
        }
        .btn-danger {
            background: #ef4444;
        }
        .btn-danger:hover {
            background: #dc2626;
        }
        .activity-details {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .activity-details h3 {
            margin: 0 0 12px;
            color: #111827;
            font-size: 20px;
        }
        .activity-details p {
            margin: 0 0 16px;
            color: #6b7280;
            line-height: 1.6;
        }
        .activity-details img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .edit-form {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 20px;
            margin-top: 16px;
        }
        .edit-form h4 {
            margin: 0 0 16px;
            color: var(--primary);
            font-size: 16px;
        }
        .form-row {
            display: flex;
            gap: 12px;
            align-items: end;
        }
        .form-row .form-group {
            flex: 1;
        }
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--muted);
        }
        .empty-state i {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.5;
        }
        .no-selection {
            text-align: center;
            padding: 60px 20px;
            color: var(--muted);
        }
        .no-selection i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.3;
        }
        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
                padding: 10px;
            }
            .sidebar {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="page-bg"></div>
    <div class="page-overlay"></div>
    
    <div class="main-container">
        <!-- Sidebar with Activity List -->
        <div class="sidebar">
            <h2><i class="fas fa-list"></i> Activities</h2>
            
            <!-- Add New Activity Form -->
            <div class="add-form">
                <h3><i class="fas fa-plus-circle"></i> Add New Activity</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="activity_name">Activity Name</label>
                        <input type="text" id="activity_name" name="activity_name" placeholder="Enter activity name" required>
                    </div>
                    <div class="form-group">
                        <label for="content">Description</label>
                        <textarea id="content" name="content" placeholder="Enter activity description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="image">Image (Optional)</label>
                        <input type="file" id="image" name="image" accept="image/*">
                    </div>
                    <button type="submit" name="add_activity" class="btn">
                        <i class="fas fa-plus"></i> Add Activity
                    </button>
                </form>
            </div>

            <!-- Activity List -->
            <?php if (empty($activities)): ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-plus"></i>
                    <h3>No activities yet</h3>
                    <p>Add your first activity to get started.</p>
                </div>
            <?php else: ?>
                <ul class="activity-list">
                    <?php foreach ($activities as $activity): ?>
                        <li class="activity-item">
                            <a href="?view=<?= $activity['id'] ?>" 
                               class="activity-link <?= ($selected_activity && $selected_activity['id'] == $activity['id']) ? 'active' : '' ?>">
                                <i class="fas fa-calendar-alt"></i> <?= htmlspecialchars($activity['activity_name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <h1><i class="fas fa-calendar-check"></i> Activity Management</h1>
            
            <?php if ($selected_activity): ?>
                <!-- Activity Details -->
                <div class="activity-details">
                    <h3><?= htmlspecialchars($selected_activity['activity_name']) ?></h3>
                    <p><?= nl2br(htmlspecialchars($selected_activity['content'])) ?></p>
                    <?php if (!empty($selected_activity['image'])): ?>
                        <img src="<?= htmlspecialchars($selected_activity['image']) ?>" alt="Activity Image">
                    <?php endif; ?>
                </div>

                <!-- Edit Form -->
                <div class="edit-form">
                    <h4><i class="fas fa-edit"></i> Edit Activity</h4>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $selected_activity['id'] ?>">
                        <input type="hidden" name="old_image" value="<?= htmlspecialchars($selected_activity['image']) ?>">
                        
                        <div class="form-group">
                            <label for="edit_activity_name">Activity Name</label>
                            <input type="text" id="edit_activity_name" name="activity_name" 
                                   value="<?= htmlspecialchars($selected_activity['activity_name']) ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_content">Description</label>
                            <textarea id="edit_content" name="content" required><?= htmlspecialchars($selected_activity['content']) ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_image">Update Image (Optional)</label>
                            <input type="file" id="edit_image" name="image" accept="image/*">
                            <?php if (!empty($selected_activity['image'])): ?>
                                <small style="color: #6b7280; margin-top: 4px; display: block;">
                                    Current: <?= basename($selected_activity['image']) ?>
                                </small>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <button type="submit" name="update_activity" class="btn">
                                    <i class="fas fa-save"></i> Update Activity
                                </button>
                            </div>
                            <div class="form-group">
                                <a href="?delete=<?= $selected_activity['id'] ?>" 
                                   onclick="return confirm('Are you sure you want to delete this activity?')" 
                                   class="btn btn-danger" style="text-decoration: none; display: inline-block;">
                                    <i class="fas fa-trash"></i> Delete Activity
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <!-- No Selection State -->
                <div class="no-selection">
                    <i class="fas fa-mouse-pointer"></i>
                    <h3>Select an Activity</h3>
                    <p>Choose an activity from the sidebar to view and edit its details.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>