<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Định nghĩa lại đường dẫn chuẩn xác dựa trên vị trí tuyệt đối của file index.php
define('ROOT_DIR', dirname(__DIR__)); // Trỏ ra thư mục gốc dự án
define('APP_DIR', ROOT_DIR . DIRECTORY_SEPARATOR . 'app');
define('CORE_DIR', ROOT_DIR . DIRECTORY_SEPARATOR . 'core');

// Nạp file cấu hình
if (file_exists(APP_DIR . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'config.php')) {
    require_once APP_DIR . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'config.php';
}

// Nạp các file core hệ thống
require_once CORE_DIR . DIRECTORY_SEPARATOR . 'Database.php';
require_once CORE_DIR . DIRECTORY_SEPARATOR . 'Controller.php';
require_once CORE_DIR . DIRECTORY_SEPARATOR . 'App.php';

$app = new App();
