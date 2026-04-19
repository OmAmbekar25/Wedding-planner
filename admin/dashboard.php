<?php include 'include/init.php'; ?>
<?php
    if (!isset($_SESSION['id'])) {
        redirect_to("../");
    }

    $user_count    = Account_Details::count_user();
    $booking_count = Booking::count_booking();
    $gallery_count = Gallery::count_all();
    $event_post    = EventWedding::count_all();

    $users_profile = Users::find_by_id($_SESSION['id']);

    // Latest bookings for activity panel — direct query to avoid base-class order-by 'id'
    $recent_bookings = [];
    try {
        global $db;
        $rs = $db->query("SELECT b.*, a.firstname, a.lastname FROM tblweddingbook b
                          LEFT JOIN tblaccounts a ON a.user_id = b.user_id
                          ORDER BY b.booking_id DESC LIMIT 5");
        if ($rs) {
            while ($row = mysqli_fetch_object($rs)) { $recent_bookings[] = $row; }
        }
    } catch (Throwable $e) { /* table may differ; leave empty */ }
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Dashboard — WPMS Admin</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/dashboard.css" rel="stylesheet">
    <link href="css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.materialdesignicons.com/2.1.19/css/materialdesignicons.min.css">
</head>
<body>

<?php include_once 'include/sidebar.php'; ?>

    <!-- Page header -->
    <div class="page-header fade-up">
        <div>
            <h1>
                Welcome back, <?= htmlspecialchars(ucfirst($users_profile->firstname)); ?>
                <span class="wave">👋</span>
            </h1>
            <div class="muted">Here's what's happening with your wedding business today.</div>
        </div>
        <div>
            <a href="client_add.php" class="btn btn-primary">
                <i class="mdi mdi-plus"></i> New Client
            </a>
        </div>
    </div>

    <!-- Stat cards -->
    <div class="stat-grid">
        <div class="stat-card c-indigo fade-up fade-up-1">
            <div class="stat-icon"><i class="mdi mdi-account-multiple"></i></div>
            <div class="stat-label">Total Customers</div>
            <div class="stat-value" data-count="<?= (int)$user_count; ?>">0</div>
            <div class="stat-delta"><span class="up">● Active</span> registered clients</div>
        </div>
        <div class="stat-card c-pink fade-up fade-up-2">
            <div class="stat-icon"><i class="mdi mdi-book-open-page-variant"></i></div>
            <div class="stat-label">Total Bookings</div>
            <div class="stat-value" data-count="<?= (int)$booking_count; ?>">0</div>
            <div class="stat-delta"><span class="up">▲</span> Weddings scheduled</div>
        </div>
        <div class="stat-card c-emerald fade-up fade-up-3">
            <div class="stat-icon"><i class="mdi mdi-image-multiple"></i></div>
            <div class="stat-label">Gallery Photos</div>
            <div class="stat-value" data-count="<?= (int)$gallery_count; ?>">0</div>
            <div class="stat-delta">Moments captured</div>
        </div>
        <div class="stat-card c-amber fade-up fade-up-4">
            <div class="stat-icon"><i class="mdi mdi-comment-text"></i></div>
            <div class="stat-label">Blog Posts</div>
            <div class="stat-value" data-count="<?= (int)$event_post; ?>">0</div>
            <div class="stat-delta">Published stories</div>
        </div>
    </div>

    <!-- Content grid -->
    <div class="grid-2">
        <!-- Left: Quick actions + overview -->
        <div class="panel fade-up">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Quick Actions</h2>
                    <div class="panel-sub">Jump to common tasks</div>
                </div>
            </div>
            <div class="row" style="margin:0 -8px;">
                <?php
                $actions = [
                    ['href' => 'client_add.php',    'icon' => 'mdi-account-plus',      'label' => 'Add Client',       'color' => '#6366f1', 'bg' => '#eef2ff'],
                    ['href' => 'photos_add.php',    'icon' => 'mdi-upload',            'label' => 'Upload Photos',    'color' => '#ec4899', 'bg' => '#fce7f3'],
                    ['href' => 'blog_events_add.php','icon' => 'mdi-notebook-plus',    'label' => 'New Blog Post',    'color' => '#10b981', 'bg' => '#d1fae5'],
                    ['href' => 'services_add.php',  'icon' => 'mdi-star-plus',         'label' => 'Add Service',      'color' => '#f59e0b', 'bg' => '#fef3c7'],
                    ['href' => 'package_add.php',   'icon' => 'mdi-package-variant',   'label' => 'New Package',      'color' => '#0ea5e9', 'bg' => '#e0f2fe'],
                    ['href' => 'task_all_calendar.php', 'icon' => 'mdi-calendar-plus', 'label' => 'Schedule Task',    'color' => '#8b5cf6', 'bg' => '#ede9fe'],
                ];
                foreach ($actions as $a): ?>
                    <div class="col-6 col-md-4" style="padding:8px;">
                        <a href="<?= $a['href']; ?>" style="display:flex;align-items:center;gap:12px;padding:14px;border:1px solid var(--border);border-radius:var(--radius-sm);color:var(--text);transition:all 240ms var(--ease);text-decoration:none;background:var(--surface);"
                           onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='var(--shadow-sm)';this.style.borderColor='transparent';"
                           onmouseout="this.style.transform='';this.style.boxShadow='';this.style.borderColor='var(--border)';">
                            <span style="width:40px;height:40px;border-radius:12px;display:grid;place-items:center;background:<?= $a['bg']; ?>;color:<?= $a['color']; ?>;font-size:20px;">
                                <i class="mdi <?= $a['icon']; ?>"></i>
                            </span>
                            <span style="font-size:13.5px;font-weight:500;"><?= $a['label']; ?></span>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="margin-top:22px;padding:20px;border-radius:var(--radius);background:var(--brand-grad);color:#fff;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;box-shadow:var(--shadow);">
                <div>
                    <div style="font-size:12px;opacity:0.85;text-transform:uppercase;letter-spacing:1.2px;font-weight:600;">Pro Tip</div>
                    <div style="font-size:15px;font-weight:600;margin-top:4px;">Keep your gallery fresh — clients browse before booking.</div>
                </div>
                <a href="photos_add.php" class="btn" style="background:#fff;color:var(--brand-1);font-weight:600;">
                    Upload now →
                </a>
            </div>
        </div>

        <!-- Right: Recent activity -->
        <div class="panel fade-up fade-up-2">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Recent Bookings</h2>
                    <div class="panel-sub">Latest 5 entries</div>
                </div>
                <a href="client.php" style="font-size:12px;font-weight:600;color:var(--brand-1);">View all →</a>
            </div>
            <div>
                <?php if (empty($recent_bookings)): ?>
                    <div style="text-align:center;padding:30px 10px;color:var(--text-soft);">
                        <i class="mdi mdi-inbox-outline" style="font-size:40px;opacity:0.4;"></i>
                        <div style="font-size:13px;margin-top:8px;">No bookings yet</div>
                    </div>
                <?php else: foreach ($recent_bookings as $b): ?>
                    <div class="activity-item">
                        <div class="activity-dot"><i class="mdi mdi-ring"></i></div>
                        <div style="flex:1;">
                            <div class="activity-text">
                                <strong><?= htmlspecialchars($b->firstname ?? 'Client') . ' ' . htmlspecialchars($b->lastname ?? ''); ?></strong>
                                <?php if (!empty($b->wedding_date)): ?>
                                    — Wedding on <?= htmlspecialchars($b->wedding_date); ?>
                                <?php endif; ?>
                            </div>
                            <div class="activity-time">
                                <?= htmlspecialchars($b->date_created ?? ''); ?>
                            </div>
                        </div>
                        <span class="badge-modern s-info">Booked</span>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>

<?php include_once 'include/footer.php'; ?>
