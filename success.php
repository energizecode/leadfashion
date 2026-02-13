<?php
session_start();
$page_title = 'Application Submitted - Lead Fashion';
include 'includes/header.php';

$application_id = $_SESSION['application_id'] ?? null;
unset($_SESSION['application_id']);
?>

<main class="container">
    <div class="success-container">
        <div class="success-message">
            <div class="success-icon">✓</div>
            <h2>Application Submitted Successfully!</h2>
            <p>Thank you for your application. Our team will review your submission and contact you soon.</p>
            <?php if ($application_id): ?>
                <p><strong>Your Application Reference ID: <?php echo htmlspecialchars($application_id); ?></strong></p>
            <?php endif; ?>
            <a href="index.php" class="btn btn-primary">Back to Home</a>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
