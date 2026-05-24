<?php
// 支持 Docker 环境变量，也支持默认值用于直接运行
$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_USER = getenv('DB_USER') ?: 'range_user';
$DB_PASS = getenv('DB_PASS') ?: 'range_pass';
$DB_NAME = getenv('DB_NAME') ?: 'range_db';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) die("DB Error: " . $conn->connect_error);
$conn->set_charset('utf8mb4');

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}
function is_logged_in() {
    return isset($_SESSION['user_id']);
}
