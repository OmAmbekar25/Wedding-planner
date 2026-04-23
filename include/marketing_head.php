<?php
/**
 * Shared chrome for marketing pages (index/about/contact/gallery/pricing/real-weddings).
 * Expects optional $page_title before include.
 */
$page_title = $page_title ?? 'WMPS — Wedding Management and Planning System';
$active     = $active ?? '';
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page_title) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link href="https://cdn.materialdesignicons.com/5.4.55/css/materialdesignicons.min.css" rel="stylesheet">
<link href="portal/assets/portal.css" rel="stylesheet">
<style>
    body { padding-top:70px; background:#fff; }
    .marketing-nav {
        position:fixed; top:0; left:0; right:0; z-index:100;
        background:rgba(255,255,255,0.92); backdrop-filter:blur(10px);
        border-bottom:1px solid var(--border); padding:16px 0;
    }
    .marketing-nav .inner {
        max-width:1180px; margin:0 auto; padding:0 20px;
        display:flex; align-items:center; justify-content:space-between; gap:18px; flex-wrap:wrap;
    }
    .marketing-nav .brand { display:flex; align-items:center; gap:10px; font-weight:700; font-size:18px; color:var(--text); text-decoration:none; }
    .marketing-nav .brand-mark {
        width:34px; height:34px; border-radius:10px;
        background:linear-gradient(135deg,#6366f1,#ec4899); color:#fff;
        display:grid; place-items:center; font-family:'Playfair Display', serif; font-weight:700;
    }
    .marketing-nav .nav-links { display:flex; gap:18px; align-items:center; flex-wrap:wrap; }
    .marketing-nav .nav-links a {
        color:var(--text-muted); font-size:14px; font-weight:500; text-decoration:none;
        transition:color 200ms;
    }
    .marketing-nav .nav-links a:hover, .marketing-nav .nav-links a.active { color:var(--brand-1); }
    .marketing-nav .nav-cta {
        background:linear-gradient(135deg,#6366f1,#ec4899); color:#fff !important;
        padding:8px 18px; border-radius:10px; font-weight:600 !important;
    }
    .marketing-nav .nav-cta:hover { transform:translateY(-1px); box-shadow:0 6px 18px rgba(99,102,241,0.3); }

    .page-hero {
        padding:80px 20px 60px; text-align:center;
        background:linear-gradient(135deg,#faf8ff 0%, #fef5f8 100%);
        border-bottom:1px solid var(--border);
    }
    .page-hero h1 { font-family:'Playfair Display', serif; font-size:48px; margin:0 0 10px; }
    .page-hero p  { color:var(--text-muted); font-size:16px; max-width:620px; margin:0 auto; }

    .m-footer {
        padding:40px 20px; text-align:center; color:var(--text-muted);
        font-size:13px; border-top:1px solid var(--border); margin-top:80px;
    }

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

<?php if (($active ?? '') !== 'home'): ?>
    <a href="index.php" class="back-btn">
        <i class="mdi mdi-arrow-left"></i> Back to home
    </a>
<?php endif; ?>

<nav class="marketing-nav">
    <div class="inner">
        <a href="index.php" class="brand">
            <span class="brand-mark">W</span>
            <span>WMPS</span>
        </a>
        <div class="nav-links">
            <a href="index.php"         class="<?= $active === 'home'      ? 'active' : '' ?>">Home</a>
            <a href="pricing.php"       class="<?= $active === 'pricing'   ? 'active' : '' ?>">Pricing</a>
            <a href="real-weddings.php" class="<?= $active === 'inspire'   ? 'active' : '' ?>">Inspiration</a>
            <a href="gallery.php"       class="<?= $active === 'gallery'   ? 'active' : '' ?>">Gallery</a>
            <a href="about.php"         class="<?= $active === 'about'     ? 'active' : '' ?>">About</a>
            <a href="contact.php"       class="<?= $active === 'contact'   ? 'active' : '' ?>">Contact</a>
            <a href="portal/login.php">Sign in</a>
            <a href="admin/login.php" class="nav-cta"><i class="mdi mdi-shield-account"></i> Admin</a>
        </div>
    </div>
</nav>
