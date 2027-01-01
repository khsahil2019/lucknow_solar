<?php
declare(strict_types=1);

header('Content-Type: application/xml; charset=utf-8');
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/helpers.php';
$config = solar_get_live_config();
$base = rtrim($config['domain'], '/');

$urls = [
    ['loc' => $base . '/', 'priority' => '1.0', 'freq' => 'weekly'],
    ['loc' => $base . '/about', 'priority' => '0.8', 'freq' => 'monthly'],
    ['loc' => $base . '/residential-solar', 'priority' => '0.9', 'freq' => 'monthly'],
    ['loc' => $base . '/commercial-solar', 'priority' => '0.9', 'freq' => 'monthly'],
    ['loc' => $base . '/industrial-solar', 'priority' => '0.9', 'freq' => 'monthly'],
    ['loc' => $base . '/solar-calculator', 'priority' => '0.9', 'freq' => 'monthly'],
    ['loc' => $base . '/government-subsidy', 'priority' => '0.9', 'freq' => 'monthly'],
    ['loc' => $base . '/projects', 'priority' => '0.8', 'freq' => 'monthly'],
    ['loc' => $base . '/blog', 'priority' => '0.8', 'freq' => 'weekly'],
    ['loc' => $base . '/contact', 'priority' => '0.9', 'freq' => 'monthly'],
    ['loc' => $base . '/privacy-policy', 'priority' => '0.4', 'freq' => 'yearly'],
    ['loc' => $base . '/terms-and-conditions', 'priority' => '0.4', 'freq' => 'yearly'],
];

foreach (solar_get_solutions() as $sol) {
    $urls[] = ['loc' => $base . '/solutions/' . $sol['slug'], 'priority' => '0.8', 'freq' => 'monthly'];
}
foreach (solar_get_blog_posts() as $post) {
    $urls[] = ['loc' => $base . '/blog/' . $post['slug'], 'priority' => '0.7', 'freq' => 'monthly'];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . e($u['loc']) . "</loc>\n";
    echo '    <changefreq>' . e($u['freq']) . "</changefreq>\n";
    echo '    <priority>' . e($u['priority']) . "</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
