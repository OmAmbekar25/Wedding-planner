<?php
require_once __DIR__ . '/config.php';

function app_pdo() {
    static $pdo = null;
    if ($pdo) return $pdo;
    $host_port = explode(':', DB_HOST);
    $host = $host_port[0];
    $port = isset($host_port[1]) ? (int)$host_port[1] : 3306;
    $dsn = "mysql:host={$host};port={$port};dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $pdo;
}
