<?php

$filename = __DIR__ . DIRECTORY_SEPARATOR . 'public' . $_SERVER['REQUEST_URI'];

// Nếu là file tĩnh (css, js, hình ảnh) thực sự tồn tại trong public, cho phép tải file đó
if (is_file($filename)) {
    return false;
}

// Entry-point thực tế của app nằm trong public/index.php
require_once __DIR__ . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'index.php';
