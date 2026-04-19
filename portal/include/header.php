<?php
// Portal header — expects $page_title (string) and optional $active (nav key)
$active = $active ?? '';
$self = basename($_SERVER['PHP_SELF']);
$user_name = $_SESSION['portal_name'] ?? $_SESSION['portal_email'] ?? null;
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page_title ?? 'Wedding Planner') ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link href="https://cdn.materialdesignicons.com/5.4.55/css/materialdesignicons.min.css" rel="stylesheet">
<link href="assets/portal.css" rel="stylesheet">
</head>
<body>
<nav class="portal-nav">
    <div class="inner">
        <a href="<?= portal_is_logged_in() ? 'dashboard.php' : 'index.php' ?>" class="brand">
            <span class="brand-mark">W</span>
            <span>Wedded</span>
        </a>
        <div class="nav-links">
            <?php if (portal_is_logged_in()): ?>
                <a href="dashboard.php" class="<?= $active === 'dashboard' ? 'active' : '' ?>">Home</a>
                <a href="venues.php"    class="<?= $active === 'venues'    ? 'active' : '' ?>">Venues</a>
                <a href="gallery.php"   class="<?= $active === 'gallery'   ? 'active' : '' ?>">Gallery</a>
                <a href="my_bookings.php" class="<?= $active === 'bookings' ? 'active' : '' ?>">My Bookings</a>
                <a href="logout.php" title="<?= htmlspecialchars($user_name ?? '') ?>"><i class="mdi mdi-logout"></i> Logout</a>
            <?php else: ?>
                <a href="index.php"   class="<?= $active === 'home'    ? 'active' : '' ?>">Home</a>
                <a href="venues.php"  class="<?= $active === 'venues'  ? 'active' : '' ?>">Venues</a>
                <a href="gallery.php" class="<?= $active === 'gallery' ? 'active' : '' ?>">Gallery</a>
                <a href="login.php">Sign in</a>
                <a href="signup.php" class="nav-cta">Get Started</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
