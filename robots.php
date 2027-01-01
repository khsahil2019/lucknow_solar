<?php
declare(strict_types=1);

header('Content-Type: text/plain; charset=utf-8');
require_once __DIR__ . '/includes/data.php';
$config = solar_get_live_config();
$base = rtrim($config['domain'], '/');

echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /api/\n";
echo "Disallow: /admin/\n";
echo "Disallow: /config/\n";
echo "Disallow: /data/\n";
echo "Disallow: /includes/\n";
echo "Sitemap: {$base}/sitemap.xml\n";
