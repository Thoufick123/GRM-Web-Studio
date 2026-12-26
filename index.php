<?php
/**
 * Front Controller
 * All requests are routed through this file via .htaccess
 */

// Strict error reporting in development
error_reporting(E_ALL);

// Load Composer autoloader
require_once __DIR__ . '/vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
$dotenv->required([
    'APP_ENV',
    'APP_URL',
    'MONGODB_URI',
    'MONGODB_DATABASE',
    'CLOUDINARY_CLOUD_NAME',
    'CLOUDINARY_API_KEY',
    'CLOUDINARY_API_SECRET'
]);

// Set default timezone
$timezone = $_ENV['APP_TIMEZONE'] ?? 'Asia/Kolkata';
date_default_timezone_set($timezone);

// Set error display based on environment
if ($_ENV['APP_ENV'] === 'production') {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    $logDir = __DIR__ . '/storage/logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    ini_set('error_log', $logDir . '/php_errors.log');
} else {
    ini_set('display_errors', '1');
}

// Bootstrap and run the application
use App\Core\App;

$app = new App();
$app->run();
