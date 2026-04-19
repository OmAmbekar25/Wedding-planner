<?php
require_once __DIR__ . '/include/config.php';
require_once __DIR__ . '/include/pdo.php';
session_start();
if (!isset($_SESSION['id'])) { header('Location: ../'); exit; }

$bdd = app_pdo();
if (isset($_POST['title'], $_POST['start'], $_POST['end'], $_POST['color'])) {
    $stmt = $bdd->prepare(
        "INSERT INTO events (title, start, location, end, color, booking_id)
         VALUES (:title, :start, :location, :end, :color, :booking_id)"
    );
    $stmt->execute([
        ':title'      => $_POST['title'],
        ':start'      => $_POST['start'],
        ':location'   => $_POST['location'] ?? '',
        ':end'        => $_POST['end'],
        ':color'      => $_POST['color'],
        ':booking_id' => (int)($_POST['booking_id'] ?? 0),
    ]);
}
header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'task_all_calendar.php'));
exit;
