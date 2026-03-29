<?php

// Carga opcional de configuración local no versionada.
$localConfig = __DIR__ . DIRECTORY_SEPARATOR . 'app_config.local.php';
if (file_exists($localConfig)) {
    require_once $localConfig;
}

if (!defined('DB_HOST')) {
    define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
}

if (!defined('DB_USER')) {
    define('DB_USER', getenv('DB_USER') ?: 'root');
}

if (!defined('DB_PASS')) {
    define('DB_PASS', getenv('DB_PASS') ?: '');
}

if (!defined('DB_NAME')) {
    define('DB_NAME', getenv('DB_NAME') ?: 'royalwaterdb');
}

if (!defined('PROJECT_ROOT')) {
    define('PROJECT_ROOT', dirname(__DIR__));
}

if (!defined('BACKUP_DIR')) {
    define('BACKUP_DIR', PROJECT_ROOT . DIRECTORY_SEPARATOR . 'respaldo');
}

if (!defined('MYSQLDUMP_BIN')) {
    define('MYSQLDUMP_BIN', 'mysqldump');
}

if (!defined('MYSQL_BIN')) {
    define('MYSQL_BIN', 'mysql');
}

if (!defined('BASE_URL')) {
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
    define('BASE_URL', 'http://' . $host . '/');
}

if (!defined('SMTP_HOST')) {
    define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp.gmail.com');
}

if (!defined('SMTP_PORT')) {
    define('SMTP_PORT', (int) (getenv('SMTP_PORT') ?: 587));
}

if (!defined('SMTP_SECURE')) {
    define('SMTP_SECURE', getenv('SMTP_SECURE') ?: 'tls');
}

if (!defined('SMTP_AUTH')) {
    define('SMTP_AUTH', getenv('SMTP_AUTH') !== '0');
}

if (!defined('SMTP_USER')) {
    define('SMTP_USER', getenv('SMTP_USER') ?: '');
}

if (!defined('SMTP_PASS')) {
    define('SMTP_PASS', getenv('SMTP_PASS') ?: '');
}

if (!defined('SMTP_FROM_EMAIL')) {
    define('SMTP_FROM_EMAIL', getenv('SMTP_FROM_EMAIL') ?: 'no-reply@example.com');
}

if (!defined('SMTP_FROM_NAME')) {
    define('SMTP_FROM_NAME', getenv('SMTP_FROM_NAME') ?: 'Royal Water');
}

if (!defined('SMTP_TO_EMAIL')) {
    define('SMTP_TO_EMAIL', getenv('SMTP_TO_EMAIL') ?: '');
}
