<?php
declare(strict_types=1);

/**
 * Escapes text safely for HTML output.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Detects whether the site is mounted at domain root or a subdirectory (e.g. /lucknowsolar in XAMPP).
 */
function solar_base_path(): string
{
    static $basePath = null;
    if ($basePath !== null) {
        return $basePath;
    }

    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $rootDir = realpath(dirname(__DIR__));
    $scriptDir = $scriptName ? dirname($scriptName) : '';

    // Normalize root-level vs subfolder mounts cleanly
    if ($scriptName !== '' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') !== false) {
        $scriptRealDir = dirname(realpath($_SERVER['SCRIPT_FILENAME']));
        if ($rootDir && str_starts_with($scriptRealDir, $rootDir)) {
            $relSubdir = trim(str_replace('\\', '/', substr($scriptRealDir, strlen($rootDir))), '/');
            $webDir = trim(str_replace('\\', '/', $scriptDir), '/');
            if ($relSubdir !== '' && str_ends_with($webDir, $relSubdir)) {
                $webDir = trim(substr($webDir, 0, strlen($webDir) - strlen($relSubdir)), '/');
            }
            $basePath = $webDir !== '' ? '/' . $webDir : '';
            return $basePath;
        }
    }

    $basePath = '';
    return $basePath;
}

/**
 * Returns an internal URL respecting subdirectory hosting or clean routing.
 */
function solar_url(string $path = '/'): string
{
    $base = solar_base_path();
    if ($path === '/' || $path === '') {
        return $base === '' ? '/' : $base . '/';
    }
    if (str_starts_with($path, '#')) {
        return $path;
    }
    return $base . '/' . ltrim($path, '/');
}

function solar_asset(string $path): string
{
    return solar_url('/assets/' . ltrim($path, '/'));
}

function solar_whatsapp_url(array $config, ?string $customMessage = null): string
{
    $msg = $customMessage ?: $config['contact']['whatsapp_prefill'];
    return 'https://wa.me/' . rawurlencode($config['contact']['whatsapp_number']) . '?text=' . rawurlencode($msg);
}

function solar_current_route(): string
{
    if (!empty($_SERVER['REQUEST_URI'])) {
        $uriPath = parse_url((string) $_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
        $base = solar_base_path();
        if ($base !== '' && str_starts_with($uriPath, $base)) {
            $uriPath = substr($uriPath, strlen($base)) ?: '/';
        }
        return '/' . trim($uriPath, '/');
    }
    return '/';
}

function solar_is_active_route(string $target): bool
{
    $current = solar_current_route();
    $normalizedTarget = '/' . trim($target, '/');

    if ($normalizedTarget === '/') {
        return $current === '/' || $current === '/index.php';
    }

    $withoutPhp = preg_replace('/\.php$/', '', $current) ?: '/';
    if ($normalizedTarget === '/blog') {
        return str_starts_with($withoutPhp, '/blog');
    }
    return $withoutPhp === $normalizedTarget;
}

function solar_is_solutions_active(): bool
{
    $current = preg_replace('/\.php$/', '', solar_current_route()) ?: '/';
    return str_starts_with($current, '/solutions')
        || str_starts_with($current, '/solution')
        || in_array($current, ['/residential-solar', '/commercial-solar', '/industrial-solar'], true);
}
