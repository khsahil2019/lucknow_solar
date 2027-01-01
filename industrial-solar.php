<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
$config = solar_get_live_config();
$solution = solar_find_live_solution_by_route_or_slug('/industrial-solar', 'industrial-solar-solutions');
if (!$solution) {
    http_response_code(404);
    require __DIR__ . '/pages/404.php';
    exit;
}

solar_render_header([
    'title' => $solution['seo_title'],
    'description' => $solution['seo_description'],
    'canonical' => '/industrial-solar',
    'schema_json' => json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $solution['title'] . ' in Lucknow',
        'provider' => ['@type' => 'LocalBusiness', 'name' => $config['brand_name']],
        'description' => $solution['seo_description'],
    ], JSON_UNESCAPED_SLASHES),
]);

solar_render_solution_detail($solution, $config);
solar_render_footer();
?>
