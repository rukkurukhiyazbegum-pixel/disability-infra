<?php
require_once 'config/db.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$message = '';
$error = '';

// Handle status update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $problem_id = $_POST['problem_id'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE problems SET status = ? WHERE id = ?");
    if($stmt->execute([$status, $problem_id])) {
        $message = 'Problem status updated successfully!';
    } else {
        $error = 'Failed to update status.';
    }
}

// Handle problem deletion
if(isset($_GET['delete'])) {
    $problem_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM problems WHERE id = ?");
    if($stmt->execute([$problem_id])) {
        $message = 'Problem deleted successfully!';
    } else {
        $error = 'Failed to delete problem.';
    }
}

// Fetch all problems with user details
$stmt = $pdo->query("SELECT p.*, u.name as user_name, u.email as user_email 
                     FROM problems p 
                     JOIN users u ON p.user_id = u.id 
                     ORDER BY p.created_at DESC");
$problems = $stmt->fetchAll();

// Get statistics
$stmt = $pdo->query("SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                        SUM(CASE WHEN status = 'in-progress' THEN 1 ELSE 0 END) as in_progress,
                        SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved
                     FROM problems");
$stats = $stmt->fetch();

// Get user count
$stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users WHERE role = 'user'");
$user_count = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Disability Infrastructure Reporting</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Admin Dashboard</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="admin_dashboard.php">Dashboard</a>
                <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)</a>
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
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div style="background: white; padding: 20px; border-radius: 8px; text-align: center;">
                <h3>Total Reports</h3>
                <p style="font-size: 32px; font-weight: bold;"><?php echo $stats['total']; ?></p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 8px; text-align: center;">
                <h3>Pending</h3>
                <p style="font-size: 32px; font-weight: bold; color: #f39c12;"><?php echo $stats['pending']; ?></p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 8px; text-align: center;">
                <h3>In Progress</h3>
                <p style="font-size: 32px; font-weight: bold; color: #3498db;"><?php echo $stats['in_progress']; ?></p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 8px; text-align: center;">
                <h3>Resolved</h3>
                <p style="font-size: 32px; font-weight: bold; color: #27ae60;"><?php echo $stats['resolved']; ?></p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 8px; text-align: center;">
                <h3>Total Users</h3>
                <p style="font-size: 32px; font-weight: bold;"><?php echo $user_count['total_users']; ?></p>
            </div>
        </div>
        
        <h2>All Reported Problems</h2>
        <?php if(count($problems) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Location</th>
                        <th>Reported By</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($problems as $problem): ?>
                    <tr>
                        <td><?php echo $problem['id']; ?></td>
                        <td><?php echo htmlspecialchars($problem['title']); ?></td>
                        <td><?php echo htmlspecialchars($problem['location']); ?></td>
                        <td><?php echo htmlspecialchars($problem['user_name']); ?><br><small><?php echo htmlspecialchars($problem['user_email']); ?></small></td>
                        <td>
                            <form method="POST" action="" style="margin:0; padding:0;">
                                <input type="hidden" name="problem_id" value="<?php echo $problem['id']; ?>">
                                <select name="status" onchange="this.form.submit()">
                                    <option value="pending" <?php echo $problem['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="in-progress" <?php echo $problem['status'] == 'in-progress' ? 'selected' : ''; ?>>In Progress</option>
                                    <option value="resolved" <?php echo $problem['status'] == 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>
                        <td><?php echo date('M j, Y', strtotime($problem['created_at'])); ?></td>
                        <td>
                            <a href="?delete=<?php echo $problem['id']; ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 14px;" onclick="return confirm('Delete this problem?')">Delete</a>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="7">
                            <strong>Description:</strong> <?php echo nl2br(htmlspecialchars(substr($problem['description'], 0, 200))); ?>
                            <?php if(strlen($problem['description']) > 200): ?>...<?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No problems reported yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>