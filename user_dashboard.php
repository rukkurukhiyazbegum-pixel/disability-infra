<?php
require_once 'config/db.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if user has 'user' role
if($_SESSION['role'] != 'user') {
    header("Location: admin_dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Handle problem submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_problem'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $location = trim($_POST['location']);
    
    if(empty($title) || empty($description) || empty($location)) {
        $error = 'Please fill all fields';
    } else {
        $stmt = $pdo->prepare("INSERT INTO problems (user_id, title, description, location) VALUES (?, ?, ?, ?)");
        if($stmt->execute([$user_id, $title, $description, $location])) {
            $message = 'Problem reported successfully!';
        } else {
            $error = 'Failed to report problem. Please try again.';
        }
    }
}

// Handle problem deletion
if(isset($_GET['delete'])) {
    $problem_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM problems WHERE id = ? AND user_id = ?");
    if($stmt->execute([$problem_id, $user_id])) {
        $message = 'Problem deleted successfully!';
    } else {
        $error = 'Failed to delete problem.';
    }
}

// Fetch user's problems
$stmt = $pdo->prepare("SELECT * FROM problems WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$problems = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Disability Infrastructure Reporting</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="user_dashboard.php">My Dashboard</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <?php if($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div style="background: #e8f4fd; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
            <h2>Report New Infrastructure Problem</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="title">Problem Title:</label>
                    <input type="text" id="title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="location">Location (address/landmark):</label>
                    <input type="text" id="location" name="location" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea id="description" name="description" required placeholder="Describe the issue (e.g., broken ramp, missing tactile paving, inaccessible crossing, etc.)"></textarea>
                </div>
                
                <button type="submit" name="submit_problem" class="btn">Submit Report</button>
            </form>
        </div>
        
        <h2>My Reported Problems</h2>
        <?php if(count($problems) > 0): ?>
            <?php foreach($problems as $problem): ?>
                <div class="problem-card">
                    <h4><?php echo htmlspecialchars($problem['title']); ?></h4>
                    <p><strong>Location:</strong> <?php echo htmlspecialchars($problem['location']); ?></p>
                    <p><strong>Status:</strong> 
                        <span class="problem-status status-<?php echo $problem['status']; ?>">
                            <?php echo ucfirst($problem['status']); ?>
                        </span>
                    </p>
                    <p><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($problem['description'])); ?></p>
                    <p><small>Reported on: <?php echo date('F j, Y', strtotime($problem['created_at'])); ?></small></p>
                    <a href="?delete=<?php echo $problem['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this problem?')">Delete</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>You haven't reported any problems yet. Use the form above to report an issue.</p>
        <?php endif; ?>
    </div>
</body>
</html>