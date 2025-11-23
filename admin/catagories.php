<?php
session_start();
require '../db.php'; // this should connect to donation_db

// Handle Add Category
if (isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    if ($name != '') {
        $stmt = $mysqli->prepare("INSERT INTO categories (category_name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();
    }
    header("Location: catagories.php");
    exit();
}

// Handle Update Category
if (isset($_POST['update_category'])) {
    $id   = intval($_POST['id']);
    $name = trim($_POST['name']);
    if ($id > 0 && $name != '') {
        $stmt = $mysqli->prepare("UPDATE categories SET category_name=? WHERE id=?");
        $stmt->bind_param("si", $name, $id);
        $stmt->execute();
    }
    header("Location: catagories.php");
    exit();
}

// Handle Delete Category
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        $stmt = $mysqli->prepare("DELETE FROM categories WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    header("Location: catagories.php");
    exit();
}

// Fetch Categories
$result = $mysqli->query("SELECT * FROM categories ORDER BY id DESC");
$categories = $result->fetch_all(MYSQLI_ASSOC);
?>
<?php include __DIR__ . '/partials/navbar.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Manage Categories</title>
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
        .container {
            width: min(1000px, 92%);
            margin: 22px auto 40px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 24px;
            backdrop-filter: blur(8px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #111827;
            margin: 0 0 20px;
            font-size: 24px;
            font-weight: 700;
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
        .form-row {
            display: flex;
            gap: 12px;
            align-items: end;
        }
        .form-group {
            flex: 1;
        }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            font-size: 14px;
            background: #fff;
            transition: border-color 0.2s;
        }
        input[type="text"]:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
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
        .categories-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        .categories-table th, .categories-table td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        .categories-table th {
            background: #f8fafc;
            font-weight: 600;
            color: #374151;
            font-size: 14px;
        }
        .categories-table tr:hover td {
            background: #f8fafc;
        }
        .edit-form {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .edit-form input {
            flex: 1;
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
        }
        .btn-sm {
            padding: 8px 12px;
            font-size: 12px;
        }
        .btn-success {
            background: #10b981;
        }
        .btn-success:hover {
            background: #059669;
        }
        .btn-danger {
            background: #ef4444;
        }
        .btn-danger:hover {
            background: #dc2626;
        }
        .action-btn {
            padding: 6px 12px;
            border-radius: 8px;
            text-decoration: none;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.2s;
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
    </style>
</head>
<body>
    <div class="page-bg"></div>
    <div class="page-overlay"></div>
    <div class="container">
        <h2><i class="fas fa-tags"></i> Manage Categories</h2>
        
        <!-- Add Category Form -->
        <div class="add-form">
            <h3><i class="fas fa-plus-circle"></i> Add New Category</h3>
            <form method="post" class="form-row">
                <div class="form-group">
                    <label for="name">Category Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter category name" required>
                </div>
                <button type="submit" name="add_category" class="btn">
                    <i class="fas fa-plus"></i> Add Category
                </button>
            </form>
        </div>
        
        <!-- Category List -->
        <?php if (empty($categories)): ?>
            <div class="empty-state">
                <i class="fas fa-tags"></i>
                <h3>No categories found</h3>
                <p>Add your first category to get started.</p>
            </div>
        <?php else: ?>
            <table class="categories-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td><span style="background: #e0e7ff; color: var(--primary); padding: 4px 8px; border-radius: 6px; font-size: 12px; font-weight: 600;">#<?php echo $cat['id']; ?></span></td>
                            <td>
                                <form method="post" class="edit-form">
                                    <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                                    <input type="text" name="name" value="<?php echo htmlspecialchars($cat['category_name']); ?>" required>
                                    <button type="submit" name="update_category" class="btn btn-sm btn-success">
                                        <i class="fas fa-save"></i> Update
                                    </button>
                                </form>
                            </td>
                            <td>
                                <a href="catagories.php?delete=<?php echo $cat['id']; ?>" 
                                   onclick="return confirm('Are you sure you want to delete this category?')" 
                                   class="action-btn btn-danger">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
