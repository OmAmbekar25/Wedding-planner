<?php
// Determine current page for active highlighting
$__self = basename($_SERVER['PHP_SELF']);
function nav_active($pages) {
    global $__self;
    $pages = is_array($pages) ? $pages : [$pages];
    return in_array($__self, $pages) ? 'active' : '';
}

// Pending review count for the sidebar badge
$__pending_reviews = 0;
try {
    $__pending_reviews = (int) app_pdo()
        ->query("SELECT COUNT(*) FROM tbl_client_submissions WHERE status = 'submitted'")
        ->fetchColumn();
} catch (Throwable $e) { /* table may not exist yet */ }
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link href="css/modern.css" rel="stylesheet">

<div class="app-shell">
    <aside class="app-sidebar" id="appSidebar">
        <div class="sidebar-user" style="padding-top:28px;">
            <img src="<?= $users_profile->profile_picture_picture(); ?>" alt="">
            <div>
                <div class="u-name"><?= htmlspecialchars($users_profile->firstname . ' ' . $users_profile->lastname); ?></div>
                <div class="u-role"><?= ($users_profile->designation == 0) ? 'Administrator' : 'Moderator'; ?></div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="section-label">Main</div>
            <a class="nav-link-m <?= nav_active('dashboard.php'); ?>" href="dashboard.php">
                <i class="mdi mdi-view-dashboard"></i><span>Dashboard</span>
            </a>
            <a class="nav-link-m <?= nav_active('booking_requests.php'); ?>" href="booking_requests.php">
                <i class="mdi mdi-bell-ring"></i><span>Booking Requests</span>
            </a>
            <a class="nav-link-m <?= nav_active('client_submissions.php'); ?>" href="client_submissions.php">
                <i class="mdi mdi-clipboard-check-outline"></i><span>Detail Reviews</span>
                <?php if ($__pending_reviews > 0): ?>
                    <span style="margin-left:auto;background:#ef4444;color:#fff;border-radius:999px;font-size:10px;font-weight:700;padding:2px 7px;"><?= $__pending_reviews ?></span>
                <?php endif; ?>
            </a>
            <a class="nav-link-m <?= nav_active(['task_all_calendar.php','task_calendar.php','task_calendar_view.php']); ?>" href="task_all_calendar.php">
                <i class="mdi mdi-calendar-text"></i><span>Task Calendar</span>
            </a>

            <div class="section-label">Manage</div>
            <a class="nav-link-m <?= nav_active(['client.php','client_add.php','client_edit.php']); ?>" href="client.php">
                <i class="mdi mdi-account-multiple"></i><span>Clients</span>
            </a>
            <a class="nav-link-m <?= nav_active(['service_list.php','services_add.php','package_add.php','package_edit.php']); ?>" href="service_list.php">
                <i class="mdi mdi-verified"></i><span>Services</span>
            </a>
            <a class="nav-link-m <?= nav_active(['blog_events.php','blog_events_add.php','blog_events_edit.php']); ?>" href="blog_events.php">
                <i class="mdi mdi-comment-text"></i><span>Blogs &amp; Events</span>
            </a>

            <div class="section-label">Media</div>
            <a class="nav-link-m <?= nav_active(['photos_view.php','gallery.php']); ?>" href="photos_view.php">
                <i class="mdi mdi-image-multiple"></i><span>Gallery</span>
            </a>
            <a class="nav-link-m <?= nav_active('photos_add.php'); ?>" href="photos_add.php">
                <i class="mdi mdi-upload-multiple"></i><span>Upload Photos</span>
            </a>

            <div class="section-label">System</div>
            <a class="nav-link-m <?= nav_active(['users.php','users_add.php','users_edit.php','users_profile.php']); ?>" href="users.php">
                <i class="mdi mdi-account-card-details"></i><span>User Management</span>
            </a>
            <a class="nav-link-m" href="logout.php">
                <i class="mdi mdi-logout"></i><span>Logout</span>
            </a>
        </nav>
    </aside>

    <div class="app-main">
        <header class="app-topbar">
            <div style="display:flex;align-items:center;gap:14px;">
                <button class="icon-btn d-md-none" id="sidebarToggle" aria-label="Toggle menu">
                    <i class="mdi mdi-menu"></i>
                </button>
                <?php if ($__self !== 'dashboard.php'):
                    // Smart parents for common admin flows
                    $__back = 'dashboard.php';
                    if (in_array($__self, ['client_add.php','client_edit.php','client_manage_account_details.php'], true)) $__back = 'client.php';
                    if (in_array($__self, ['services_add.php','package_add.php','package_edit.php'], true))                $__back = 'service_list.php';
                    if (in_array($__self, ['blog_events_add.php','blog_events_edit.php'], true))                           $__back = 'blog_events.php';
                    if (in_array($__self, ['photos_add.php'], true))                                                       $__back = 'photos_view.php';
                    if (in_array($__self, ['users_add.php','users_edit.php','users_profile.php'], true))                   $__back = 'users.php';
                    if (in_array($__self, ['task_calendar.php','task_calendar_view.php'], true))                           $__back = 'task_all_calendar.php';
                    if (in_array($__self, ['budget.php','events.php','guest_list.php'], true))                             $__back = 'client.php';
                ?>
                    <a href="<?= $__back ?>" class="icon-btn" title="Back"
                       style="display:inline-flex;align-items:center;gap:4px;padding:0 10px;width:auto;font-size:13px;">
                        <i class="mdi mdi-arrow-left"></i><span style="margin-left:2px;">Back</span>
                    </a>
                <?php endif; ?>
                <div class="topbar-title">
                    <?php
                    $titles = [
                        'dashboard.php' => 'Dashboard',
                        'booking_requests.php' => 'Booking Requests',
                        'client_submissions.php' => 'Client Detail Reviews',
                        'client.php' => 'Clients',
                        'client_add.php' => 'Add Client',
                        'client_edit.php' => 'Edit Client',
                        'service_list.php' => 'Services',
                        'blog_events.php' => 'Blogs & Events',
                        'photos_view.php' => 'Gallery',
                        'photos_add.php' => 'Upload Photos',
                        'users.php' => 'User Management',
                        'users_profile.php' => 'My Profile',
                        'task_all_calendar.php' => 'Task Calendar',
                    ];
                    echo htmlspecialchars($titles[$__self] ?? ucwords(str_replace(['_', '.php'], [' ', ''], $__self)));
                    ?>
                </div>
            </div>
            <div class="topbar-actions">
                <a class="icon-btn" href="../" target="_blank" title="View site">
                    <i class="mdi mdi-web"></i>
                </a>
                <a class="icon-btn" href="#" title="Notifications">
                    <i class="mdi mdi-bell-outline"></i>
                </a>
                <a class="topbar-profile" href="users_profile.php">
                    <img src="<?= $users_profile->profile_picture_picture(); ?>" alt="">
                    <span class="tp-name"><?= htmlspecialchars(ucfirst($users_profile->firstname)); ?></span>
                    <i class="mdi mdi-chevron-down" style="color:var(--text-muted);"></i>
                </a>
            </div>
        </header>

        <main class="app-content">
