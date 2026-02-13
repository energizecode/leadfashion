<?php
include '../includes/db.php';
include '../includes/auth.php';

checkAdminLogin();

// Get statistics
$total_apps = $conn->query("SELECT COUNT(*) as count FROM model_applications")->fetch_assoc()['count'];
$pending_apps = $conn->query("SELECT COUNT(*) as count FROM model_applications WHERE status = 'Pending'")->fetch_assoc()['count'];
$approved_apps = $conn->query("SELECT COUNT(*) as count FROM model_applications WHERE status = 'Approved'")->fetch_assoc()['count'];
$rejected_apps = $conn->query("SELECT COUNT(*) as count FROM model_applications WHERE status = 'Rejected'")->fetch_assoc()['count'];

// Get recent applications
$recent = $conn->query("SELECT id, full_name, email, category, status, created_at FROM model_applications ORDER BY created_at DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Lead Fashion</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-header">
        <h1 style="margin-left: 20px">L-F Admin Dashboard</h1>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <div class="container admin-container">
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Applications</h3>
                <p class="stat-number"><?php echo $total_apps; ?></p>
            </div>
            <div class="stat-card pending">
                <h3>Pending</h3>
                <p class="stat-number"><?php echo $pending_apps; ?></p>
            </div>
            <div class="stat-card approved">
                <h3>Approved</h3>
                <p class="stat-number"><?php echo $approved_apps; ?></p>
            </div>
            <div class="stat-card rejected">
                <h3>Rejected</h3>
                <p class="stat-number"><?php echo $rejected_apps; ?></p>
            </div>
        </div>

        <section class="applications-section">
            <h2>Recent Applications</h2>
            <a href="applications.php" class="btn btn-secondary">View All Applications</a>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $recent->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['category']); ?></td>
                        <td><span class="status status-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                        <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                        <td><a href="view_application.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">View</a></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </div>
    <script src="../assets/js/script.js"></script>
</body>
</html>
