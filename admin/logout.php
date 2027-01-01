<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    solar_verify_csrf($_POST['csrf_token'] ?? null);
    solar_logout_admin();
}

header('Location: ' . solar_url('/admin/login'));
exit;
