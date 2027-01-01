<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/admin-ui.php';
require_once __DIR__ . '/includes/actions.php';

$admin = solar_require_admin();
solar_admin_handle_post($admin);

$tabs = [
    'overview' => 'Dashboard Overview',
    'enquiries' => 'Customer Enquiries',
    'brand' => 'Brand, Contact & SEO',
    'homepage' => 'Hero, Stats, Why Choose & About',
    'calculator' => 'Solar Calculator Rates',
    'solutions' => 'Solar Solutions (Services)',
    'projects' => 'Projects Gallery',
    'testimonials' => 'Customer Testimonials',
    'subsidy' => 'Government Subsidy & FAQs',
    'blog' => 'Blog & Guides',
    'legal' => 'Privacy Policy & Terms',
    'media' => 'Media Library',
    'security' => 'Admin Account & Security',
];

$tab = (string) ($_GET['tab'] ?? 'overview');
if (!isset($tabs[$tab])) {
    $tab = 'overview';
}

$allEnquiries = solar_list_enquiries(500);
$newLeadsCount = count(array_filter($allEnquiries, fn ($e) => ($e['status'] ?? 'new') === 'new'));
$config = solar_get_live_config();
$mediaAssets = solar_list_media_assets();
$csrf = solar_csrf_token();

solar_admin_render_header($admin, $tab, $tabs[$tab], $newLeadsCount);

require __DIR__ . '/views/' . $tab . '.php';

solar_admin_render_footer($mediaAssets);
