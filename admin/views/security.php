<?php
declare(strict_types=1);
?>

<div class="adm-card" style="max-width:42rem;">
  <div class="adm-card__head">
    <div>
      <h2>Admin Account &amp; Password</h2>
      <p>Update your login username, display name, or password securely (stored with bcrypt/Argon2 password hashing).</p>
    </div>
  </div>

  <form method="POST" action="<?= e(solar_admin_tab_url('security')) ?>" class="adm-form">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    <input type="hidden" name="action" value="update_admin_account">

    <div class="adm-grid adm-grid--2">
      <div class="adm-field">
        <label for="sec-user">Admin Username</label>
        <input id="sec-user" name="username" type="text" required value="<?= e($admin['username']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="sec-name">Display Name</label>
        <input id="sec-name" name="display_name" type="text" required value="<?= e($admin['display_name']) ?>" class="adm-input">
      </div>
    </div>

    <div class="adm-field">
      <label for="sec-cur">Current Password * (required to save changes)</label>
      <input id="sec-cur" name="current_password" type="password" required autocomplete="current-password" class="adm-input">
    </div>

    <div class="adm-field">
      <label for="sec-new">New Password (leave blank to keep current password; min 8 chars)</label>
      <input id="sec-new" name="new_password" type="password" minlength="8" autocomplete="new-password" class="adm-input">
    </div>

    <div>
      <button type="submit" class="adm-btn adm-btn--primary">Update Admin Credentials</button>
    </div>
  </form>

  <div class="sub-card mt-6">
    <h3>System Diagnostics</h3>
    <p class="adm-hint">
      Database Driver: <strong><?= e(strtoupper(solar_db_driver())) ?></strong> · PHP Version: <strong><?= e(PHP_VERSION) ?></strong><br>
      Last Login: <strong><?= e($admin['last_login_at'] ?: 'Current session') ?></strong>
    </p>
  </div>
</div>
