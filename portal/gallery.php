<?php
require_once __DIR__ . '/include/bootstrap.php';

// Portal gallery reads from /images/gallery/ directly (simple filesystem scan).
// Falls back to admin's tblgallery if the folder is empty.
$gallery_dir = APP_ROOT . '/images/gallery';
$photos = [];
if (is_dir($gallery_dir)) {
    foreach (glob($gallery_dir . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE) as $file) {
        $photos[] = '../images/gallery/' . basename($file);
    }
    shuffle($photos);
}
if (empty($photos)) {
    try {
        $rows = app_pdo()->query("SELECT * FROM tblgallery ORDER BY id DESC LIMIT 60")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $p) {
            $img = $p['photo'] ?? $p['filename'] ?? $p['image'] ?? null;
            if ($img) { $photos[] = '../admin/upload/gallery/' . $img; }
        }
    } catch (Throwable $e) { /* empty */ }
}

$page_title = 'Gallery — Wedded';
$active = 'gallery';
include __DIR__ . '/include/header.php';
?>
<section class="section">
    <div class="container">
        <div style="text-align:center;max-width:640px;margin:0 auto 48px;">
            <div class="eyebrow fade-up" style="background:var(--rose-soft);color:var(--brand-2);display:inline-block;padding:6px 14px;border-radius:999px;font-size:12px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:16px;">Our gallery</div>
            <h1 class="fade-up fade-up-1">Moments we've made</h1>
            <p class="fade-up fade-up-2" style="color:var(--text-muted);font-size:17px;">A glimpse into the celebrations we've helped create.</p>
        </div>

        <?php if (empty($photos)): ?>
            <div class="panel fade-up" style="text-align:center;padding:64px 28px;">
                <div style="font-size:60px;margin-bottom:12px;">📷</div>
                <h3>Gallery coming soon</h3>
                <p style="color:var(--text-muted);">Check back shortly — new photos are on the way.</p>
            </div>
        <?php else: ?>
            <div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:14px;">
                <?php foreach ($photos as $i => $src): ?>
                    <div class="fade-up" style="animation-delay: <?= ($i*45) ?>ms; overflow:hidden; border-radius:16px; aspect-ratio:4/3; background:var(--surface-2); cursor:pointer; box-shadow:var(--shadow-xs); transition:all 360ms var(--ease);"
                         onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='var(--shadow)';"
                         onmouseout="this.style.transform='';this.style.boxShadow='var(--shadow-xs)';">
                        <img src="<?= htmlspecialchars($src) ?>" alt="" loading="lazy"
                             style="width:100%;height:100%;object-fit:cover;transition:transform 700ms var(--ease);"
                             onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform=''">
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/include/footer.php'; ?>
