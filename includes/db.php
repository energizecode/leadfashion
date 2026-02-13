<?php
/**
 * Database Connection Module
 * Loads configuration from database-setup.php
 */

// Include database setup and configuration
if (!file_exists(__DIR__ . '/../database-setup.php')) {
    die('Error: database-setup.php not found. Please run setup first.');
}

require_once __DIR__ . '/../config.php';

// Verify connection is established
if (!isset($conn) || $conn === null) {
    die('Database connection failed. Please check your .env configuration.');
}

// Verify database is selected
if (!$conn->select_db(DB_NAME)) {
    die('Error selecting database: ' . $conn->error);
}

/**
 * Execute query with error handling
 * @param string $query - SQL query
 * @param array $params - Optional parameters for prepared statements
 * @return mysqli_result|bool
 */
function executeQuery($query, $params = []) {
    global $conn;

    if (empty($params)) {
        $result = $conn->query($query);
        if ($result === FALSE) {
            if (APP_DEBUG) {
                die('Query Error: ' . $conn->error . '<br>Query: ' . $query);
            }
            return false;
        }
        return $result;
    }

    $stmt = $conn->prepare($query);
    if ($stmt === FALSE) {
        if (APP_DEBUG) {
            die('Prepare Error: ' . $conn->error . '<br>Query: ' . $query);
        }
        return false;
    }

    $stmt->bind_param(str_repeat('s', count($params)), ...$params);
    if (!$stmt->execute()) {
        if (APP_DEBUG) {
            die('Execute Error: ' . $stmt->error);
        }
        return false;
    }

    return $stmt->get_result();
}

/**
 * Escape string for safe SQL usage
 * @param string $string
 * @return string
 */
function escape($string) {
    global $conn;
    return $conn->real_escape_string($string);
}
?>
