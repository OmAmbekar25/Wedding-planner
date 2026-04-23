<?php
    include 'admin/include/init.php';
    $category = Category::find_all();
    $page_title = 'Pricing — WMPS';
    $active = 'pricing';
    include 'include/marketing_head.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="fade-up" style="color:var(--brand-1);font-weight:600;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:10px;">Transparent pricing</div>
        <h1 class="fade-up fade-up-1">Packages that make sense.</h1>
        <p class="fade-up fade-up-2">Every package lists exactly what's included. No surprises, no last-minute "extras."</p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:1180px;">
        <div class="grid grid-3">
            <?php foreach ($category as $i => $cat):
                $features = Features::find_by_feature_all($cat->id);
            ?>
                <div class="fade-up fade-up-<?= min($i+1,4) ?>" style="background:#fff;border:1px solid var(--border);border-radius:18px;overflow:hidden;display:flex;flex-direction:column;transition:transform 240ms var(--ease),box-shadow 240ms var(--ease);"
                     onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 14px 40px rgba(0,0,0,0.08)';"
                     onmouseout="this.style.transform='';this.style.boxShadow='';">
                    <img src="admin/<?= htmlspecialchars($cat->preview_image_picture()) ?>" alt="" style="width:100%;height:200px;object-fit:cover;">
                    <div style="padding:26px;display:flex;flex-direction:column;flex:1;">
                        <h3 style="margin:0 0 6px;font-size:20px;text-transform:capitalize;"><?= htmlspecialchars($cat->wedding_type) ?> Wedding</h3>
                        <div style="color:var(--text-muted);font-size:13px;margin-bottom:18px;">Everything included to make your day seamless.</div>
                        <ul style="list-style:none;padding:0;margin:0 0 20px;flex:1;">
                            <?php foreach ($features as $f): ?>
                                <li style="font-size:13.5px;color:var(--text);padding:6px 0 6px 26px;position:relative;">
                                    <span style="position:absolute;left:0;color:#10b981;font-weight:700;">✓</span>
                                    <?= htmlspecialchars($f->title) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div style="border-top:1px dashed var(--border);padding-top:16px;">
                            <div style="font-size:28px;font-weight:700;background:linear-gradient(135deg,#6366f1,#ec4899);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">
                                $<?= number_format($cat->price) ?>
                            </div>
                            <div style="font-size:12px;color:var(--text-muted);">per package</div>
                        </div>
                        <a href="package_detail.php?id=<?= (int)$cat->id ?>" class="btn btn-primary" style="margin-top:16px;">View details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" style="background:var(--surface-2);">
    <div class="container" style="max-width:820px;text-align:center;">
        <h2 class="fade-up" style="font-family:'Playfair Display',serif;font-size:36px;margin:0 0 14px;">Need a custom package?</h2>
        <p class="fade-up fade-up-1" style="color:var(--text-muted);margin-bottom:26px;">Tell us what you have in mind — we'll build something around your vision and budget.</p>
        <div class="fade-up fade-up-2" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a href="contact.php" class="btn btn-primary"><i class="mdi mdi-email-outline"></i> Talk to a planner</a>
            <a href="portal/login.php" class="btn btn-outline">Sign in to plan</a>
        </div>
    </div>
</section>

<?php include 'include/marketing_foot.php'; ?>
