<?php
/**
 * Lead Fashion - Configuration File
 * Loads environment variables and defines constants
 */

// Load environment variables
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $envLines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($envLines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            if (!getenv($key)) {
                putenv("$key=$value");
            }
        }
    }
}

// Database Configuration from Environment Variables
define('DB_HOST', getenv('DB_ENV') === 'production' ? getenv('DB_HOST_PROD') : getenv('DB_HOST'));
define('DB_PORT', getenv('DB_PORT') ?: 3306);
define('DB_USER', getenv('DB_ENV') === 'production' ? getenv('DB_USER_PROD') : getenv('DB_USER'));
define('DB_PASS', getenv('DB_ENV') === 'production' ? getenv('DB_PASS_PROD') : getenv('DB_PASS'));
define('DB_NAME', getenv('DB_ENV') === 'production' ? getenv('DB_NAME_PROD') : getenv('DB_NAME'));

// Application Configuration
define('APP_ENV', getenv('APP_ENV') ?: 'development');
define('APP_DEBUG', getenv('APP_DEBUG') === 'true' ? true : false);
define('APP_NAME', getenv('APP_NAME') ?: 'Lead Fashion');
define('APP_URL', getenv('APP_URL') ?: 'http://localhost/lead-fashion');

// Upload Configuration
define('UPLOAD_DIR', getenv('UPLOAD_DIR') ?: 'uploads');
define('MAX_FILE_SIZE', (int)getenv('MAX_FILE_SIZE') ?: 5242880); // 5MB
define('ALLOWED_IMAGE_TYPES', explode(',', getenv('ALLOWED_IMAGE_TYPES') ?: 'jpg,jpeg,png,gif'));

// Security Configuration
define('SESSION_TIMEOUT', (int)getenv('SESSION_TIMEOUT') ?: 3600);
define('PASSWORD_MIN_LENGTH', (int)getenv('PASSWORD_MIN_LENGTH') ?: 8);

// Initialize Database Connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>