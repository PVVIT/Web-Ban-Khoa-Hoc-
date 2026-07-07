<?php
if (!defined('ROOT_DIR')) {
    define('ROOT_DIR', dirname(dirname(__DIR__)));
}
if (!defined('APP_DIR')) {
    define('APP_DIR', ROOT_DIR . DIRECTORY_SEPARATOR . 'app');
}
if (!defined('PUBLIC_DIR')) {
    define('PUBLIC_DIR', ROOT_DIR . DIRECTORY_SEPARATOR . 'public');
}
// -------------------------------------

define("DB_HOST", 'localhost');
define("DB_NAME", 'buy_courses');
define("DB_USER", 'root');
define("DB_PASS", '');

// Định nghĩa BASE_URL
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
define('BASE_URL', $protocol . '://' . $host);
