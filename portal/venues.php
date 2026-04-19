<?php
require_once __DIR__ . '/include/bootstrap.php';
$venues = Venue::active();
$page_title = 'Venues — Wedded';
$active = 'venues';
include __DIR__ . '/include/header.php';
?>
<section class="section">
    <div class="container">
        <div style="text-align:center;max-width:640px;margin:0 auto 48px;">
            <div class="eyebrow fade-up" style="background:var(--rose-soft);color:var(--brand-2);display:inline-block;padding:6px 14px;border-radius:999px;font-size:12px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:16px;">Our venues</div>
            <h1 class="fade-up fade-up-1">Find the place you'll say "I do"</h1>
            <p class="fade-up fade-up-2" style="color:var(--text-muted);font-size:17px;">From historic palaces to oceanfront terraces — every venue hand-picked, every detail vetted.</p>
        </div>

        <div class="grid grid-3">
            <?php foreach ($venues as $i => $v): ?>
                <a href="venue.php?id=<?= (int)$v->id ?>" class="card fade-up fade-up-<?= min($i+1, 4) ?>" style="color:inherit;">
                    <img src="<?= htmlspecialchars($v->image_url()) ?>" class="card-img" alt="<?= htmlspecialchars($v->name) ?>">
                    <div class="card-body">
                        <div class="card-title"><?= htmlspecialchars($v->name) ?></div>
                        <div class="card-sub"><?= htmlspecialchars($v->tagline) ?></div>
                        <div class="card-meta">
                            <span><i class="mdi mdi-account-multiple"></i> up to <?= (int)$v->capacity ?></span>
                            <span><i class="mdi mdi-map-marker"></i> <?= htmlspecialchars(substr($v->address, 0, 26) . (strlen($v->address) > 26 ? '…' : '')) ?></span>
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <strong style="font-size:16px;"><?= htmlspecialchars($v->price_formatted()) ?><span style="color:var(--text-muted);font-weight:400;font-size:13px;">/day</span></strong>
                            <span style="color:var(--brand-1);font-weight:600;font-size:13px;">View details →</span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/include/footer.php'; ?>
