<?php
require_once __DIR__ . '/include/bootstrap.php';

if (portal_is_logged_in()) { header('Location: dashboard.php'); exit; }

$error = '';
$form = [
    'firstname' => trim($_GET['firstname'] ?? ''),
    'lastname'  => trim($_GET['lastname']  ?? ''),
    'email'     => trim($_GET['email']     ?? ''),
    'phone'     => trim($_GET['user_phone'] ?? ''),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['firstname'] = trim($_POST['firstname'] ?? '');
    $form['lastname']  = trim($_POST['lastname']  ?? '');
    $form['email']     = trim($_POST['email']     ?? '');
    $form['phone']     = trim($_POST['phone']     ?? '');
    $password          = (string)($_POST['password'] ?? '');

    if (!$form['firstname'] || !$form['lastname'] || !$form['email'] || !$password) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'That email address looks invalid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif (Accounts::email_exists($form['email'])) {
        $error = 'An account with this email already exists. Please sign in instead.';
    } else {
        try {
            $pdo = app_pdo();
            $pdo->beginTransaction();

            // 1. tblaccounts_detail
            $stmt = $pdo->prepare(
                "INSERT INTO tblaccounts_detail (firstname, lastname, phone, datetime_created)
                 VALUES (:f, :l, :p, NOW())"
            );
            $stmt->execute([':f' => $form['firstname'], ':l' => $form['lastname'], ':p' => $form['phone']]);
            $detail_id = (int)$pdo->lastInsertId();

            // 2. tblaccounts — uses user_id as linking key matching tblaccounts_detail.id
            $stmt = $pdo->prepare(
                "INSERT INTO tblaccounts (user_id, user_email, user_password, access_level)
                 VALUES (:uid, :e, :p, '1')"
            );
            $stmt->execute([':uid' => $detail_id, ':e' => $form['email'], ':p' => md5($password)]);

            // Backfill user_id on detail row so later lookups work both ways
            $pdo->prepare("UPDATE tblaccounts_detail SET user_id = :uid WHERE id = :id")
                ->execute([':uid' => $detail_id, ':id' => $detail_id]);

            $pdo->commit();

            // Auto-login
            $acct = (object)['user_id' => $detail_id, 'user_email' => $form['email']];
            $det  = (object)['firstname' => $form['firstname'], 'lastname' => $form['lastname']];
            portal_login_user($acct, $det);
            portal_flash('Welcome aboard! Start by exploring our venues.', 'success');
            header('Location: dashboard.php'); exit;
        } catch (Throwable $e) {
            if (app_pdo()->inTransaction()) app_pdo()->rollBack();
            $error = 'Signup failed. Please try again. (' . htmlspecialchars($e->getMessage()) . ')';
        }
    }
}

$page_title = 'Create your account — WMPS';
$active = 'signup';
include __DIR__ . '/include/header.php';
?>
<div class="auth-shell">
    <div class="auth-card fade-up">
        <h2>Create your account</h2>
        <div class="subtitle">Browse venues, check availability, and request your wedding date in minutes.</div>

        <?php if ($error): ?><div class="alert alert-error"><i class="mdi mdi-alert-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

        <form method="post" novalidate>
            <div class="form-row">
                <div class="form-group">
                    <label>First name</label>
                    <input type="text" name="firstname" class="form-control" value="<?= htmlspecialchars($form['firstname']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Last name</label>
                    <input type="text" name="lastname" class="form-control" value="<?= htmlspecialchars($form['lastname']) ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($form['email']) ?>" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($form['phone']) ?>" placeholder="Optional">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required minlength="6" placeholder="At least 6 characters">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Create account</button>
        </form>

        <div class="alt">Already have an account? <a href="login.php">Sign in</a></div>
    </div>
</div>
<?php include __DIR__ . '/include/footer.php'; ?>
