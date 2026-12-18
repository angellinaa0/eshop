<?php
const CORE_DIR = 'core/';
const APP_DIR = 'app/';
const ADMIN_DIR = APP_DIR . 'admin/';

// Поддерживает запуск как из корня сайта, так и из подпапки (например, /eshop).
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$basePath = ($scriptDir === '/' || $scriptDir === '.') ? '' : rtrim($scriptDir, '/');
define('BASE_URL', $basePath);
function app_url(string $path = ''): string {
    return BASE_URL . '/' . ltrim($path, '/');
}

set_include_path(get_include_path() . PATH_SEPARATOR . CORE_DIR . PATH_SEPARATOR . APP_DIR . PATH_SEPARATOR . ADMIN_DIR);
spl_autoload_extensions('.class.php');
spl_autoload_register();

// При необходимости задайте переменные окружения ESHOP_DB_HOST/USER/PASS/NAME.
const DEFAULT_DB = ['HOST' => 'localhost', 'USER' => 'root', 'PASS' => '', 'NAME' => 'eshop'];
$dbConfig = [
    'HOST' => getenv('ESHOP_DB_HOST') ?: DEFAULT_DB['HOST'],
    'USER' => getenv('ESHOP_DB_USER') ?: DEFAULT_DB['USER'],
    'PASS' => getenv('ESHOP_DB_PASS') !== false ? getenv('ESHOP_DB_PASS') : DEFAULT_DB['PASS'],
    'NAME' => getenv('ESHOP_DB_NAME') ?: DEFAULT_DB['NAME'],
];
try {
    Eshop::init($dbConfig);
} catch (Throwable $e) {
    http_response_code(500);
    die('Ошибка подключения к MySQL. Проверьте настройки в core/init.php. Подробности: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
Basket::init();
