<?php
include '../includes/db.php';
include '../includes/auth.php';

checkAdminLogin();

$id = (int)$_GET['id'];
$app = $conn->query("SELECT * FROM model_applications WHERE id = $id")->fetch_assoc();

if (!$app) {
    die('Application not found');
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $conn->real_escape_string($_POST['status']);
    $admin_note = $conn->real_escape_string($_POST['admin_note']);
    
    $conn->query("UPDATE model_applications SET status = '$status', admin_note = '$admin_note' WHERE id = $id");
    
    // Set success notification in session and redirect to applications page
    $_SESSION['notification'] = [
        'type' => 'success',
        'message' => 'Application status updated successfully!'
    ];
    
    header('Location: applications.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Application - Lead Fashion</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-header">
        <h1>View Application</h1>
        <div>
            <a href="applications.php" class="btn btn-secondary">Back</a>
            <a href="dashboard.php" class="btn btn-primary">Dashboard</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>

    <?php if (isset($_SESSION['notification'])): ?>
        <div class="notification notification-<?php echo $_SESSION['notification']['type']; ?>">
            <?php echo $_SESSION['notification']['message']; ?>
        </div>
        <?php unset($_SESSION['notification']); ?>
    <?php endif; ?>

    <div class="container admin-container">
        <div class="application-view">
            <div class="info-section">
                <h3>Personal Information</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Full Name:</label>
                        <p><?php echo htmlspecialchars($app['full_name']); ?></p>
                    </div>
                    <div class="info-item">
                        <label>Date of Birth:</label>
                        <p><?php echo $app['dob']; ?> (Age: <?php echo $app['age']; ?>)</p>
                    </div>
                    <div class="info-item">
                        <label>Gender:</label>
                        <p><?php echo $app['gender']; ?></p>
                    </div>
                    <div class="info-item">
                        <label>Nationality:</label>
                        <p><?php echo htmlspecialchars($app['nationality']); ?></p>
                    </div>
                    <div class="info-item">
                        <label>City:</label>
                        <p><?php echo htmlspecialchars($app['city']); ?></p>
                    </div>
                    <div class="info-item">
                        <label>Phone:</label>
                        <p><?php echo htmlspecialchars($app['phone']); ?></p>
                    </div>
                    <div class="info-item">
                        <label>Email:</label>
                        <p><?php echo htmlspecialchars($app['email']); ?></p>
                    </div>
                </div>
            </div>

            <div class="info-section">
                <h3>Physical Measurements</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Height:</label>
                        <p><?php echo $app['height']; ?> cm</p>
                    </div>
                    <div class="info-item">
                        <label>Weight:</label>
                        <p><?php echo $app['weight']; ?> kg</p>
                    </div>
                    <div class="info-item">
                        <label>Chest:</label>
                        <p><?php echo $app['chest']; ?> cm</p>
                    </div>
                    <div class="info-item">
                        <label>Waist:</label>
                        <p><?php echo $app['waist']; ?> cm</p>
                    </div>
                    <div class="info-item">
                        <label>Hips:</label>
                        <p><?php echo $app['hips']; ?> cm</p>
                    </div>
                    <div class="info-item">
                        <label>Shoe Size:</label>
                        <p><?php echo htmlspecialchars($app['shoe_size']); ?></p>
                    </div>
                    <div class="info-item">
                        <label>Skin Tone:</label>
                        <p><?php echo htmlspecialchars($app['skin_tone']); ?></p>
                    </div>
                </div>
            </div>

            <div class="info-section">
                <h3>Experience & Details</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Category:</label>
                        <p><?php echo htmlspecialchars($app['category']); ?></p>
                    </div>
                    <div class="info-item">
                        <label>Experience Level:</label>
                        <p><?php echo htmlspecialchars($app['experience']); ?></p>
                    </div>
                    <div class="info-item">
                        <label>Previous Agency:</label>
                        <p><?php echo htmlspecialchars($app['previous_agency'] ?? 'N/A'); ?></p>
                    </div>
                    <div class="info-item">
                        <label>Instagram:</label>
                        <p><a href="<?php echo htmlspecialchars($app['instagram_link']); ?>" target="_blank"><?php echo htmlspecialchars($app['instagram_link'] ?? 'N/A'); ?></a></p>
                    </div>
                </div>
                <div class="info-item full">
                    <label>Bio:</label>
                    <p><?php echo nl2br(htmlspecialchars($app['bio'] ?? '')); ?></p>
                </div>
            </div>

            <div class="info-section">
                <h3>Photos</h3>
                <div class="photos-grid">
                    <div class="photo-item">
                        <h4>Headshot</h4>
                        <?php if ($app['headshot']): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($app['headshot']); ?>" alt="Headshot">
                        <?php else: ?>
                            <p>No photo uploaded</p>
                        <?php endif; ?>
                    </div>
                    <div class="photo-item">
                        <h4>Full Body</h4>
                        <?php if ($app['full_body']): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($app['full_body']); ?>" alt="Full Body">
                        <?php else: ?>
                            <p>No photo uploaded</p>
                        <?php endif; ?>
                    </div>
                    <div class="photo-item">
                        <h4>Side Pose</h4>
                        <?php if ($app['side_pose']): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($app['side_pose']); ?>" alt="Side Pose">
                        <?php else: ?>
                            <p>No photo uploaded</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="info-section">
                <h3>Admin Decision</h3>
                <form method="POST">
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="Pending" <?php echo $app['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="Approved" <?php echo $app['status'] === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                            <option value="Rejected" <?php echo $app['status'] === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="admin_note">Admin Note</label>
                        <textarea id="admin_note" name="admin_note" rows="5"><?php echo htmlspecialchars($app['admin_note'] ?? ''); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Application</button>
                </form>
            </div>
        </div>
    </div>
    <script src="../assets/js/script.js"></script>
</body>
</html>
