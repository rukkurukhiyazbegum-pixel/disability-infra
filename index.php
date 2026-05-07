<?php
require_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disability Infrastructure Reporting System</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Accessible Infrastructure Reporting System</h1>
            <nav>
                <a href="index.php">Home</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <a href="admin_dashboard.php">Admin Dashboard</a>
                    <?php else: ?>
                        <a href="user_dashboard.php">My Dashboard</a>
                    <?php endif; ?>
                    <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="signup.php">Sign Up</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <div class="container">
        <h2>Report Infrastructure Issues Affecting Persons with Disabilities</h2>
        <p>Help make our city accessible for everyone. Report broken ramps, missing tactile pavings, inaccessible crossings, and more.</p>
        
        <?php
        // Fetch recent problems
        $stmt = $pdo->query("SELECT p.*, u.name as reporter_name 
                            FROM problems p 
                            JOIN users u ON p.user_id = u.id 
                            ORDER BY p.created_at DESC 
                            LIMIT 10");
        $problems = $stmt->fetchAll();
        ?>
        
        <h3>Recent Infrastructure Problems</h3>
        <?php if(count($problems) > 0): ?>
            <?php foreach($problems as $problem): ?>
                <div class="problem-card">
                    <h4><?php echo htmlspecialchars($problem['title']); ?></h4>
                    <p><strong>Location:</strong> <?php echo htmlspecialchars($problem['location']); ?></p>
                    <p><strong>Reported by:</strong> <?php echo htmlspecialchars($problem['reporter_name']); ?></p>
                    <p><strong>Status:</strong> 
                        <span class="problem-status status-<?php echo $problem['status']; ?>">
                            <?php echo ucfirst($problem['status']); ?>
                        </span>
                    </p>
                    <p><?php echo nl2br(htmlspecialchars(substr($problem['description'], 0, 200))); ?>...</p>
                    <small>Reported on: <?php echo date('F j, Y', strtotime($problem['created_at'])); ?></small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No problems reported yet. Be the first to report!</p>
        <?php endif; ?>
        
        <div style="margin-top: 30px; padding: 20px; background: #e8f4fd; border-radius: 8px;">
            <h3>Why Report?</h3>
            <p>Your reports help authorities identify and fix accessibility issues, making public spaces safe and usable for persons with disabilities, elderly, and everyone in the community.</p>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="signup.php" class="btn">Join as a Reporter</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>