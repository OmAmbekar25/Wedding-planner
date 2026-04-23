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
<style>
    .back-btn {
        position:fixed; top:84px; left:20px; z-index:90;
        display:inline-flex; align-items:center; gap:6px;
        padding:8px 14px; border-radius:999px;
        background:#fff; color:var(--text); text-decoration:none;
        border:1px solid var(--border); box-shadow:0 4px 14px rgba(0,0,0,0.06);
        font-size:13px; font-weight:500;
        transition:all 200ms var(--ease);
    }
    .back-btn:hover { transform:translateX(-2px); color:var(--brand-1); box-shadow:0 6px 18px rgba(99,102,241,0.15); }
    .back-btn i { font-size:18px; }
</style>
</head>
<body>

<?php if (!in_array($active, ['dashboard','home'], true)):
    // Smart parent: bookings views → my_bookings; default → dashboard
    $back_to = 'dashboard.php';
    if (in_array($self, ['wedding_details_form.php'], true))      $back_to = 'my_bookings.php';
    if (in_array($self, ['venue.php','book.php'], true))          $back_to = 'venues.php';
    if (!portal_is_logged_in()) $back_to = '../index.php';
?>
    <a href="<?= $back_to ?>" class="back-btn">
        <i class="mdi mdi-arrow-left"></i> Back
    </a>
<?php endif; ?>

<nav class="portal-nav">
    <div class="inner">
        <a href="<?= portal_is_logged_in() ? 'dashboard.php' : 'index.php' ?>" class="brand">
            <span class="brand-mark">W</span>
            <span>WMPS</span>
        </a>
        <div class="nav-links">
            <?php if (portal_is_logged_in()): ?>
                <a href="dashboard.php" class="<?= $active === 'dashboard' ? 'active' : '' ?>">Home</a>
                <a href="venues.php"    class="<?= $active === 'venues'    ? 'active' : '' ?>">Venues</a>
                <a href="gallery.php"   class="<?= $active === 'gallery'   ? 'active' : '' ?>">Gallery</a>
                <a href="my_bookings.php" class="<?= $active === 'bookings' ? 'active' : '' ?>">My Bookings</a>
                <a href="../index.php" title="Main site"><i class="mdi mdi-home-variant-outline"></i> Main site</a>
                <a href="logout.php" title="<?= htmlspecialchars($user_name ?? '') ?>"><i class="mdi mdi-logout"></i> Logout</a>
            <?php else: ?>
                <a href="index.php"   class="<?= $active === 'home'    ? 'active' : '' ?>">Home</a>
                <a href="venues.php"  class="<?= $active === 'venues'  ? 'active' : '' ?>">Venues</a>
                <a href="gallery.php" class="<?= $active === 'gallery' ? 'active' : '' ?>">Gallery</a>
                <a href="../index.php"><i class="mdi mdi-home-variant-outline"></i> Main site</a>
                <a href="login.php">Sign in</a>
                <a href="signup.php" class="nav-cta">Get Started</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
