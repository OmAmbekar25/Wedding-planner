<?php
require_once __DIR__ . '/include/bootstrap.php';
portal_require_login();

$uid = portal_user_id();
$bid = (int)($_GET['booking_id'] ?? $_POST['booking_id'] ?? 0);
if ($bid <= 0) { portal_flash('Invalid booking.', 'error'); header('Location: my_bookings.php'); exit; }

$pdo = app_pdo();

// Load booking, confirm ownership + approved status
$bst = $pdo->prepare(
    "SELECT b.booking_id, b.bride, b.groom, b.wedding_date, b.wedding_type, b.booking_status,
            v.name AS venue_name,
            a.user_email, ad.firstname, ad.lastname, ad.phone, ad.city,
            ad.description, ad.location, ad.expectation_visitor
     FROM tblweddingbook b
     LEFT JOIN tblvenues v          ON v.id = b.venue_id
     LEFT JOIN tblaccounts a        ON a.user_id = b.user_id
     LEFT JOIN tblaccounts_detail ad ON ad.user_id = b.user_id
     WHERE b.booking_id = :b AND b.user_id = :u LIMIT 1"
);
$bst->execute([':b' => $bid, ':u' => $uid]);
$ctx = $bst->fetch(PDO::FETCH_ASSOC);
if (!$ctx) { portal_flash('Booking not found.', 'error'); header('Location: my_bookings.php'); exit; }

if (!in_array($ctx['booking_status'], ['approved','completed'], true)) {
    portal_flash('Wedding details become available after your booking is approved.', 'info');
    header('Location: my_bookings.php'); exit;
}

// Load existing submission if any
$sst = $pdo->prepare("SELECT * FROM tbl_client_submissions WHERE booking_id = :b LIMIT 1");
$sst->execute([':b' => $bid]);
$sub = $sst->fetch(PDO::FETCH_ASSOC);

// Prefill priority: existing submission > booking/account context
$prefill = $sub ?: [
    'firstname' => $ctx['firstname'] ?? '',
    'lastname'  => $ctx['lastname']  ?? '',
    'email'     => $ctx['user_email']?? '',
    'bride'     => $ctx['bride']     ?? '',
    'groom'     => $ctx['groom']     ?? '',
    'wedding_date' => $ctx['wedding_date'] ?? '',
    'wedding_type' => $ctx['wedding_type'] ?? '',
    'phone'     => $ctx['phone']     ?? '',
    'city'      => $ctx['city']      ?? '',
    'description'         => $ctx['description']         ?? '',
    'location'            => $ctx['location']            ?? '',
    'expectation_visitor' => $ctx['expectation_visitor'] ?? '',
];

$locked = $sub && in_array($sub['status'], ['submitted','approved'], true);

// Wedding types
$types = $pdo->query("SELECT id, wedding_type FROM tblweddingcategories ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

// Handle POST
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$locked) {
    $d = [
        'firstname' => trim($_POST['firstname'] ?? ''),
        'lastname'  => trim($_POST['lastname']  ?? ''),
        'email'     => trim($_POST['email']     ?? ''),
        'bride'     => trim($_POST['bride']     ?? ''),
        'groom'     => trim($_POST['groom']     ?? ''),
        'wedding_date' => trim($_POST['wedding_date'] ?? ''),
        'wedding_type' => (int)($_POST['wedding_type'] ?? 0),
        'phone'     => trim($_POST['phone']     ?? ''),
        'city'      => trim($_POST['city']      ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'location'    => trim($_POST['location']    ?? ''),
        'expectation_visitor' => trim($_POST['expectation_visitor'] ?? ''),
    ];

    if (!$d['firstname'])   $errors[] = 'First name is required.';
    if (!$d['lastname'])    $errors[] = 'Last name is required.';
    if (!$d['bride'])       $errors[] = "Bride's name is required.";
    if (!$d['groom'])       $errors[] = "Groom's name is required.";
    if (!$d['wedding_date'])$errors[] = 'Wedding date is required.';
    if ($d['wedding_type'] <= 0) $errors[] = 'Choose a wedding package.';
    if (!$d['phone'])       $errors[] = 'Phone is required.';
    if (!$d['city'])        $errors[] = 'City is required.';
    if (!$d['expectation_visitor'] || !is_numeric($d['expectation_visitor']) || (int)$d['expectation_visitor'] <= 0)
        $errors[] = 'Expected guest count must be a positive number.';

    if (!$errors) {
        if ($sub) {
            $pdo->prepare(
                "UPDATE tbl_client_submissions SET
                    firstname=:fn, lastname=:ln, email=:em,
                    bride=:br, groom=:gr, wedding_date=:wd, wedding_type=:wt,
                    phone=:p, city=:c, description=:d, location=:l, expectation_visitor=:g,
                    status='submitted', admin_note=NULL,
                    submitted_at=NOW(), reviewed_at=NULL
                 WHERE booking_id = :b"
            )->execute([
                ':fn'=>$d['firstname'], ':ln'=>$d['lastname'], ':em'=>$d['email'],
                ':br'=>$d['bride'], ':gr'=>$d['groom'], ':wd'=>$d['wedding_date'], ':wt'=>$d['wedding_type'],
                ':p'=>$d['phone'], ':c'=>$d['city'], ':d'=>$d['description'],
                ':l'=>$d['location'], ':g'=>$d['expectation_visitor'],
                ':b'=>$bid,
            ]);
        } else {
            $pdo->prepare(
                "INSERT INTO tbl_client_submissions
                  (booking_id, user_id, firstname, lastname, email,
                   bride, groom, wedding_date, wedding_type,
                   phone, city, description, location, expectation_visitor, status)
                 VALUES
                  (:b, :u, :fn, :ln, :em, :br, :gr, :wd, :wt,
                   :p, :c, :d, :l, :g, 'submitted')"
            )->execute([
                ':b'=>$bid, ':u'=>$uid,
                ':fn'=>$d['firstname'], ':ln'=>$d['lastname'], ':em'=>$d['email'],
                ':br'=>$d['bride'], ':gr'=>$d['groom'], ':wd'=>$d['wedding_date'], ':wt'=>$d['wedding_type'],
                ':p'=>$d['phone'], ':c'=>$d['city'], ':d'=>$d['description'],
                ':l'=>$d['location'], ':g'=>$d['expectation_visitor'],
            ]);
        }
        portal_flash('Details submitted — your planner will review shortly.', 'success');
        header('Location: my_bookings.php'); exit;
    }
    $prefill = array_merge($prefill, $d);
}

$page_title = 'Wedding Details — WMPS';
$active = 'bookings';
include __DIR__ . '/include/header.php';

$val = function($k) use ($prefill) { return htmlspecialchars($prefill[$k] ?? ''); };
?>
<section class="section">
    <div class="container" style="max-width:900px;">
        <?= portal_render_flash() ?>

        <div class="fade-up" style="margin-bottom:28px;">
            <a href="my_bookings.php" style="color:var(--text-muted);font-size:13px;"><i class="mdi mdi-arrow-left"></i> Back to My Bookings</a>
            <h1 style="margin-top:8px;">Complete your wedding details</h1>
            <p style="color:var(--text-muted);font-size:15px;">
                <strong><?= htmlspecialchars(($ctx['bride'] ?? '') . ' & ' . ($ctx['groom'] ?? '')) ?></strong>
                · <?= htmlspecialchars(date('M j, Y', strtotime($ctx['wedding_date']))) ?>
                <?= $ctx['venue_name'] ? ' · ' . htmlspecialchars($ctx['venue_name']) : '' ?>
            </p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error fade-up">
                <?php foreach ($errors as $e) echo '<div>' . htmlspecialchars($e) . '</div>'; ?>
            </div>
        <?php endif; ?>

        <?php if ($sub && $sub['status'] === 'submitted'): ?>
            <div class="panel fade-up" style="padding:20px;border-left:4px solid #f59e0b;margin-bottom:22px;">
                <strong><i class="mdi mdi-clock-outline"></i> Awaiting review</strong><br>
                <span style="color:var(--text-muted);font-size:14px;">Submitted <?= date('M j, Y g:i A', strtotime($sub['submitted_at'])) ?>. Your planner will approve or request changes.</span>
            </div>
        <?php elseif ($sub && $sub['status'] === 'approved'): ?>
            <div class="panel fade-up" style="padding:20px;border-left:4px solid #10b981;margin-bottom:22px;">
                <strong><i class="mdi mdi-check-circle"></i> Approved</strong><br>
                <span style="color:var(--text-muted);font-size:14px;">Your details are in the planner's workbook. Contact your planner to change anything.</span>
            </div>
        <?php elseif ($sub && $sub['status'] === 'rejected'): ?>
            <div class="panel fade-up" style="padding:20px;border-left:4px solid #ef4444;margin-bottom:22px;">
                <strong><i class="mdi mdi-alert-circle"></i> Changes requested</strong><br>
                <?php if (!empty($sub['admin_note'])): ?>
                    <div style="background:var(--surface-2);padding:12px;border-radius:10px;margin-top:10px;font-size:14px;">
                        <strong style="font-size:11px;text-transform:uppercase;letter-spacing:1.2px;color:var(--text-muted);">Planner's note</strong><br>
                        <?= nl2br(htmlspecialchars($sub['admin_note'])) ?>
                    </div>
                <?php endif; ?>
                <span style="color:var(--text-muted);font-size:13px;display:block;margin-top:8px;">Edit below and resubmit.</span>
            </div>
        <?php endif; ?>

        <form method="post" class="panel fade-up" style="padding:28px;">
            <input type="hidden" name="booking_id" value="<?= $bid ?>">

            <h3 style="margin:0 0 6px;font-size:17px;">Primary contact</h3>
            <p style="color:var(--text-muted);font-size:13px;margin:0 0 18px;">This is the person our planners will coordinate with.</p>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px;">
                <div class="form-group">
                    <label>First name *</label>
                    <input type="text" name="firstname" class="form-control" value="<?= $val('firstname') ?>" <?= $locked?'disabled':'required' ?>>
                </div>
                <div class="form-group">
                    <label>Last name *</label>
                    <input type="text" name="lastname" class="form-control" value="<?= $val('lastname') ?>" <?= $locked?'disabled':'required' ?>>
                </div>
            </div>

            <div class="form-group" style="margin-bottom:16px;">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= $val('email') ?>" disabled>
                <small style="color:var(--text-muted);">Tied to your sign-in — contact your planner to change.</small>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:24px;">
                <div class="form-group">
                    <label>Phone *</label>
                    <input type="tel" name="phone" class="form-control" value="<?= $val('phone') ?>" <?= $locked?'disabled':'required' ?>>
                </div>
                <div class="form-group">
                    <label>City *</label>
                    <input type="text" name="city" class="form-control" value="<?= $val('city') ?>" <?= $locked?'disabled':'required' ?>>
                </div>
            </div>

            <h3 style="margin:0 0 6px;font-size:17px;">About the wedding</h3>
            <p style="color:var(--text-muted);font-size:13px;margin:0 0 18px;">Confirm these are correct — your planner will work from them.</p>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px;">
                <div class="form-group">
                    <label>Bride's name *</label>
                    <input type="text" name="bride" class="form-control" value="<?= $val('bride') ?>" <?= $locked?'disabled':'required' ?>>
                </div>
                <div class="form-group">
                    <label>Groom's name *</label>
                    <input type="text" name="groom" class="form-control" value="<?= $val('groom') ?>" <?= $locked?'disabled':'required' ?>>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px;">
                <div class="form-group">
                    <label>Wedding date *</label>
                    <input type="date" name="wedding_date" class="form-control" value="<?= $val('wedding_date') ?>" <?= $locked?'disabled':'required' ?>>
                </div>
                <div class="form-group">
                    <label>Wedding package *</label>
                    <select name="wedding_type" class="form-control" <?= $locked?'disabled':'required' ?>>
                        <option value="">Choose package…</option>
                        <?php foreach ($types as $t): ?>
                            <option value="<?= (int)$t['id'] ?>" <?= ((int)($prefill['wedding_type'] ?? 0) === (int)$t['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($t['wedding_type']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px;">
                <div class="form-group">
                    <label>Expected guests *</label>
                    <input type="number" min="1" name="expectation_visitor" class="form-control" value="<?= $val('expectation_visitor') ?>" <?= $locked?'disabled':'required' ?>>
                </div>
                <div class="form-group">
                    <label>Preferred ceremony location</label>
                    <input type="text" name="location" class="form-control" value="<?= $val('location') ?>" placeholder="Hotel, address, or landmark" <?= $locked?'disabled':'' ?>>
                </div>
            </div>

            <div class="form-group" style="margin-bottom:22px;">
                <label>Tell us about your wedding</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Theme, traditions, anything your planner should know…" <?= $locked?'disabled':'' ?>><?= $val('description') ?></textarea>
            </div>

            <?php if (!$locked): ?>
                <button type="submit" class="btn btn-primary" style="padding:12px 28px;">
                    <i class="mdi mdi-send"></i> <?= $sub ? 'Resubmit for review' : 'Submit for review' ?>
                </button>
                <a href="my_bookings.php" class="btn" style="margin-left:8px;">Cancel</a>
            <?php endif; ?>
        </form>
    </div>
</section>
<?php include __DIR__ . '/include/footer.php'; ?>
