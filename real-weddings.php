<?php
    include 'admin/include/init.php';
    $blogEvent = EventWedding::getEventBlogs();
    $page_title = 'Inspiration — WMPS';
    $active = 'inspire';
    include 'include/marketing_head.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="fade-up" style="color:var(--brand-1);font-weight:600;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:10px;">Real weddings</div>
        <h1 class="fade-up fade-up-1">Inspiration from our couples.</h1>
        <p class="fade-up fade-up-2">Real ceremonies, real stories — little moments to spark ideas for your own day.</p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:1180px;">
        <?php if (empty($blogEvent)): ?>
            <div class="fade-up" style="text-align:center;padding:80px 20px;background:#fff;border:1px solid var(--border);border-radius:18px;">
                <div style="font-size:56px;color:var(--text-soft);margin-bottom:12px;"><i class="mdi mdi-heart-outline"></i></div>
                <h3>Stories coming soon</h3>
                <p style="color:var(--text-muted);">We're collecting new wedding stories — check back shortly.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-3">
                <?php foreach ($blogEvent as $i => $blog): ?>
                    <a href="wedding_details.php?id=<?= (int)$blog->id ?>"
                       class="fade-up fade-up-<?= min($i%3+1, 4) ?>"
                       style="display:block;background:#fff;border:1px solid var(--border);border-radius:16px;overflow:hidden;color:inherit;text-decoration:none;transition:transform 240ms var(--ease),box-shadow 240ms var(--ease);"
                       onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 12px 32px rgba(0,0,0,0.08)';"
                       onmouseout="this.style.transform='';this.style.boxShadow='';">
                        <img src="admin/<?= htmlspecialchars($blog->preview_image_picture()) ?>" alt="" style="width:100%;height:230px;object-fit:cover;">
                        <div style="padding:20px 22px 24px;">
                            <div style="font-weight:600;font-size:16px;margin-bottom:8px;"><?= htmlspecialchars($blog->title) ?></div>
                            <div style="color:var(--text-muted);font-size:13px;">
                                <i class="mdi mdi-ring" style="color:var(--brand-1);"></i> <?= htmlspecialchars($blog->wedding_type) ?> Wedding
                                <?php if (!empty($blog->location)): ?>
                                    · <i class="mdi mdi-map-marker" style="color:var(--brand-2);"></i> <?= htmlspecialchars($blog->location) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'include/marketing_foot.php'; ?>
