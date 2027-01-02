<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/icons.php';

if (solar_current_admin()) {
    header('Location: ' . solar_url('/admin'));
    exit;
}

$error = '';
$usernameVal = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    solar_verify_csrf($_POST['csrf_token'] ?? null);
    $usernameVal = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($usernameVal === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } elseif (solar_attempt_login($usernameVal, $password)) {
        header('Location: ' . solar_url('/admin'));
        exit;
    } else {
        usleep(300000);
        $error = 'Invalid admin username or password.';
    }
}

$csrf = solar_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Admin Login | LUCKNOW SOLAR (lucknowsolar.in)</title>
  <link rel="icon" type="image/svg+xml" href="<?= e(solar_asset('images/favicon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(solar_asset('css/admin.css')) ?>">
</head>
<body class="admin-body admin-login-page">
  <main class="login-card">
    <div class="login-card__brand">
      <span class="login-card__badge"><?= solar_icon('sun', 'icon-md') ?></span>
      <div>
        <h1>LUCKNOW SOLAR</h1>
        <p class="login-card__sub">lucknowsolar.in · Easy Admin Panel</p>
      </div>
    </div>

    <?php if ($error !== ''): ?>
      <div role="alert" class="adm-banner adm-banner--error" style="margin-bottom:1rem;">
        <span><?= e($error) ?></span>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= e(solar_url('/admin/login')) ?>" class="adm-form">
      <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

      <div class="adm-field">
        <label for="login-username">Username</label>
        <input
          id="login-username"
          name="username"
          type="text"
          required
          autocomplete="username"
          value="<?= e($usernameVal) ?>"
          placeholder="admin"
          class="adm-input"
        >
      </div>

      <div class="adm-field">
        <label for="login-password">Password</label>
        <input
          id="login-password"
          name="password"
          type="password"
          required
          autocomplete="current-password"
          placeholder="••••••••••••"
          class="adm-input"
        >
      </div>

      <button type="submit" class="adm-btn adm-btn--solar" style="width:100%; min-height:48px;">
        Sign In to Admin Panel
      </button>
    </form>

    <p class="adm-hint" style="margin-top:1.15rem; text-align:center;">
      <a href="<?= e(solar_url('/')) ?>" style="font-weight:700; color:var(--adm-green-800);">← Back to lucknowsolar.in Website</a>
    </p>
  </main>
</body>
</html>
