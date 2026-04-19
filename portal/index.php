<?php
require_once __DIR__ . '/include/bootstrap.php';
if (portal_is_logged_in()) { header('Location: dashboard.php'); exit; }

$venues = Venue::active();
$page_title = 'Wedded — Plan your perfect day';
$active = 'home';
include __DIR__ . '/include/header.php';
?>

<section class="hero">
    <div class="container">
        <div class="eyebrow fade-up">Stress-free wedding planning</div>
        <h1 class="fade-up fade-up-1">The day you've pictured, <br>delivered without the chaos.</h1>
        <p class="fade-up fade-up-2">Pick a venue. See real-time availability. Request your date — we handle the rest.</p>
        <div class="fade-up fade-up-3" style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
            <a href="signup.php" class="btn btn-primary"><i class="mdi mdi-sparkles"></i> Get started</a>
            <a href="venues.php" class="btn btn-outline">Browse venues</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="text-align:center;max-width:600px;margin:0 auto 48px;">
            <h2 class="fade-up">How we help</h2>
            <p class="fade-up fade-up-1" style="color:var(--text-muted);">Three simple steps from "yes" to "I do".</p>
        </div>
        <div class="grid grid-3">
            <div class="feature fade-up fade-up-1">
                <div class="feature-icon"><i class="mdi mdi-map-marker-radius"></i></div>
                <h3>Discover venues</h3>
                <p style="color:var(--text-muted);">Browse hand-picked venues with photos, capacities, and full pricing — no surprises.</p>
            </div>
            <div class="feature fade-up fade-up-2">
                <div class="feature-icon"><i class="mdi mdi-calendar-heart"></i></div>
                <h3>Check availability</h3>
                <p style="color:var(--text-muted);">See every venue's live calendar. Pick a date you know is free.</p>
            </div>
            <div class="feature fade-up fade-up-3">
                <div class="feature-icon"><i class="mdi mdi-ring"></i></div>
                <h3>Request &amp; plan</h3>
                <p style="color:var(--text-muted);">One click sends your request to our planners. We'll reach out within 24 hours to finalise details.</p>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($venues)): ?>
<section class="section" style="background:var(--surface-2);">
    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:32px;flex-wrap:wrap;gap:14px;">
            <div>
                <h2 class="fade-up">Featured venues</h2>
                <p style="color:var(--text-muted);margin:0;">Places our couples love.</p>
            </div>
            <a href="venues.php" class="btn btn-outline">See all venues →</a>
        </div>
        <div class="grid grid-3">
            <?php foreach (array_slice($venues, 0, 3) as $i => $v): ?>
                <a href="venue.php?id=<?= (int)$v->id ?>" class="card fade-up fade-up-<?= $i+1 ?>" style="color:inherit;">
                    <img src="<?= htmlspecialchars($v->image_url()) ?>" class="card-img" alt="<?= htmlspecialchars($v->name) ?>">
                    <div class="card-body">
                        <div class="card-title"><?= htmlspecialchars($v->name) ?></div>
                        <div class="card-sub"><?= htmlspecialchars($v->tagline) ?></div>
                        <div class="card-meta">
                            <span><i class="mdi mdi-account-multiple"></i> up to <?= (int)$v->capacity ?></span>
                            <span><i class="mdi mdi-currency-inr"></i> <?= htmlspecialchars($v->price_formatted()) ?>/day</span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/include/footer.php'; ?>
