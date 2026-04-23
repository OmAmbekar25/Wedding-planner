<?php
    include 'admin/include/init.php';
    $gallery = Gallery::find_all();
    $page_title = 'Gallery — WMPS';
    $active = 'gallery';
    include 'include/marketing_head.php';
?>

<link rel="stylesheet" href="lightbox/css/lightbox.css">

<section class="page-hero">
    <div class="container">
        <div class="fade-up" style="color:var(--brand-1);font-weight:600;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:10px;">Real moments</div>
        <h1 class="fade-up fade-up-1">Gallery</h1>
        <p class="fade-up fade-up-2">A little window into the weddings we've had the privilege to plan.</p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:1180px;">
        <?php if (empty($gallery)): ?>
            <div class="fade-up" style="text-align:center;padding:80px 20px;background:#fff;border:1px solid var(--border);border-radius:18px;">
                <div style="font-size:56px;color:var(--text-soft);margin-bottom:12px;"><i class="mdi mdi-image-off-outline"></i></div>
                <h3>Gallery coming soon</h3>
                <p style="color:var(--text-muted);">We're curating photos from recent celebrations.</p>
            </div>
        <?php else: ?>
            <div style="column-count:3;column-gap:18px;">
                <?php foreach ($gallery as $i => $g): ?>
                    <a href="admin/<?= htmlspecialchars($g->picture_path()) ?>"
                       data-lightbox="wmps-gallery"
                       data-title="<?= htmlspecialchars($g->title ?? '') ?>"
                       class="fade-up fade-up-<?= min($i%4+1, 4) ?>"
                       style="display:block;margin:0 0 18px;break-inside:avoid;border-radius:16px;overflow:hidden;box-shadow:0 6px 20px rgba(0,0,0,0.06);transition:transform 240ms var(--ease), box-shadow 240ms var(--ease);"
                       onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 12px 30px rgba(0,0,0,0.12)';"
                       onmouseout="this.style.transform='';this.style.boxShadow='0 6px 20px rgba(0,0,0,0.06)';">
                        <img src="admin/<?= htmlspecialchars($g->picture_path()) ?>" alt="" style="width:100%;display:block;">
                    </a>
                <?php endforeach; ?>
            </div>
            <style>
                @media (max-width: 960px) { .container > div[style*="column-count"] { column-count:2 !important; } }
                @media (max-width: 600px) { .container > div[style*="column-count"] { column-count:1 !important; } }
            </style>
        <?php endif; ?>
    </div>
</section>

<section class="section" style="background:var(--surface-2);">
    <div class="container" style="max-width:820px;text-align:center;">
        <h2 class="fade-up" style="font-family:'Playfair Display',serif;font-size:36px;margin:0 0 14px;">Like what you see?</h2>
        <p class="fade-up fade-up-1" style="color:var(--text-muted);margin-bottom:26px;">Sign in to explore venues, check real-time availability, and reserve your date.</p>
        <div class="fade-up fade-up-2" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a href="portal/login.php" class="btn btn-primary"><i class="mdi mdi-login"></i> Sign in to plan</a>
            <a href="contact.php" class="btn btn-outline">Talk to a planner</a>
        </div>
    </div>
</section>

<script src="lightbox/js/jquery-1.11.0.min.js"></script>
<script src="lightbox/js/lightbox.min.js"></script>

<?php include 'include/marketing_foot.php'; ?>
