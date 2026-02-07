<?php
// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Tehran');

// Database Credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'iran_shop_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// App Constants
define('APP_NAME', 'فروشگاه ایران‌کالا');
define('BASE_URL', 'http://localhost/project-web/');
define('CURRENCY_SYMBOL', 'تومان');

// Google OAuth Configuration
define('GOOGLE_CLIENT_ID', 'placeholder');
define('GOOGLE_CLIENT_SECRET', 'placeholder');
define('GOOGLE_REDIRECT_URI', BASE_URL . 'login.php');

// Start Session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
