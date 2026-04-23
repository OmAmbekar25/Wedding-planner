<?php
require_once __DIR__ . '/include/config.php';
require_once __DIR__ . '/include/pdo.php';
session_start();
if (!isset($_SESSION['id'])) { http_response_code(403); exit; }

if (!isset($_POST['id'])) { exit; }

$stmt = app_pdo()->prepare(
    "SELECT title, description FROM tbl_features WHERE category_id = :id"
);
$stmt->execute([':id' => (int)$_POST['id']]);
$rows = $stmt->fetchAll();

$output  = '<div class="table-responsive"><table class="table table-bordered">';
$output .= '<tr><th width="30%"><label>Title</label></th><th width="70%">Description</th></tr>';

if ($rows) {
    foreach ($rows as $row) {
        $output .= '<tr>'
                 . '<td width="30%"><label>' . htmlspecialchars($row['title']) . '</label></td>'
                 . '<td width="70%">' . htmlspecialchars($row['description']) . '</td>'
                 . '</tr>';
    }
} else {
    $output .= '<tr><td colspan="2" align="center">No Feature Yet!</td></tr>';
}
$output .= '</table></div>';
echo $output;
