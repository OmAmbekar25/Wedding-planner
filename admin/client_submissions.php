<?php include 'include/init.php'; ?>
<?php
    if (!isset($_SESSION['id'])) { redirect_to("../"); }

    $pdo = app_pdo();

    // Handle approve / edit / reject actions
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submission_id'], $_POST['action'])) {
        $sid    = (int)$_POST['submission_id'];
        $action = $_POST['action'];

        $srow = $pdo->prepare("SELECT * FROM tbl_client_submissions WHERE id = :id LIMIT 1");
        $srow->execute([':id' => $sid]);
        $sub = $srow->fetch(PDO::FETCH_ASSOC);

        if ($sub) {
            if ($action === 'approved') {
                // Admin may have edited fields inline; use POSTed values over stored ones.
                $d = [
                    'firstname' => trim($_POST['firstname'] ?? $sub['firstname']),
                    'lastname'  => trim($_POST['lastname']  ?? $sub['lastname']),
                    'bride'     => trim($_POST['bride']     ?? $sub['bride']),
                    'groom'     => trim($_POST['groom']     ?? $sub['groom']),
                    'wedding_date' => trim($_POST['wedding_date'] ?? $sub['wedding_date']),
                    'wedding_type' => (int)($_POST['wedding_type'] ?? $sub['wedding_type']),
                    'phone'     => trim($_POST['phone']     ?? $sub['phone']),
                    'city'      => trim($_POST['city']      ?? $sub['city']),
                    'description' => trim($_POST['description'] ?? $sub['description']),
                    'location'    => trim($_POST['location']    ?? $sub['location']),
                    'expectation_visitor' => trim($_POST['expectation_visitor'] ?? $sub['expectation_visitor']),
                ];

                // 1. Save admin edits back to submission row (audit trail)
                $pdo->prepare(
                    "UPDATE tbl_client_submissions SET
                       firstname=:fn, lastname=:ln,
                       bride=:br, groom=:gr, wedding_date=:wd, wedding_type=:wt,
                       phone=:p, city=:c, description=:de, location=:l, expectation_visitor=:g,
                       status='approved', admin_note=NULL, reviewed_at=NOW()
                     WHERE id=:id"
                )->execute([
                    ':fn'=>$d['firstname'], ':ln'=>$d['lastname'],
                    ':br'=>$d['bride'], ':gr'=>$d['groom'],
                    ':wd'=>$d['wedding_date'], ':wt'=>$d['wedding_type'],
                    ':p'=>$d['phone'], ':c'=>$d['city'], ':de'=>$d['description'],
                    ':l'=>$d['location'], ':g'=>$d['expectation_visitor'],
                    ':id'=>$sid,
                ]);

                // 2. Upsert tblaccounts_detail
                $exists = $pdo->prepare("SELECT id FROM tblaccounts_detail WHERE user_id = :u LIMIT 1");
                $exists->execute([':u' => $sub['user_id']]);
                $existing_id = $exists->fetchColumn();

                if ($existing_id) {
                    $pdo->prepare(
                        "UPDATE tblaccounts_detail SET
                            firstname=:fn, lastname=:ln, phone=:p, city=:c,
                            description=:d, location=:l, expectation_visitor=:g,
                            status='confirm'
                         WHERE user_id=:u"
                    )->execute([
                        ':fn'=>$d['firstname'], ':ln'=>$d['lastname'],
                        ':p'=>$d['phone'], ':c'=>$d['city'],
                        ':d'=>$d['description'], ':l'=>$d['location'],
                        ':g'=>$d['expectation_visitor'],
                        ':u'=>$sub['user_id'],
                    ]);
                } else {
                    $pdo->prepare(
                        "INSERT INTO tblaccounts_detail
                          (user_id, firstname, lastname, phone, city,
                           description, location, expectation_visitor, status)
                         VALUES
                          (:u, :fn, :ln, :p, :c, :d, :l, :g, 'confirm')"
                    )->execute([
                        ':u'=>$sub['user_id'],
                        ':fn'=>$d['firstname'], ':ln'=>$d['lastname'],
                        ':p'=>$d['phone'], ':c'=>$d['city'],
                        ':d'=>$d['description'], ':l'=>$d['location'],
                        ':g'=>$d['expectation_visitor'],
                    ]);
                }

                // 3. Update tblweddingbook (bride, groom, wedding_date, wedding_type)
                $pdo->prepare(
                    "UPDATE tblweddingbook SET
                        bride=:br, groom=:gr, wedding_date=:wd, wedding_type=:wt
                     WHERE booking_id=:b"
                )->execute([
                    ':br'=>$d['bride'], ':gr'=>$d['groom'],
                    ':wd'=>$d['wedding_date'], ':wt'=>$d['wedding_type'],
                    ':b'=>$sub['booking_id'],
                ]);

                $session->message("
                    <div class=\"alert alert-success alert-dismissible fade show\" role=\"alert\">
                        <strong><i class='mdi mdi-check-circle'></i></strong> Approved and saved to client workbook.
                        <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>
                    </div>");
            } elseif ($action === 'rejected') {
                $note = trim($_POST['admin_note'] ?? '');
                $pdo->prepare(
                    "UPDATE tbl_client_submissions
                     SET status='rejected', admin_note=:n, reviewed_at=NOW()
                     WHERE id=:id"
                )->execute([':n'=>$note, ':id'=>$sid]);

                $session->message("
                    <div class=\"alert alert-info alert-dismissible fade show\" role=\"alert\">
                        <strong><i class='mdi mdi-alert-circle'></i></strong> Changes requested — customer notified.
                        <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>
                    </div>");
            }
            redirect_to('client_submissions.php');
        }
    }

    $submissions = $pdo->query(
        "SELECT s.*, a.user_email, v.name AS venue_name, c.wedding_type AS package_name
         FROM tbl_client_submissions s
         LEFT JOIN tblweddingbook b ON b.booking_id = s.booking_id
         LEFT JOIN tblaccounts a    ON a.user_id    = s.user_id
         LEFT JOIN tblvenues v      ON v.id         = b.venue_id
         LEFT JOIN tblweddingcategories c ON c.id   = s.wedding_type
         ORDER BY FIELD(s.status,'submitted','rejected','approved'),
                  s.submitted_at DESC"
    )->fetchAll(PDO::FETCH_ASSOC);

    $wedding_types = $pdo->query("SELECT id, wedding_type FROM tblweddingcategories ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
    $users_profile = Users::find_by_id($_SESSION['id']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Client Detail Reviews — Admin</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/dashboard.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.materialdesignicons.com/2.1.19/css/materialdesignicons.min.css">
    <style>
        .sub-card { padding:22px; margin-bottom:18px; border-left:4px solid var(--border); }
        .sub-card.submitted { border-left-color:#f59e0b; }
        .sub-card.approved  { border-left-color:#10b981; }
        .sub-card.rejected  { border-left-color:#ef4444; }
        .fields-grid { display:grid; grid-template-columns:1fr 1fr; gap:14px 18px; margin:16px 0; }
        .fields-grid .full { grid-column: 1 / -1; }
        .fields-grid label {
            display:block; color:var(--text-muted); font-weight:600;
            font-size:11px; text-transform:uppercase; letter-spacing:1.2px; margin-bottom:4px;
        }
        .fields-grid input, .fields-grid select, .fields-grid textarea {
            width:100%; padding:9px 12px; border:1px solid var(--border); border-radius:8px;
            font-size:14px; background:#fff; color:var(--text);
        }
        .fields-grid input:focus, .fields-grid select:focus, .fields-grid textarea:focus {
            outline:none; border-color:var(--brand-1); box-shadow:0 0 0 3px rgba(99,102,241,0.12);
        }
        .fields-grid input[readonly] { background:var(--surface-2); color:var(--text-muted); }
    </style>
</head>
<body>

<?php include_once 'include/sidebar.php'; ?>

    <div class="page-header fade-up">
        <div>
            <h1>Client Detail Reviews</h1>
            <div class="muted">Review and edit customer-submitted wedding details before saving to the client workbook.</div>
        </div>
    </div>

    <?php if ($msg = $session->message()): ?>
        <div class="fade-up"><?= $msg ?></div>
    <?php endif; ?>

    <?php if (empty($submissions)): ?>
        <div class="panel fade-up" style="text-align:center;padding:56px 24px;">
            <i class="mdi mdi-inbox-outline" style="font-size:56px;color:var(--text-soft);"></i>
            <h3 style="margin-top:10px;">No submissions yet</h3>
            <div class="muted">After you approve a booking, the customer can submit their wedding details here.</div>
        </div>
    <?php else: ?>
        <?php foreach ($submissions as $s):
            $editable = $s['status'] === 'submitted';
        ?>
            <form method="post" class="panel sub-card <?= $s['status'] ?> fade-up">
                <input type="hidden" name="submission_id" value="<?= (int)$s['id'] ?>">

                <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;">
                    <div>
                        <h3 style="margin:0 0 4px;"><?= htmlspecialchars(trim($s['bride'] . ' & ' . $s['groom'])) ?></h3>
                        <div style="font-size:13px;color:var(--text-muted);">
                            <?= htmlspecialchars($s['user_email'] ?? '') ?>
                            <?php if ($s['wedding_date']): ?> · <?= htmlspecialchars(date('M j, Y', strtotime($s['wedding_date']))) ?><?php endif; ?>
                            <?php if ($s['venue_name']):   ?> · <?= htmlspecialchars($s['venue_name']) ?><?php endif; ?>
                            <?php if ($s['package_name']): ?> · <?= htmlspecialchars($s['package_name']) ?><?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <?php
                            $badge = [
                                'submitted' => ['s-warning','mdi-clock-outline','Awaiting review'],
                                'approved'  => ['s-success','mdi-check-circle','Approved'],
                                'rejected'  => ['s-danger','mdi-alert-circle','Changes requested'],
                            ][$s['status']] ?? ['s-info','mdi-help-circle', ucfirst($s['status'])];
                        ?>
                        <span class="badge-modern <?= $badge[0] ?>"><i class="mdi <?= $badge[1] ?>"></i> <?= $badge[2] ?></span>
                    </div>
                </div>

                <?php if ($s['status'] === 'rejected' && $s['admin_note']): ?>
                    <div style="background:#fef2f2;color:#991b1b;padding:10px 14px;border-radius:8px;margin-top:10px;font-size:13px;">
                        <strong>Your note:</strong> <?= nl2br(htmlspecialchars($s['admin_note'])) ?>
                    </div>
                <?php endif; ?>

                <div class="fields-grid">
                    <div><label>First name</label><input type="text" name="firstname" value="<?= htmlspecialchars($s['firstname']) ?>" <?= $editable?'':'readonly' ?>></div>
                    <div><label>Last name</label><input type="text" name="lastname" value="<?= htmlspecialchars($s['lastname']) ?>" <?= $editable?'':'readonly' ?>></div>

                    <div class="full"><label>Email</label><input type="email" value="<?= htmlspecialchars($s['email']) ?>" readonly></div>

                    <div><label>Phone</label><input type="tel" name="phone" value="<?= htmlspecialchars($s['phone']) ?>" <?= $editable?'':'readonly' ?>></div>
                    <div><label>City</label><input type="text" name="city" value="<?= htmlspecialchars($s['city']) ?>" <?= $editable?'':'readonly' ?>></div>

                    <div><label>Bride's name</label><input type="text" name="bride" value="<?= htmlspecialchars($s['bride']) ?>" <?= $editable?'':'readonly' ?>></div>
                    <div><label>Groom's name</label><input type="text" name="groom" value="<?= htmlspecialchars($s['groom']) ?>" <?= $editable?'':'readonly' ?>></div>

                    <div><label>Wedding date</label><input type="date" name="wedding_date" value="<?= htmlspecialchars($s['wedding_date']) ?>" <?= $editable?'':'readonly' ?>></div>
                    <div>
                        <label>Wedding package</label>
                        <select name="wedding_type" <?= $editable?'':'disabled' ?>>
                            <option value="">—</option>
                            <?php foreach ($wedding_types as $t): ?>
                                <option value="<?= (int)$t['id'] ?>" <?= ((int)$s['wedding_type'] === (int)$t['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($t['wedding_type']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div><label>Expected guests</label><input type="number" name="expectation_visitor" value="<?= htmlspecialchars($s['expectation_visitor']) ?>" <?= $editable?'':'readonly' ?>></div>
                    <div><label>Preferred location</label><input type="text" name="location" value="<?= htmlspecialchars($s['location'] ?? '') ?>" <?= $editable?'':'readonly' ?>></div>

                    <div class="full">
                        <label>About the wedding</label>
                        <textarea name="description" rows="3" <?= $editable?'':'readonly' ?>><?= htmlspecialchars($s['description'] ?? '') ?></textarea>
                    </div>
                </div>

                <div style="font-size:12px;color:var(--text-muted);margin-bottom:10px;">
                    Submitted <?= htmlspecialchars(date('M j, Y g:i A', strtotime($s['submitted_at']))) ?>
                </div>

                <?php if ($editable): ?>
                    <div style="display:flex;gap:10px;flex-wrap:wrap;">
                        <button name="action" value="approved" class="btn btn-success btn-sm"
                                onclick="return confirm('Approve and save to client workbook?');">
                            <i class="mdi mdi-check"></i> Approve &amp; save
                        </button>
                        <button name="action" value="rejected" class="btn btn-warning btn-sm"
                                formnovalidate
                                onclick="var n=prompt('What needs to change? (message to customer)'); if(!n){return false;} this.form.admin_note.value=n; return true;">
                            <i class="mdi mdi-message-alert-outline"></i> Request changes
                        </button>
                        <input type="hidden" name="admin_note" value="">
                    </div>
                <?php endif; ?>
            </form>
        <?php endforeach; ?>
    <?php endif; ?>

<?php include_once 'include/footer.php'; ?>
