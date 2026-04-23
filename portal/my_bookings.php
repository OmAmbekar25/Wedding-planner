<?php
require_once __DIR__ . '/include/bootstrap.php';
portal_require_login();

$uid = portal_user_id();
$stmt = app_pdo()->prepare(
    "SELECT b.booking_id, b.wedding_date, b.booking_status, b.request_note, b.created_at,
            v.name AS venue_name, v.tagline, v.image, v.address,
            s.status AS details_status
     FROM tblweddingbook b
     LEFT JOIN tblvenues v ON v.id = b.venue_id
     LEFT JOIN tbl_client_submissions s ON s.booking_id = b.booking_id
     WHERE b.user_id = :u
     ORDER BY b.created_at DESC, b.booking_id DESC"
);
$stmt->execute([':u' => $uid]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'My Bookings — WMPS';
$active = 'bookings';
include __DIR__ . '/include/header.php';

function status_badge($s) {
    $map = [
        'pending'   => ['badge-pending',   'mdi-clock-outline',  'Pending review'],
        'approved'  => ['badge-approved',  'mdi-check-circle',   'Confirmed'],
        'rejected'  => ['badge-rejected',  'mdi-close-circle',   'Declined'],
        'completed' => ['badge-completed', 'mdi-heart-multiple', 'Celebrated'],
    ];
    [$cls, $icon, $label] = $map[$s] ?? ['badge-pending','mdi-help-circle',ucfirst($s)];
    return '<span class="badge ' . $cls . '"><i class="mdi ' . $icon . '"></i>' . $label . '</span>';
}
?>
<section class="section">
    <div class="container">
        <?= portal_render_flash() ?>

        <div class="fade-up" style="margin-bottom:40px;">
            <h1>My Bookings</h1>
            <p style="color:var(--text-muted);font-size:16px;">Track your requests, approvals, and celebrations.</p>
        </div>

        <?php if (empty($bookings)): ?>
            <div class="panel fade-up fade-up-1" style="text-align:center;padding:64px 28px;">
                <div style="font-size:60px;margin-bottom:12px;">💌</div>
                <h3>No bookings yet</h3>
                <p style="color:var(--text-muted);">Pick a venue and request a date to get started.</p>
                <a href="venues.php" class="btn btn-primary" style="margin-top:14px;"><i class="mdi mdi-map-marker-radius"></i> Browse venues</a>
            </div>
        <?php else: ?>
            <div class="grid" style="grid-template-columns:1fr;gap:18px;">
                <?php foreach ($bookings as $i => $b): ?>
                    <?php
                        $img = !empty($b['image'])
                            ? '../images/venues/' . htmlspecialchars($b['image'])
                            : 'https://placehold.co/400x220/e0e7ff/6366f1?text=' . urlencode($b['venue_name'] ?? 'Venue');
                        $pretty_date = date('l, F j, Y', strtotime($b['wedding_date']));
                    ?>
                    <div class="panel fade-up fade-up-<?= min($i+1, 4) ?>" style="padding:0;overflow:hidden;display:grid;grid-template-columns:220px 1fr;gap:0;">
                        <img src="<?= $img ?>" style="width:100%;height:100%;object-fit:cover;min-height:180px;" alt="">
                        <div style="padding:24px;">
                            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;margin-bottom:10px;">
                                <div>
                                    <h3 style="margin:0 0 4px;"><?= htmlspecialchars($b['venue_name'] ?? 'Venue') ?></h3>
                                    <div style="color:var(--text-muted);font-size:14px;"><?= htmlspecialchars($b['tagline'] ?? '') ?></div>
                                </div>
                                <?= status_badge($b['booking_status']) ?>
                            </div>
                            <div style="display:flex;flex-wrap:wrap;gap:18px;font-size:13px;color:var(--text-muted);margin-bottom:12px;">
                                <span><i class="mdi mdi-calendar" style="color:var(--brand-1);"></i> <?= htmlspecialchars($pretty_date) ?></span>
                                <?php if (!empty($b['address'])): ?>
                                    <span><i class="mdi mdi-map-marker" style="color:var(--brand-2);"></i> <?= htmlspecialchars($b['address']) ?></span>
                                <?php endif; ?>
                                <span><i class="mdi mdi-clock-outline"></i> Requested <?= date('M j, Y', strtotime($b['created_at'])) ?></span>
                            </div>
                            <?php if (!empty($b['request_note'])): ?>
                                <div style="background:var(--surface-2);padding:12px 14px;border-radius:10px;font-size:13px;color:var(--text);margin-top:8px;">
                                    <strong style="color:var(--text-muted);font-size:11px;text-transform:uppercase;letter-spacing:1.2px;">Your note:</strong><br>
                                    <?= nl2br(htmlspecialchars($b['request_note'])) ?>
                                </div>
                            <?php endif; ?>

                            <?php if (in_array($b['booking_status'], ['approved','completed'], true)):
                                $ds = $b['details_status'];
                                $cta = [
                                    null        => ['Complete wedding details', 'mdi-clipboard-edit-outline', 'btn-primary', 'Your planner needs a few more details to get started.'],
                                    'submitted' => ['View submitted details',   'mdi-clock-outline',           'btn',         'Awaiting planner review.'],
                                    'rejected'  => ['Update & resubmit',        'mdi-alert-circle-outline',    'btn-primary', 'Your planner requested changes.'],
                                    'approved'  => ['View details',             'mdi-check-circle',            'btn',         'Approved and added to your workbook.'],
                                ][$ds] ?? ['Complete wedding details','mdi-clipboard-edit-outline','btn-primary',''];
                                [$label, $icon, $cls, $hint] = $cta;
                            ?>
                                <div style="margin-top:14px;padding-top:14px;border-top:1px dashed var(--border);display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;">
                                    <div style="font-size:13px;color:var(--text-muted);"><i class="mdi mdi-information-outline"></i> <?= htmlspecialchars($hint) ?></div>
                                    <a href="wedding_details_form.php?booking_id=<?= (int)$b['booking_id'] ?>" class="btn <?= $cls ?> btn-sm">
                                        <i class="mdi <?= $icon ?>"></i> <?= $label ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/include/footer.php'; ?>
