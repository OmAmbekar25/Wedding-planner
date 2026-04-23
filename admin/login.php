<?php include_once 'include/init.php'; ?>
<?php
    $error = '';
    $email = '';

    if (isset($_POST['login'])) {
        $email    = trim($_POST['input_email'] ?? '');
        $password = (string)($_POST['input_password'] ?? '');
        $logged = Users::user_account_login($email, $password);
        if ($logged) {
            $session->login($logged);
            redirect_to("dashboard.php");
        } else {
            $error = 'Email or password is incorrect.';
        }
    }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin sign in — WMPS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link href="https://cdn.materialdesignicons.com/5.4.55/css/materialdesignicons.min.css" rel="stylesheet">
<link href="../portal/assets/portal.css" rel="stylesheet">
<style>
    .admin-badge {
        display:inline-flex; align-items:center; gap:6px;
        padding:5px 12px; border-radius:999px;
        background:rgba(99,102,241,0.1); color:var(--brand-1);
        font-size:11px; font-weight:600; letter-spacing:1.2px; text-transform:uppercase;
        margin-bottom:14px;
    }
    .auth-shell { min-height:100vh; }
    .auth-card .brand-mark-lg {
        width:56px; height:56px; border-radius:16px;
        background:linear-gradient(135deg,#6366f1,#ec4899); color:#fff;
        display:grid; place-items:center; margin:0 auto 18px;
        font-family:'Playfair Display', serif; font-size:24px; font-weight:700;
        box-shadow:0 10px 28px rgba(99,102,241,0.3);
    }
    .auth-card .back-link {
        display:inline-block; margin-top:16px; color:var(--text-muted);
        font-size:13px; text-decoration:none;
    }
    .auth-card .back-link:hover { color:var(--brand-1); }

    .back-btn {
        position:fixed; top:20px; left:20px; z-index:90;
        display:inline-flex; align-items:center; gap:6px;
        padding:8px 14px; border-radius:999px;
        background:#fff; color:var(--text); text-decoration:none;
        border:1px solid var(--border); box-shadow:0 4px 14px rgba(0,0,0,0.06);
        font-size:13px; font-weight:500;
        transition:all 200ms var(--ease);
    }
    .back-btn:hover { transform:translateX(-2px); color:var(--brand-1); box-shadow:0 6px 18px rgba(99,102,241,0.15); }
    .back-btn i { font-size:18px; }
</style>
</head>
<body>

<a href="../index.php" class="back-btn">
    <i class="mdi mdi-arrow-left"></i> Back
</a>

<div class="auth-shell">
    <div class="auth-card fade-up">
        <div style="text-align:center;">
            <div class="brand-mark-lg">W</div>
            <div class="admin-badge"><i class="mdi mdi-shield-account"></i> Administrator</div>
        </div>
        <h2>Admin sign in</h2>
        <div class="subtitle">Access the WMPS planner workspace.</div>

        <?php if ($error): ?>
            <div class="alert alert-error"><i class="mdi mdi-alert-circle"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="input_email" class="form-control" value="<?= htmlspecialchars($email) ?>" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="input_password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary btn-block">Sign in</button>
        </form>

        <div class="alt" style="text-align:center;">
            <a href="../index.php" class="back-link"><i class="mdi mdi-arrow-left"></i> Back to main site</a>
        </div>
    </div>
</div>

</body>
</html>
