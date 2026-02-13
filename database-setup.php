<?php
/**
 * Lead Fashion - Database Setup
 * Creates tables and inserts sample data
 */

require_once __DIR__ . '/config.php';

// Create Admin Users Table
$admin_users_sql = "
CREATE TABLE IF NOT EXISTS `admin_users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

if ($conn->query($admin_users_sql) === FALSE) {
    die('Error creating admin_users table: ' . $conn->error);
}

// Insert Sample Admin User
$admin_insert_sql = "
INSERT INTO `admin_users` (`username`, `password`, `created_at`) 
VALUES ('admin', '\$2y\$10\$5kNkrW8kJRFt8pAO0bOQPeGzUMKF74Ag0sKeTek.FWEwr6xQSTYrm', NOW())
ON DUPLICATE KEY UPDATE username=username;
";

$conn->query($admin_insert_sql);

// Create Model Applications Table
$model_applications_sql = "
CREATE TABLE IF NOT EXISTS `model_applications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,

    -- Personal Information
    `full_name` VARCHAR(100) NOT NULL,
    `dob` DATE NOT NULL,
    `age` INT NOT NULL,
    `gender` VARCHAR(20) NOT NULL,
    `nationality` VARCHAR(50) NOT NULL,
    `city` VARCHAR(50) NOT NULL,
    `country` VARCHAR(50) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `email` VARCHAR(100) NOT NULL,

    -- Physical Measurements
    `height` INT NOT NULL COMMENT 'Height in cm',
    `weight` DECIMAL(5, 2) NOT NULL COMMENT 'Weight in kg',
    `chest` INT COMMENT 'Chest measurement in cm',
    `waist` INT COMMENT 'Waist measurement in cm',
    `hips` INT COMMENT 'Hips measurement in cm',
    `shoe_size` VARCHAR(10) NOT NULL,
    `skin_tone` VARCHAR(50) NOT NULL,

    -- Experience & Details
    `category` VARCHAR(50) NOT NULL,
    `experience` VARCHAR(50) NOT NULL,
    `previous_agency` VARCHAR(100),
    `instagram_link` VARCHAR(255),
    `bio` TEXT,

    -- Photos
    `headshot` VARCHAR(255),
    `full_body` VARCHAR(255),
    `side_pose` VARCHAR(255),

    -- Status
    `status` ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
    `admin_note` TEXT,

    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX `idx_email` (`email`),
    INDEX `idx_status` (`status`),
    INDEX `idx_category` (`category`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

if ($conn->query($model_applications_sql) === FALSE) {
    die('Error creating model_applications table: ' . $conn->error);
}

// Insert Sample Model Application
$sample_insert_sql = "
INSERT INTO `model_applications`
(`full_name`, `dob`, `age`, `gender`, `nationality`, `city`, `country`, `phone`, `email`,
 `height`, `weight`, `chest`, `waist`, `hips`, `shoe_size`, `skin_tone`,
 `category`, `experience`, `previous_agency`, `instagram_link`, `bio`,
 `headshot`, `full_body`, `side_pose`, `status`, `admin_note`, `created_at`)
VALUES
('Jane Doe', '2000-05-15', 24, 'Female', 'USA', 'New York', 'USA', '+1-555-0123', 'jane.doe@email.com',
 175, 56.5, 85, 65, 90, '36', 'Fair',
 'Fashion', 'Yes', 'Elite Agency', 'https://instagram.com/janedoe', 'Experienced model looking for new opportunities',
 'headshots/sample_headshot.jpg', 'fullbody/sample_fullbody.jpg', 'sidepose/sample_sidepose.jpg',
 'Approved', 'Good potential - approved for interviews', NOW())
ON DUPLICATE KEY UPDATE email=email;
";

$conn->query($sample_insert_sql);

// Create Views
$pending_view_sql = "
CREATE OR REPLACE VIEW `pending_applications` AS
SELECT id, full_name, email, category, created_at
FROM model_applications
WHERE status = 'Pending'
ORDER BY created_at DESC;
";

$conn->query($pending_view_sql);

$approved_view_sql = "
CREATE OR REPLACE VIEW `approved_applications` AS
SELECT id, full_name, email, category, created_at
FROM model_applications
WHERE status = 'Approved'
ORDER BY created_at DESC;
";

$conn->query($approved_view_sql);

echo "Database setup completed successfully!";
?>
