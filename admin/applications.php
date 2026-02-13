<?php
include '../includes/db.php';
include '../includes/auth.php';

checkAdminLogin();

// Get filter
$status_filter = $_GET['status'] ?? '';
$category_filter = $_GET['category'] ?? '';

$query = "SELECT id, full_name, email, category, status, created_at FROM model_applications WHERE 1=1";
$params = [];
$types = '';

if ($status_filter) {
    $query .= " AND status = ?";
    $params[] = $status_filter;
    $types .= 's';
}

if ($category_filter) {
    $query .= " AND category = ?";
    $params[] = $category_filter;
    $types .= 's';
}

$query .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($query);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$applications = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Applications - Lead Fashion</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-header">
        <h1>All Applications</h1>
        <div>
            <a href="dashboard.php" class="btn btn-secondary">Back</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>

    <?php if (isset($_SESSION['notification'])): ?>
        <div class="notification notification-<?php echo $_SESSION['notification']['type']; ?>">
            <div class="notification-content">
                <span class="notification-icon">
                    <?php if ($_SESSION['notification']['type'] === 'success'): ?>✓<?php endif; ?>
                </span>
                <span class="notification-message"><?php echo $_SESSION['notification']['message']; ?></span>
            </div>
        </div>
        <?php unset($_SESSION['notification']); ?>
    <?php endif; ?>

    <div class="container admin-container">
        <div class="filter-section">
            <form method="GET" class="filter-form">
                <select name="status" class="filter-select">
                    <option value="">All Status</option>
                    <option value="Pending" <?php echo $status_filter === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="Approved" <?php echo $status_filter === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                    <option value="Rejected" <?php echo $status_filter === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                </select>
                <select name="category" class="filter-select">
                    <option value="">All Categories</option>
                    <option value="Fashion" <?php echo $category_filter === 'Fashion' ? 'selected' : ''; ?>>Fashion</option>
                    <option value="Runway" <?php echo $category_filter === 'Runway' ? 'selected' : ''; ?>>Runway</option>
                    <option value="Commercial" <?php echo $category_filter === 'Commercial' ? 'selected' : ''; ?>>Commercial</option>
                    <option value="Fitness" <?php echo $category_filter === 'Fitness' ? 'selected' : ''; ?>>Fitness</option>
                    <option value="Editorial" <?php echo $category_filter === 'Editorial' ? 'selected' : ''; ?>>Editorial</option>
                </select>
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="applications.php" class="btn btn-secondary">Reset</a>
            </form>
        </div>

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
                <?php while ($row = $applications->fetch_assoc()): ?>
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
    </div>
    <script src="../assets/js/script.js"></script>
</body>
</html>
