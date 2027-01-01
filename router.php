<?php
declare(strict_types=1);

/**
 * Built-in PHP development server router (`php -S 127.0.0.1:8080 router.php`).
 * Mirrors .htaccess clean SEO URL rewrites and blocks private folders.
 */
$uriPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';

// Block sensitive directories/files even on dev server
if (
    preg_match('#^/(config|data|includes|pages|admin/includes|admin/views)(/|$)#', $uriPath)
    || preg_match('#^/(database\.sql|router\.php|README\.md|\.htaccess)$#', $uriPath)
) {
    http_response_code(403);
    exit('Forbidden');
}

// Serve static assets directly
$fullPath = __DIR__ . $uriPath;
if ($uriPath !== '/' && is_file($fullPath)) {
    return false;
}

$staticRoutes = [
    '/' => __DIR__ . '/index.php',
    '/index.php' => __DIR__ . '/index.php',
    '/about' => __DIR__ . '/about.php',
    '/about.php' => __DIR__ . '/about.php',
    '/residential-solar' => __DIR__ . '/residential-solar.php',
    '/residential-solar.php' => __DIR__ . '/residential-solar.php',
    '/commercial-solar' => __DIR__ . '/commercial-solar.php',
    '/commercial-solar.php' => __DIR__ . '/commercial-solar.php',
    '/industrial-solar' => __DIR__ . '/industrial-solar.php',
    '/industrial-solar.php' => __DIR__ . '/industrial-solar.php',
    '/solar-calculator' => __DIR__ . '/solar-calculator.php',
    '/solar-calculator.php' => __DIR__ . '/solar-calculator.php',
    '/government-subsidy' => __DIR__ . '/government-subsidy.php',
    '/government-subsidy.php' => __DIR__ . '/government-subsidy.php',
    '/projects' => __DIR__ . '/projects.php',
    '/projects.php' => __DIR__ . '/projects.php',
    '/blog' => __DIR__ . '/blog.php',
    '/blog.php' => __DIR__ . '/blog.php',
    '/contact' => __DIR__ . '/contact.php',
    '/contact.php' => __DIR__ . '/contact.php',
    '/privacy-policy' => __DIR__ . '/privacy-policy.php',
    '/privacy-policy.php' => __DIR__ . '/privacy-policy.php',
    '/terms-and-conditions' => __DIR__ . '/terms-and-conditions.php',
    '/terms-and-conditions.php' => __DIR__ . '/terms-and-conditions.php',
    '/admin' => __DIR__ . '/admin/index.php',
    '/admin/index.php' => __DIR__ . '/admin/index.php',
    '/admin/login' => __DIR__ . '/admin/login.php',
    '/admin/login.php' => __DIR__ . '/admin/login.php',
    '/admin/logout' => __DIR__ . '/admin/logout.php',
    '/admin/logout.php' => __DIR__ . '/admin/logout.php',
    '/admin/export-enquiries.php' => __DIR__ . '/admin/export-enquiries.php',
    '/api/enquiries' => __DIR__ . '/api/enquiries.php',
    '/api/enquiries.php' => __DIR__ . '/api/enquiries.php',
    '/api/health' => __DIR__ . '/api/health.php',
    '/api/health.php' => __DIR__ . '/api/health.php',
    '/sitemap.xml' => __DIR__ . '/sitemap.php',
    '/robots.txt' => __DIR__ . '/robots.php',
];

$normalized = $uriPath === '/' ? '/' : rtrim($uriPath, '/');
if (isset($staticRoutes[$normalized])) {
    require $staticRoutes[$normalized];
    return true;
}

if (preg_match('#^/solutions/([a-z0-9-]+)$#', $normalized, $matches)) {
    $_GET['slug'] = $matches[1];
    require __DIR__ . '/solution.php';
    return true;
}

if (preg_match('#^/blog/([a-z0-9-]+)$#', $normalized, $matches)) {
    $_GET['slug'] = $matches[1];
    require __DIR__ . '/blog-post.php';
    return true;
}

if ($normalized === '/solution' || $normalized === '/solution.php') {
    require __DIR__ . '/solution.php';
    return true;
}

if ($normalized === '/blog-post' || $normalized === '/blog-post.php') {
    require __DIR__ . '/blog-post.php';
    return true;
}

http_response_code(404);
require __DIR__ . '/pages/404.php';
return true;
