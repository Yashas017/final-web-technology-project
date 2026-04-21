<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Kolkata');

define('APP_NAME', 'Student Marketplace');
define('BASE_URL', '/student-marketplace');

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024);

const DB_HOST = '127.0.0.1';
const DB_NAME = 'student_marketplace';
const DB_USER = 'root';
const DB_PASS = '';

