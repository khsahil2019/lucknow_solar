<?php
declare(strict_types=1);

require_once __DIR__ . '/data.php';
require_once __DIR__ . '/cms.php';
require_once __DIR__ . '/helpers.php';

function solar_start_admin_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    session_name('SOLAR_LUCKNOW_ADMIN');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

function solar_csrf_token(): string
{
    solar_start_admin_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['csrf_token'];
}

function solar_verify_csrf(?string $token): void
{
    solar_start_admin_session();
    $sessionToken = (string) ($_SESSION['csrf_token'] ?? '');
    if ($sessionToken === '' || !$token || !hash_equals($sessionToken, $token)) {
        http_response_code(403);
        exit('Security check failed (invalid CSRF token). Please go back, refresh, and try again.');
    }
}

function solar_current_admin(): ?array
{
    solar_start_admin_session();
    solar_cms_bootstrap();

    $adminId = (int) ($_SESSION['admin_user_id'] ?? 0);
    if ($adminId <= 0) {
        return null;
    }

    $pdo = solar_get_db();
    $stmt = $pdo->prepare('SELECT id, username, display_name, is_default_password, last_login_at FROM admin_users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $adminId]);
    $user = $stmt->fetch();
    if (!$user) {
        unset($_SESSION['admin_user_id']);
        return null;
    }
    return $user;
}

function solar_require_admin(): array
{
    $user = solar_current_admin();
    if (!$user) {
        header('Location: ' . solar_url('/admin/login'));
        exit;
    }
    return $user;
}

function solar_attempt_login(string $username, string $password): bool
{
    solar_start_admin_session();
    solar_cms_bootstrap();

    $pdo = solar_get_db();
    $stmt = $pdo->prepare('SELECT * FROM admin_users WHERE username = :u LIMIT 1');
    $stmt->execute([':u' => trim($username)]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, (string) $user['password_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['admin_user_id'] = (int) $user['id'];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    $upd = $pdo->prepare('UPDATE admin_users SET last_login_at = :t WHERE id = :id');
    $upd->execute([
        ':t' => gmdate('Y-m-d\TH:i:s\Z'),
        ':id' => (int) $user['id'],
    ]);

    return true;
}

function solar_logout_admin(): void
{
    solar_start_admin_session();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'] ?? '',
            $params['secure'] ?? false,
            $params['httponly'] ?? true
        );
    }
    session_destroy();
}

function solar_update_admin_credentials(
    int $adminId,
    string $newUsername,
    string $displayName,
    string $currentPassword,
    ?string $newPassword = null
): array {
    solar_cms_bootstrap();
    $pdo = solar_get_db();

    $stmt = $pdo->prepare('SELECT * FROM admin_users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $adminId]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($currentPassword, (string) $user['password_hash'])) {
        return ['ok' => false, 'error' => 'Current password does not match.'];
    }

    $cleanUser = trim($newUsername);
    if (!preg_match('/^[a-zA-Z0-9._-]{3,40}$/', $cleanUser)) {
        return ['ok' => false, 'error' => 'Username must be 3–40 letters, numbers, dots, underscores, or hyphens.'];
    }

    $cleanName = trim($displayName) ?: 'SOLAR LUCKNOW Admin';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    if ($newPassword !== null && $newPassword !== '') {
        if (strlen($newPassword) < 8) {
            return ['ok' => false, 'error' => 'New password must be at least 8 characters long.'];
        }
        $upd = $pdo->prepare('
            UPDATE admin_users
            SET username = :u, display_name = :d, password_hash = :h, is_default_password = 0, updated_at = :up
            WHERE id = :id
        ');
        $upd->execute([
            ':u' => $cleanUser,
            ':d' => $cleanName,
            ':h' => password_hash($newPassword, PASSWORD_DEFAULT),
            ':up' => $now,
            ':id' => $adminId,
        ]);
    } else {
        $upd = $pdo->prepare('
            UPDATE admin_users
            SET username = :u, display_name = :d, updated_at = :up
            WHERE id = :id
        ');
        $upd->execute([
            ':u' => $cleanUser,
            ':d' => $cleanName,
            ':up' => $now,
            ':id' => $adminId,
        ]);
    }

    return ['ok' => true];
}
