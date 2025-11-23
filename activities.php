<?php include 'partials/header.php'; ?>
<?php include 'partials/navbar.php'; ?>
<?php
// Use shared DB connection
require_once __DIR__ . '/db.php';
$result = $mysqli->query("SELECT * FROM activities ORDER BY created_at DESC");
?>

<head>
    <title>Our Activities</title>
    <style>
        @keyframes fadeInUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes slideInLeft {
            from { transform: translateX(-50px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes slideInRight {
            from { transform: translateX(50px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .floating-shapes {
            position: absolute;
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .floating-shapes:nth-child(2) {
            width: 150px;
            height: 150px;
            animation: float 8s ease-in-out infinite reverse;
            top: 20%;
            right: 10%;
        }

        .floating-shapes:nth-child(3) {
            width: 80px;
            height: 80px;
            animation: float 10s ease-in-out infinite;
            bottom: 20%;
            left: 15%;
        }

        .hero-section {
            text-align: center;
            padding: 100px 0 80px;
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            padding: 12px 24px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 30px;
            border: 1px solid rgba(255,255,255,0.3);
            animation: fadeInUp 1s ease-out;
        }

        .hero-title {
            color: white;
            font-size: 4rem;
            font-weight: 800;
            margin: 0 0 20px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            background: linear-gradient(45deg, #fff, #f0f9ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: slideInLeft 1s ease-out;
        }

        .hero-subtitle {
            color: rgba(255,255,255,0.9);
            font-size: 1.3rem;
            max-width: 600px;
            margin: 0 auto 40px;
            line-height: 1.6;
            animation: slideInRight 1s ease-out;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            padding: 20px 15px;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .card {
            background: rgba(255,255,255,0.95);
            padding: 0;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            transition: all 0.4s ease;
            overflow: hidden;
            position: relative;
            animation: fadeInUp 1s ease-out;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
        }

        .card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 35px 70px rgba(0,0,0,0.3);
        }

        .card-image-container {
            position: relative;
            overflow: hidden;
            height: 200px;
        }

        .card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .card:hover img {
            transform: scale(1.1);
        }

        .card-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(79, 70, 229, 0.8), rgba(118, 75, 162, 0.8));
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .card:hover .card-overlay {
            opacity: 1;
        }

        .overlay-content {
            text-align: center;
            color: white;
        }

        .overlay-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .card-content {
            padding: 20px;
        }

        .card h3 {
            margin: 0 0 15px 0;
            font-size: 1.6rem;
            color: #1e293b;
            font-weight: 700;
            line-height: 1.3;
        }

        .card p {
            font-size: 1rem;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .date {
            font-size: 0.9rem;
            color: #94a3b8;
            font-weight: 500;
        }

        .read-more {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .read-more:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.4);
        }

        .no-activities {
            text-align: center;
            padding: 100px 20px;
            color: white;
        }

        .no-activities-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            animation: pulse 2s ease-in-out infinite;
        }

        .no-activities h2 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .no-activities p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            padding: 15px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            display: inline-block;
            box-shadow: 0 15px 35px rgba(79, 70, 229, 0.4);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(79, 70, 229, 0.6);
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .container {
                grid-template-columns: 1fr;
                padding: 20px 15px;
            }
            
            .card-content {
                padding: 20px;
            }
        }
    </style>
</head>
<body class="home">
    <!-- Animated Background -->
    <div class="bg-animation">
        <div class="floating-shapes"></div>
        <div class="floating-shapes"></div>
        <div class="floating-shapes"></div>
    </div>

    <div class="hero-section">
        <div class="hero-badge">
            <span style="font-size: 0.9rem; font-weight: 600;">🌟 Our Impact Stories</span>
        </div>
        <h1 class="hero-title">Our Activities</h1>
        <p class="hero-subtitle">Discover the incredible work we're doing together. Every activity represents a step towards a better world, powered by your generosity and our shared commitment to making a difference.</p>
    </div>

    <div class="container">
        <?php 
        $hasActivities = false;
        $cardIndex = 0;
        while ($row = mysqli_fetch_assoc($result)) { 
            $hasActivities = true;
        ?>
            <div class="card" style="animation-delay: <?php echo ($cardIndex * 0.1); ?>s;">
                <div class="card-image-container">
                    <?php if (!empty($row['image'])) { ?>
                        <img src="<?php echo 'admin/' . $row['image']; ?>" alt="<?php echo htmlspecialchars($row['activity_name']); ?>">
                    <?php } else { ?>
                        <img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=400&h=250&fit=crop" alt="Default Activity Image">
                    <?php } ?>
                    <div class="card-overlay">
                        <div class="overlay-content">
                            <div class="overlay-icon">🌟</div>
                            <h4 style="margin: 0; font-size: 1.2rem; font-weight: 600;">View Details</h4>
                        </div>
                    </div>
                </div>
                <div class="card-content">
                    <h3><?php echo htmlspecialchars($row['activity_name']); ?></h3>
                    <p><?php echo nl2br(htmlspecialchars(substr($row['content'], 0, 150)) . (strlen($row['content']) > 150 ? '...' : '')); ?></p>
                    <div class="card-footer">
                        <div class="date">
                            📅 <?php echo date("M j, Y", strtotime($row['created_at'])); ?>
                        </div>
                        <a href="activity_detail.php?id=<?php echo $row['id']; ?>" class="read-more">Read More</a>
                    </div>
                </div>
            </div>
        <?php 
            $cardIndex++;
        } 
        
        if (!$hasActivities) { ?>
            <div class="no-activities">
                <div class="no-activities-icon">📝</div>
                <h2>No Activities Yet</h2>
                <p>We're working on amazing activities that will make a real difference. Check back soon for updates on our latest initiatives!</p>
                <a href="index.php" class="btn-primary">Back to Home</a>
            </div>
        <?php } ?>
    </div>
    <?php include 'partials/footer.php'; ?>
</body>
