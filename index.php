<?php include 'admin/include/init.php'; ?>
<?php
    $category   = Category::find_all();
    $blogEvent  = EventWedding::getEventBlogs();

    try {
        $venues = app_pdo()->query(
            "SELECT id, name, tagline, image, capacity, price_per_day
             FROM tblvenues WHERE status = 'active' ORDER BY id ASC LIMIT 3"
        )->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) { $venues = []; }
?>
<?php $page_title = 'WMPS — Wedding Management and Planning System'; $active = 'home'; include 'include/marketing_head.php'; ?>
<style>
    .hero-marketing {
        position:relative; padding:120px 20px 100px; text-align:center; overflow:hidden;
        background: linear-gradient(135deg, #faf8ff 0%, #fef5f8 100%);
    }
    .hero-marketing::before {
        content:''; position:absolute; top:-120px; right:-120px; width:400px; height:400px;
        border-radius:50%; background:radial-gradient(circle, rgba(236,72,153,0.18), transparent 70%);
    }
    .hero-marketing::after {
        content:''; position:absolute; bottom:-100px; left:-100px; width:360px; height:360px;
        border-radius:50%; background:radial-gradient(circle, rgba(99,102,241,0.16), transparent 70%);
    }
    .hero-marketing .container { position:relative; z-index:1; }
    .hero-marketing .eyebrow {
        display:inline-block; padding:6px 14px; border-radius:999px;
        background:rgba(99,102,241,0.1); color:var(--brand-1);
        font-size:12px; font-weight:600; letter-spacing:1.5px; text-transform:uppercase;
        margin-bottom:18px;
    }
    .hero-marketing h1 {
        font-family:'Playfair Display', serif; font-size:64px; line-height:1.1;
        margin:0 0 22px; color:var(--text);
    }
    .hero-marketing h1 .grad {
        background:linear-gradient(135deg,#6366f1,#ec4899); -webkit-background-clip:text;
        -webkit-text-fill-color:transparent; background-clip:text;
    }
    .hero-marketing p.lede {
        font-size:18px; color:var(--text-muted); max-width:640px; margin:0 auto 34px;
    }
    .hero-cta { display:flex; gap:14px; justify-content:center; flex-wrap:wrap; }
    @media (max-width:720px) { .hero-marketing h1 { font-size:40px; } }

    .stats-row {
        display:grid; grid-template-columns:repeat(4, 1fr); gap:18px;
        max-width:900px; margin:60px auto 0;
    }
    .stat-pill {
        background:#fff; padding:22px 18px; border-radius:16px; text-align:center;
        box-shadow:0 4px 20px rgba(0,0,0,0.04); border:1px solid var(--border);
    }
    .stat-pill .n {
        font-family:'Playfair Display', serif; font-size:32px; font-weight:700;
        background:linear-gradient(135deg,#6366f1,#ec4899); -webkit-background-clip:text;
        -webkit-text-fill-color:transparent; background-clip:text;
    }
    .stat-pill .l { font-size:12px; color:var(--text-muted); text-transform:uppercase; letter-spacing:1.2px; margin-top:4px; }
    @media (max-width:720px) { .stats-row { grid-template-columns:repeat(2, 1fr); } }

    .section-title { text-align:center; max-width:600px; margin:0 auto 48px; }
    .section-title h2 { font-family:'Playfair Display', serif; font-size:40px; margin:0 0 10px; }
    .section-title p  { color:var(--text-muted); font-size:15px; }

    .package-card {
        background:#fff; border:1px solid var(--border); border-radius:18px; overflow:hidden;
        transition:transform 240ms var(--ease), box-shadow 240ms var(--ease);
        display:flex; flex-direction:column;
    }
    .package-card:hover { transform:translateY(-6px); box-shadow:0 14px 40px rgba(0,0,0,0.08); }
    .package-card .pkg-img { width:100%; height:180px; object-fit:cover; }
    .package-card .pkg-body { padding:22px; flex:1; display:flex; flex-direction:column; }
    .package-card h3 { margin:0 0 10px; font-size:18px; text-transform:capitalize; }
    .package-card .feat-list { list-style:none; padding:0; margin:12px 0 16px; flex:1; }
    .package-card .feat-list li {
        font-size:13px; color:var(--text-muted); padding:5px 0 5px 22px; position:relative;
    }
    .package-card .feat-list li::before {
        content:'✓'; position:absolute; left:0; color:#10b981; font-weight:700;
    }
    .package-card .price {
        font-size:22px; font-weight:700; color:var(--text);
        border-top:1px dashed var(--border); padding-top:14px; margin-top:auto;
    }
    .package-card .price small { font-size:12px; color:var(--text-muted); font-weight:500; }

    .how-step {
        background:#fff; padding:30px 24px; border-radius:18px; border:1px solid var(--border);
        text-align:center; transition:all 240ms var(--ease);
    }
    .how-step:hover { transform:translateY(-4px); box-shadow:0 10px 30px rgba(0,0,0,0.06); }
    .how-step .n {
        width:52px; height:52px; border-radius:50%; margin:0 auto 16px;
        background:linear-gradient(135deg,#6366f1,#ec4899); color:#fff;
        display:grid; place-items:center; font-size:20px; font-weight:700;
        font-family:'Playfair Display', serif;
    }
    .how-step h3 { font-size:18px; margin:0 0 8px; }
    .how-step p  { color:var(--text-muted); font-size:14px; margin:0; line-height:1.6; }

    .inspire-card {
        background:#fff; border:1px solid var(--border); border-radius:16px; overflow:hidden;
        transition:transform 240ms var(--ease), box-shadow 240ms var(--ease);
        display:block; color:inherit;
    }
    .inspire-card:hover { transform:translateY(-5px); box-shadow:0 12px 32px rgba(0,0,0,0.08); text-decoration:none; color:inherit; }
    .inspire-card img { width:100%; height:210px; object-fit:cover; }
    .inspire-card .body { padding:18px 20px 22px; }
    .inspire-card .title { font-weight:600; font-size:15px; margin:0 0 6px; }
    .inspire-card .meta  { color:var(--text-muted); font-size:12.5px; }

    .cta-band {
        padding:70px 20px; text-align:center;
        background:linear-gradient(135deg,#6366f1,#ec4899); color:#fff;
        border-radius:28px; margin:80px auto; max-width:1080px; box-shadow:0 20px 50px rgba(99,102,241,0.25);
    }
    .cta-band h2 { font-family:'Playfair Display', serif; font-size:36px; margin:0 0 14px; }
    .cta-band p  { font-size:17px; opacity:0.95; max-width:540px; margin:0 auto 28px; }
    .cta-band .btn { background:#fff; color:var(--brand-1); font-weight:600; padding:12px 28px; }
    .cta-band .btn:hover { transform:translateY(-2px); box-shadow:0 10px 28px rgba(0,0,0,0.18); }

</style>

<section class="hero-marketing">
    <div class="container">
        <div class="eyebrow fade-up">Wedding Management and Planning System</div>
        <h1 class="fade-up fade-up-1">
            The day you've pictured,<br>
            <span class="grad">planned without the chaos.</span>
        </h1>
        <p class="lede fade-up fade-up-2">
            WMPS brings every moving piece of your wedding — venues, vendors, guests, budget, timeline —
            into one calm place so you can enjoy the journey to "I do".
        </p>
        <div class="hero-cta fade-up fade-up-3">
            <a href="portal/login.php" class="btn btn-primary"><i class="mdi mdi-login"></i> Sign in to plan</a>
            <a href="#packages" class="btn btn-outline">Explore packages</a>
        </div>

        <div class="stats-row fade-up fade-up-4">
            <div class="stat-pill"><div class="n">500+</div><div class="l">Weddings planned</div></div>
            <div class="stat-pill"><div class="n">24h</div><div class="l">Avg response</div></div>
            <div class="stat-pill"><div class="n">98%</div><div class="l">Couple rating</div></div>
            <div class="stat-pill"><div class="n">50+</div><div class="l">Partner venues</div></div>
        </div>
    </div>
</section>

<section class="section" id="how">
    <div class="container">
        <div class="section-title">
            <h2 class="fade-up">How it works</h2>
            <p class="fade-up fade-up-1">Three calm steps from "yes" to "I do".</p>
        </div>
        <div class="grid grid-3">
            <div class="how-step fade-up fade-up-1">
                <div class="n">1</div>
                <h3>Discover &amp; pick</h3>
                <p>Browse curated venues and wedding packages with photos, capacities, and transparent pricing — no surprises.</p>
            </div>
            <div class="how-step fade-up fade-up-2">
                <div class="n">2</div>
                <h3>Request your date</h3>
                <p>See real-time venue availability, reserve a date, and one click sends your details to our planners.</p>
            </div>
            <div class="how-step fade-up fade-up-3">
                <div class="n">3</div>
                <h3>We take it from here</h3>
                <p>Confirmed in 24 hours. From that moment, your planner manages vendors, timelines, guest lists, and budgets.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" id="packages" style="background:var(--surface-2);">
    <div class="container">
        <div class="section-title">
            <h2 class="fade-up">Wedding packages</h2>
            <p class="fade-up fade-up-1">Pick a curated package or we'll build one around your vision.</p>
        </div>
        <div class="grid grid-3">
            <?php foreach ($category as $i => $cat): ?>
                <?php $features = Features::find_by_feature_all($cat->id); ?>
                <div class="package-card fade-up fade-up-<?= min($i+1, 4) ?>">
                    <img class="pkg-img" src="admin/<?= htmlspecialchars($cat->preview_image_picture()) ?>" alt="<?= htmlspecialchars($cat->wedding_type) ?>">
                    <div class="pkg-body">
                        <h3><?= htmlspecialchars($cat->wedding_type) ?> Wedding</h3>
                        <ul class="feat-list">
                            <?php foreach ($features as $f): ?>
                                <li><?= htmlspecialchars($f->title) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="price">
                            $<?= number_format($cat->price) ?> <small>/ package</small>
                        </div>
                        <a href="package_detail.php?id=<?= (int)$cat->id ?>" class="btn btn-primary" style="margin-top:14px;">View details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if (!empty($venues)): ?>
<section class="section">
    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:32px;flex-wrap:wrap;gap:14px;">
            <div>
                <h2 class="fade-up" style="font-family:'Playfair Display',serif;font-size:36px;margin:0 0 6px;">Featured venues</h2>
                <p style="color:var(--text-muted);margin:0;">Places our couples fall in love with.</p>
            </div>
            <a href="portal/venues.php" class="btn btn-outline">See all venues →</a>
        </div>
        <div class="grid grid-3">
            <?php foreach ($venues as $i => $v):
                $img = !empty($v['image']) ? 'images/venues/' . htmlspecialchars($v['image'])
                     : 'https://placehold.co/600x360/e0e7ff/6366f1?text=' . urlencode($v['name']);
            ?>
                <a href="portal/venue.php?id=<?= (int)$v['id'] ?>" class="inspire-card fade-up fade-up-<?= min($i+1, 4) ?>">
                    <img src="<?= $img ?>" alt="<?= htmlspecialchars($v['name']) ?>">
                    <div class="body">
                        <div class="title"><?= htmlspecialchars($v['name']) ?></div>
                        <div class="meta"><?= htmlspecialchars($v['tagline']) ?></div>
                        <div class="meta" style="margin-top:8px;">
                            <i class="mdi mdi-account-multiple"></i> up to <?= (int)$v['capacity'] ?> guests
                            · <i class="mdi mdi-currency-inr"></i> <?= number_format((float)$v['price_per_day']) ?>/day
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section" id="inspiration" style="background:var(--surface-2);">
    <div class="container">
        <div class="section-title">
            <h2 class="fade-up">The latest inspiration</h2>
            <p class="fade-up fade-up-1">Real weddings, ideas, and stories to inspire your big day.</p>
        </div>
        <div class="grid grid-3">
            <?php foreach (array_slice($blogEvent, 0, 6) as $i => $blog): ?>
                <a href="wedding_details.php?id=<?= (int)$blog->id ?>" class="inspire-card fade-up fade-up-<?= min($i%3+1, 4) ?>">
                    <img src="admin/<?= htmlspecialchars($blog->preview_image_picture()) ?>" alt="<?= htmlspecialchars($blog->title) ?>">
                    <div class="body">
                        <div class="title"><?= htmlspecialchars($blog->title) ?></div>
                        <div class="meta">
                            <i class="mdi mdi-ring"></i> <?= htmlspecialchars($blog->wedding_type) ?> Wedding
                            <?php if (!empty($blog->location)): ?>
                                · <i class="mdi mdi-map-marker"></i> <?= htmlspecialchars($blog->location) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:36px;">
            <a href="real-weddings.php" class="btn btn-outline">Explore more stories →</a>
        </div>
    </div>
</section>

<section>
    <div class="cta-band fade-up">
        <h2>Ready to plan your day?</h2>
        <p>Sign in to explore venues, check availability, and reserve your date — or get in touch with a planner first.</p>
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a href="portal/login.php" class="btn"><i class="mdi mdi-heart-outline"></i> Sign in to plan</a>
            <a href="contact.php" class="btn" style="background:transparent;color:#fff;border:2px solid rgba(255,255,255,0.6);">Talk to a planner</a>
        </div>
    </div>
</section>

<?php include 'include/marketing_foot.php'; ?>
