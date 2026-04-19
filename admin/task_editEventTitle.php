<?php
require_once __DIR__ . '/include/config.php';
require_once __DIR__ . '/include/pdo.php';
session_start();
if (!isset($_SESSION['id'])) { header('Location: ../'); exit; }

$bdd = app_pdo();
$id  = (int)($_POST['id'] ?? 0);

if ($id > 0) {
    if (isset($_POST['delete'])) {
        $bdd->prepare("DELETE FROM events WHERE id = :id")->execute([':id' => $id]);
    } elseif (isset($_POST['title'], $_POST['color'])) {
        $bdd->prepare(
            "UPDATE events SET title = :title, location = :location, color = :color WHERE id = :id"
        )->execute([
            ':title'    => $_POST['title'],
            ':location' => $_POST['location'] ?? '',
            ':color'    => $_POST['color'],
            ':id'       => $id,
        ]);
    }
}
header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'task_all_calendar.php'));
exit;
