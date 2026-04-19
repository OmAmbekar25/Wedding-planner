<?php
require_once __DIR__ . '/include/config.php';
require_once __DIR__ . '/include/pdo.php';
session_start();
if (!isset($_SESSION['id'])) { http_response_code(403); echo 'FORBIDDEN'; exit; }

$bdd = app_pdo();
if (isset($_POST['Event'][0], $_POST['Event'][1], $_POST['Event'][2])) {
    $ok = $bdd->prepare("UPDATE events SET start = :start, end = :end WHERE id = :id")
        ->execute([
            ':id'    => (int)$_POST['Event'][0],
            ':start' => $_POST['Event'][1],
            ':end'   => $_POST['Event'][2],
        ]);
    echo $ok ? 'OK' : 'ERR';
    exit;
}
header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'task_all_calendar.php'));
