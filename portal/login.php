<?php
require_once __DIR__ . '/include/bootstrap.php';

if (portal_is_logged_in()) { header('Location: dashboard.php'); exit; }

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    if (!$email || !$password) {
        $error = 'Please enter your email and password.';
    } else {
        $account = Accounts::login_user($email, $password);
        if ($account) {
            // Fetch profile detail for the display name
            $detail = Account_Details::find_by_user_id($account->user_id);
            portal_login_user($account, $detail);
            header('Location: dashboard.php'); exit;
        } else {
            $error = 'Email or password is incorrect.';
        }
    }
}

$page_title = 'Sign in — Wedded';
include __DIR__ . '/include/header.php';
?>
<div class="auth-shell">
    <div class="auth-card fade-up">
        <h2>Welcome back</h2>
        <div class="subtitle">Sign in to view venues and manage your bookings.</div>

        <?= portal_render_flash() ?>
        <?php if ($error): ?><div class="alert alert-error"><i class="mdi mdi-alert-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

        <form method="post" novalidate>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Sign in</button>
        </form>

        <div class="alt">New here? <a href="signup.php">Create an account</a></div>
    </div>
</div>
<?php include __DIR__ . '/include/footer.php'; ?>
