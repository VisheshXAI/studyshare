<?php
$host = getenv('DB_HOST') ?: 'localhost';
$port = (int)(getenv('DB_PORT') ?: 3306);
$db   = getenv('DB_NAME') ?: 'studyshare';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$ssl  = getenv('DB_SSL') ?: 'false';

$conn = mysqli_init();
if (!$conn) {
    die("mysqli_init failed");
}

$conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 10);

if (strtolower($ssl) === 'true' || $ssl === '1') {
    $conn->ssl_set(NULL, NULL, NULL, NULL, NULL);
    $connected = $conn->real_connect($host, $user, $pass, $db, $port, NULL, MYSQLI_CLIENT_SSL);
} else {
    $connected = $conn->real_connect($host, $user, $pass, $db, $port);
}

if (!$connected) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");