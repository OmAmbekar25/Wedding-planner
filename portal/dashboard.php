<?php
require_once __DIR__ . '/include/bootstrap.php';
portal_require_login();

$uid = portal_user_id();
$detail = Account_Details::find_by_user_id($uid);
$first = $detail ? ucfirst($detail->firstname) : 'there';

// Count this user's bookings
$stmt = app_pdo()->prepare("SELECT booking_status, COUNT(*) c FROM tblweddingbook WHERE user_id = :u GROUP BY booking_status");
$stmt->execute([':u' => $uid]);
$counts = ['pending' => 0, 'approved' => 0, 'rejected' => 0, 'completed' => 0];
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) { $counts[$r['booking_status']] = (int)$r['c']; }

$featured = Venue::active();

$page_title = "Welcome — Wedded";
$active = 'dashboard';
include __DIR__ . '/include/header.php';
?>

<section class="section">
    <div class="container">
        <?= portal_render_flash() ?>

        <div class="fade-up" style="margin-bottom:40px;">
            <div style="color:var(--text-muted);font-size:14px;text-transform:uppercase;letter-spacing:1.5px;font-weight:600;">Welcome back</div>
            <h1>Hello, <?= htmlspecialchars($first) ?> ✨</h1>
            <p style="color:var(--text-muted);font-size:17px;max-width:640px;">Here's where your planning journey starts. Explore venues, lock in a date, and we'll take it from there.</p>
        </div>

        <!-- Booking summary -->
        <div class="grid grid-3 fade-up fade-up-1" style="margin-bottom:48px;">
            <div class="feature" style="padding:24px;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                    <div>
                        <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:1.4px;">Pending</div>
                        <div style="font-size:36px;font-weight:700;margin-top:6px;"><?= $counts['pending'] ?></div>
                        <div style="font-size:13px;color:var(--text-muted);">Awaiting planner review</div>
                    </div>
                    <div class="feature-icon" style="margin:0;background:#fef3c7;color:#b45309;width:44px;height:44px;font-size:22px;"><i class="mdi mdi-clock-outline"></i></div>
                </div>
            </div>
            <div class="feature" style="padding:24px;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                    <div>
                        <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:1.4px;">Confirmed</div>
                        <div style="font-size:36px;font-weight:700;margin-top:6px;"><?= $counts['approved'] ?></div>
                        <div style="font-size:13px;color:var(--text-muted);">Booked &amp; scheduled</div>
                    </div>
                    <div class="feature-icon" style="margin:0;background:#d1fae5;color:#065f46;width:44px;height:44px;font-size:22px;"><i class="mdi mdi-check-circle"></i></div>
                </div>
            </div>
            <div class="feature" style="padding:24px;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                    <div>
                        <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:1.4px;">Celebrated</div>
                        <div style="font-size:36px;font-weight:700;margin-top:6px;"><?= $counts['completed'] ?></div>
                        <div style="font-size:13px;color:var(--text-muted);">Happy ever afters</div>
                    </div>
                    <div class="feature-icon" style="margin:0;background:#e0e7ff;color:#3730a3;width:44px;height:44px;font-size:22px;"><i class="mdi mdi-heart-multiple"></i></div>
                </div>
            </div>
        </div>

        <!-- Tour / how it works -->
        <div class="fade-up fade-up-2" style="margin-bottom:48px;">
            <h2 style="margin-bottom:8px;">How it works</h2>
            <p style="color:var(--text-muted);margin-bottom:28px;">Three steps to your dream day.</p>
            <div class="grid grid-3">
                <div class="feature">
                    <div class="feature-icon"><i class="mdi mdi-numeric-1-circle"></i></div>
                    <h3>Browse venues</h3>
                    <p style="color:var(--text-muted);">Tour our curated list of locations — from palaces to rooftops.</p>
                    <a href="venues.php" class="btn btn-outline" style="margin-top:4px;">See venues →</a>
                </div>
                <div class="feature">
                    <div class="feature-icon"><i class="mdi mdi-numeric-2-circle"></i></div>
                    <h3>Check the calendar</h3>
                    <p style="color:var(--text-muted);">Every venue has a live availability view so you can pick an open date.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon"><i class="mdi mdi-numeric-3-circle"></i></div>
                    <h3>Request your date</h3>
                    <p style="color:var(--text-muted);">Tap Request. Our planner confirms within 24 hours and starts the real work.</p>
                </div>
            </div>
        </div>

        <!-- Venue teasers -->
        <div class="fade-up fade-up-3">
            <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:24px;flex-wrap:wrap;gap:14px;">
                <div>
                    <h2 style="margin-bottom:4px;">Start with a venue</h2>
                    <p style="color:var(--text-muted);margin:0;">Tap a venue to see full details and availability.</p>
                </div>
                <a href="my_bookings.php" class="btn btn-outline">My bookings →</a>
            </div>
            <div class="grid grid-3">
                <?php foreach (array_slice($featured, 0, 3) as $v): ?>
                    <a href="venue.php?id=<?= (int)$v->id ?>" class="card" style="color:inherit;">
                        <img src="<?= htmlspecialchars($v->image_url()) ?>" class="card-img" alt="<?= htmlspecialchars($v->name) ?>">
                        <div class="card-body">
                            <div class="card-title"><?= htmlspecialchars($v->name) ?></div>
                            <div class="card-sub"><?= htmlspecialchars($v->tagline) ?></div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
