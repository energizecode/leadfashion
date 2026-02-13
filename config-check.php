<?php
/**
 * Lead Fashion - Configuration Validator
 * Run this to verify your setup is correct
 */

// Check if running directly
$isDirect = basename($_SERVER['SCRIPT_FILENAME']) === 'config-check.php';

if ($isDirect) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Lead Fashion - Configuration Check</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                max-width: 900px;
                margin: 30px auto;
                padding: 20px;
                background-color: #f5f5f5;
            }
            .container {
                background: white;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            }
            h1 {
                color: #FF1493;
                text-align: center;
            }
            .check-group {
                margin: 25px 0;
                padding: 15px;
                background: #f9f9f9;
                border-radius: 5px;
                border-left: 4px solid #00CED1;
            }
            .check-item {
                display: flex;
                align-items: center;
                padding: 10px 0;
                border-bottom: 1px solid #eee;
            }
            .check-item:last-child {
                border-bottom: none;
            }
            .status-icon {
                font-size: 1.5rem;
                margin-right: 15px;
                width: 30px;
            }
            .status-pass {
                color: #28a745;
            }
            .status-fail {
                color: #dc3545;
            }
            .status-warning {
                color: #ffc107;
            }
            .status-text {
                flex: 1;
            }
            .status-value {
                font-family: monospace;
                font-size: 0.9rem;
                color: #666;
                max-width: 300px;
                text-align: right;
            }
            .summary {
                margin-top: 30px;
                padding: 20px;
                border-radius: 5px;
                font-weight: bold;
            }
            .summary-pass {
                background-color: #d4edda;
                color: #155724;
                border: 1px solid #c3e6cb;
            }
            .summary-fail {
                background-color: #f8d7da;
                color: #721c24;
                border: 1px solid #f5c6cb;
            }
            .recommendation {
                margin-top: 20px;
                padding: 15px;
                background-color: #fff3cd;
                border-left: 4px solid #ffc107;
                border-radius: 4px;
                color: #856404;
            }
            code {
                background-color: #f0f0f0;
                padding: 2px 6px;
                border-radius: 3px;
                font-family: monospace;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>⚙️ Lead Fashion Configuration Check</h1>
            <p style="text-align: center; color: #666;">
                Verifying your setup is correct for development/production
            </p>

            <?php
            $checks = [];
            $issues = [];

            // Check 1: .env file exists
            $envExists = file_exists(__DIR__ . '/.env');
            $checks[] = [
                'name' => '.env File',
                'status' => $envExists ? 'pass' : 'fail',
                'value' => $envExists ? 'Found' : 'Not Found',
                'description' => 'Environment configuration file'
            ];
            if (!$envExists) {
                $issues[] = 'Create .env file from .env.example: <code>cp .env.example .env</code>';
            }


            // Check 3: database-setup.php exists
            $setupExists = file_exists(__DIR__ . '/database-setup.php');
            $checks[] = [
                'name' => 'database-setup.php',
                'status' => $setupExists ? 'pass' : 'fail',
                'value' => $setupExists ? 'Found' : 'Not Found',
                'description' => 'Database initialization script'
            ];

            // Check 4: includes/db.php exists
            $dbFileExists = file_exists(__DIR__ . '/includes/db.php');
            $checks[] = [
                'name' => 'includes/db.php',
                'status' => $dbFileExists ? 'pass' : 'fail',
                'value' => $dbFileExists ? 'Found' : 'Not Found',
                'description' => 'Database connection module'
            ];

            // Check 5: Upload directories exist
            $uploadDirs = [
                'uploads' => __DIR__ . '/uploads',
                'uploads/headshots' => __DIR__ . '/uploads/headshots',
                'uploads/fullbody' => __DIR__ . '/uploads/fullbody',
                'uploads/sidepose' => __DIR__ . '/uploads/sidepose'
            ];

            foreach ($uploadDirs as $name => $path) {
                $exists = is_dir($path);
                $writable = $exists && is_writable($path);
                $checks[] = [
                    'name' => $name . ' Directory',
                    'status' => $writable ? 'pass' : ($exists ? 'warning' : 'fail'),
                    'value' => $exists ? ($writable ? 'Writable' : 'Not Writable') : 'Not Found',
                    'description' => 'Upload directory'
                ];
                if (!$writable && $exists) {
                    $issues[] = 'Make writable: <code>chmod 755 ' . $path . '</code>';
                }
            }

            // Check 6: PHP version
            $phpVersion = phpversion();
            $phpOk = version_compare($phpVersion, '7.4.0', '>=');
            $checks[] = [
                'name' => 'PHP Version',
                'status' => $phpOk ? 'pass' : 'fail',
                'value' => $phpVersion,
                'description' => 'Required: 7.4.0 or higher'
            ];
            if (!$phpOk) {
                $issues[] = 'Update PHP to version 7.4.0 or higher (current: ' . $phpVersion . ')';
            }

            // Check 7: MySQLi extension
            $mysqlOk = extension_loaded('mysqli');
            $checks[] = [
                'name' => 'MySQLi Extension',
                'status' => $mysqlOk ? 'pass' : 'fail',
                'value' => $mysqlOk ? 'Loaded' : 'Not Loaded',
                'description' => 'MySQL database driver'
            ];
            if (!$mysqlOk) {
                $issues[] = 'Enable MySQLi extension in php.ini';
            }

            // Check 8: Session support
            $sessionOk = ini_get('session.save_handler') !== 'user';
            $checks[] = [
                'name' => 'Session Support',
                'status' => $sessionOk ? 'pass' : 'warning',
                'value' => $sessionOk ? 'Enabled' : 'Custom Handler',
                'description' => 'PHP sessions for admin login'
            ];

            // Try to load .env and check database
            if ($envExists) {
                $dbConnectOk = false;
                $dbHost = $dbUser = $dbPass = $dbName = null;

                // Load .env
                $envLines = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                foreach ($envLines as $line) {
                    if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
                        [$key, $value] = explode('=', $line, 2);
                        $key = trim($key);
                        $value = trim($value);
                        if ($key === 'DB_HOST') $dbHost = $value;
                        if ($key === 'DB_USER') $dbUser = $value;
                        if ($key === 'DB_PASS') $dbPass = $value;
                        if ($key === 'DB_NAME') $dbName = $value;
                    }
                }

                // Check 9: Database connection
                if ($dbHost && $dbUser && $dbName) {
                    $conn = @new mysqli($dbHost, $dbUser, $dbPass);
                    $dbConnectOk = ($conn && !$conn->connect_error);
                    
                    $checks[] = [
                        'name' => 'Database Connection',
                        'status' => $dbConnectOk ? 'pass' : 'fail',
                        'value' => $dbConnectOk ? 'Connected' : $conn->connect_error,
                        'description' => 'MySQL database server'
                    ];

                    // Check 10: Database exists
                    if ($dbConnectOk) {
                        $dbExists = $conn->select_db($dbName);
                        $checks[] = [
                            'name' => 'Database Exists',
                            'status' => $dbExists ? 'pass' : 'warning',
                            'value' => $dbExists ? $dbName : 'Not Found',
                            'description' => 'MySQL database'
                        ];

                        if ($dbExists) {
                            // Check 11: Tables exist
                            $tableResult = $conn->query("SHOW TABLES");
                            $tableCount = $tableResult ? $tableResult->num_rows : 0;
                            $checks[] = [
                                'name' => 'Database Tables',
                                'status' => $tableCount > 0 ? 'pass' : 'warning',
                                'value' => $tableCount . ' tables',
                                'description' => 'Required tables exist'
                            ];

                            if ($tableCount === 0) {
                                $issues[] = 'Run database setup: <code>php database-setup.php</code> or visit <code>database-setup.php</code> in browser';
                            }
                        }
                        $conn->close();
                    } else {
                        $issues[] = 'Check database credentials in .env file';
                    }
                } else {
                    $issues[] = 'Check database configuration in .env file';
                }
            }

            // Display checks
            ?>
            <div class="check-group">
                <strong style="font-size: 1.1rem; color: #333;">Environment & Files</strong>
                <?php
                foreach (array_slice($checks, 0, 5) as $check) {
                    $icon = $check['status'] === 'pass' ? '✓' : 
                           ($check['status'] === 'fail' ? '✗' : '⚠');
                    $class = 'status-' . $check['status'];
                    ?>
                    <div class="check-item">
                        <span class="status-icon <?php echo $class; ?>"><?php echo $icon; ?></span>
                        <span class="status-text">
                            <strong><?php echo $check['name']; ?></strong>
                            <div style="font-size: 0.9rem; color: #999;"><?php echo $check['description']; ?></div>
                        </span>
                        <span class="status-value"><?php echo htmlspecialchars($check['value']); ?></span>
                    </div>
                    <?php
                }
                ?>
            </div>

            <div class="check-group">
                <strong style="font-size: 1.1rem; color: #333;">System Requirements</strong>
                <?php
                foreach (array_slice($checks, 5, 3) as $check) {
                    $icon = $check['status'] === 'pass' ? '✓' : 
                           ($check['status'] === 'fail' ? '✗' : '⚠');
                    $class = 'status-' . $check['status'];
                    ?>
                    <div class="check-item">
                        <span class="status-icon <?php echo $class; ?>"><?php echo $icon; ?></span>
                        <span class="status-text">
                            <strong><?php echo $check['name']; ?></strong>
                            <div style="font-size: 0.9rem; color: #999;"><?php echo $check['description']; ?></div>
                        </span>
                        <span class="status-value"><?php echo htmlspecialchars($check['value']); ?></span>
                    </div>
                    <?php
                }
                ?>
            </div>

            <div class="check-group">
                <strong style="font-size: 1.1rem; color: #333;">Database</strong>
                <?php
                foreach (array_slice($checks, 8) as $check) {
                    $icon = $check['status'] === 'pass' ? '✓' : 
                           ($check['status'] === 'fail' ? '✗' : '⚠');
                    $class = 'status-' . $check['status'];
                    ?>
                    <div class="check-item">
                        <span class="status-icon <?php echo $class; ?>"><?php echo $icon; ?></span>
                        <span class="status-text">
                            <strong><?php echo $check['name']; ?></strong>
                            <div style="font-size: 0.9rem; color: #999;"><?php echo $check['description']; ?></div>
                        </span>
                        <span class="status-value"><?php echo htmlspecialchars($check['value']); ?></span>
                    </div>
                    <?php
                }
                ?>
            </div>

            <?php
            $failCount = count(array_filter($checks, fn($c) => $c['status'] === 'fail'));
            $warningCount = count(array_filter($checks, fn($c) => $c['status'] === 'warning'));
            
            if ($failCount === 0 && $warningCount === 0) {
                ?>
                <div class="summary summary-pass">
                    ✓ All checks passed! Your installation is ready to use.
                </div>
                <?php
            } else {
                ?>
                <div class="summary summary-fail">
                    ✗ <?php echo $failCount . ' critical issue(s)'; ?><?php echo $warningCount > 0 ? ' and ' . $warningCount . ' warning(s)' : ''; ?> found.
                </div>
                <?php
            }
            ?>

            <?php if (!empty($issues)): ?>
            <div class="recommendation">
                <strong>🔧 Recommended Actions:</strong>
                <ol style="margin: 10px 0 0 0; padding-left: 20px;">
                    <?php foreach ($issues as $issue): ?>
                    <li><?php echo $issue; ?></li>
                    <?php endforeach; ?>
                </ol>
            </div>
            <?php endif; ?>

            <div style="margin-top: 30px; text-align: center; color: #999; font-size: 0.9rem;">
                Last check: <?php echo date('Y-m-d H:i:s'); ?>
            </div>
        </div>
    </body>
    </html>
    <?php
}
?>
