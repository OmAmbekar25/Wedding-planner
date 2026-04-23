<?php
require_once __DIR__ . '/include/bootstrap.php';
portal_logout();
header('Location: ../index.php');
exit;
