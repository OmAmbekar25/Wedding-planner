<?php include 'include/init.php'; ?>
<?php
    if (!isset($_SESSION['id'])) { redirect_to("../"); }

    // Handle approve / reject actions
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['action'])) {
        $bid    = (int)$_POST['booking_id'];
        $action = $_POST['action'];
        $allowed = ['approved', 'rejected', 'pending', 'completed'];
        if (in_array($action, $allowed, true) && $bid > 0) {
            $pdo = app_pdo();
            $pdo->prepare("UPDATE tblweddingbook SET booking_status = :s WHERE booking_id = :b")
                ->execute([':s' => $action, ':b' => $bid]);

            // On approval: auto-create a calendar event so the wedding shows on Task Calendar.
            $extra_msg = '';
            if ($action === 'approved') {
                $row = $pdo->prepare(
                    "SELECT b.wedding_date, b.bride, b.groom, v.name AS venue_name, v.address AS venue_address
                     FROM tblweddingbook b
                     LEFT JOIN tblvenues v ON v.id = b.venue_id
                     WHERE b.booking_id = :b LIMIT 1"
                );
                $row->execute([':b' => $bid]);
                $data = $row->fetch(PDO::FETCH_ASSOC);

                if ($data && !empty($data['wedding_date'])) {
                    // Skip if an event for this booking already exists (don't duplicate on re-approval)
                    $exists = $pdo->prepare("SELECT COUNT(*) FROM events WHERE booking_id = :b");
                    $exists->execute([':b' => $bid]);

                    if ((int)$exists->fetchColumn() === 0) {
                        $couple = trim(($data['bride'] ?? '') . ' & ' . ($data['groom'] ?? ''), ' &');
                        $title  = ($couple ?: 'Wedding') . ($data['venue_name'] ? ' — ' . $data['venue_name'] : '');
                        $date   = $data['wedding_date']; // YYYY-MM-DD
                        $start  = $date . ' 10:00:00';
                        $end    = $date . ' 22:00:00';
                        $loc    = $data['venue_address'] ?? '';
                        $color  = '#6366f1';

                        $ins = $pdo->prepare(
                            "INSERT INTO events (booking_id, title, location, start, end, color)
                             VALUES (:bid, :title, :loc, :start, :end, :color)"
                        );
                        $ins->execute([
                            ':bid'   => $bid, ':title' => $title, ':loc' => $loc,
                            ':start' => $start, ':end' => $end, ':color' => $color,
                        ]);
                        $extra_msg = ' Added to Task Calendar.';
                    }
                }
            }

            // On rejection: remove any auto-created event so the calendar stays in sync.
            if ($action === 'rejected') {
                $pdo->prepare("DELETE FROM events WHERE booking_id = :b")->execute([':b' => $bid]);
            }

            $session->message("
                <div class=\"alert alert-success alert-dismissible fade show\" role=\"alert\">
                    <strong><i class='mdi mdi-check-circle'></i></strong> Request has been marked as <b>{$action}</b>.{$extra_msg}
                    <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>
                </div>");
            redirect_to('booking_requests.php');
        }
    }

    $stmt = app_pdo()->query(
        "SELECT b.booking_id, b.wedding_date, b.booking_status, b.request_note, b.created_at,
                b.bride, b.groom, b.user_email,
                v.name AS venue_name, v.address AS venue_address
         FROM tblweddingbook b
         LEFT JOIN tblvenues v ON v.id = b.venue_id
         WHERE b.venue_id IS NOT NULL
         ORDER BY FIELD(b.booking_status, 'pending','approved','completed','rejected'),
                  b.created_at DESC, b.booking_id DESC"
    );
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $users_profile = Users::find_by_id($_SESSION['id']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Requests — WMPS Admin</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/dashboard.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.materialdesignicons.com/2.1.19/css/materialdesignicons.min.css">
</head>
<body>

<?php include_once 'include/sidebar.php'; ?>

    <div class="page-header fade-up">
        <div>
            <h1>Booking Requests</h1>
            <div class="muted">Customer venue bookings awaiting your review.</div>
        </div>
    </div>

    <?php if ($msg = $session->message()): ?>
        <div class="fade-up"><?= $msg ?></div>
    <?php endif; ?>

    <?php if (empty($requests)): ?>
        <div class="panel fade-up" style="text-align:center;padding:56px 24px;">
            <i class="mdi mdi-inbox-outline" style="font-size:56px;color:var(--text-soft);"></i>
            <h3 style="margin-top:10px;">No booking requests yet</h3>
            <div class="muted">Customer venue bookings will appear here.</div>
        </div>
    <?php else: ?>
        <div class="panel fade-up">
            <table class="table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Venue</th>
                        <th>Date</th>
                        <th>Note</th>
                        <th>Status</th>
                        <th>Requested</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($requests as $r):
                    $status_cls = [
                        'pending'   => 's-warning',
                        'approved'  => 's-success',
                        'rejected'  => 's-danger',
                        'completed' => 's-info',
                    ][$r['booking_status']] ?? 's-info';
                ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars(trim(($r['bride'] ?? '') . ' ' . ($r['groom'] ?? ''))) ?></strong>
                            <div style="font-size:12px;color:var(--text-muted);"><?= htmlspecialchars($r['user_email']) ?></div>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($r['venue_name'] ?? '—') ?></strong>
                            <?php if (!empty($r['venue_address'])): ?>
                                <div style="font-size:12px;color:var(--text-muted);"><?= htmlspecialchars($r['venue_address']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars(date('M j, Y', strtotime($r['wedding_date']))) ?></td>
                        <td style="max-width:260px;font-size:12.5px;color:var(--text-muted);">
                            <?= $r['request_note'] ? nl2br(htmlspecialchars($r['request_note'])) : '<em>—</em>' ?>
                        </td>
                        <td><span class="badge-modern <?= $status_cls ?>"><?= htmlspecialchars(ucfirst($r['booking_status'])) ?></span></td>
                        <td style="font-size:12px;color:var(--text-muted);">
                            <?= htmlspecialchars(date('M j', strtotime($r['created_at']))) ?>
                        </td>
                        <td style="text-align:right;">
                            <?php if ($r['booking_status'] === 'pending'): ?>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="booking_id" value="<?= (int)$r['booking_id'] ?>">
                                    <input type="hidden" name="action" value="approved">
                                    <button class="btn btn-success btn-sm" onclick="return confirm('Approve this booking?');">
                                        <i class="mdi mdi-check"></i> Approve
                                    </button>
                                </form>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="booking_id" value="<?= (int)$r['booking_id'] ?>">
                                    <input type="hidden" name="action" value="rejected">
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Reject this booking?');">
                                        <i class="mdi mdi-close"></i> Reject
                                    </button>
                                </form>
                            <?php elseif ($r['booking_status'] === 'approved'): ?>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="booking_id" value="<?= (int)$r['booking_id'] ?>">
                                    <input type="hidden" name="action" value="completed">
                                    <button class="btn btn-info btn-sm">
                                        <i class="mdi mdi-flag-checkered"></i> Mark completed
                                    </button>
                                </form>
                            <?php else: ?>
                                <span style="color:var(--text-soft);font-size:12px;">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

<?php include_once 'include/footer.php'; ?>
