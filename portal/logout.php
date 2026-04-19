<?php
require_once __DIR__ . '/include/bootstrap.php';
portal_logout();
portal_flash('You have been signed out.', 'info');
header('Location: login.php');
exit;
