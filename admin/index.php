<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/admin-ui.php';
require_once __DIR__ . '/includes/actions.php';

$admin = solar_require_admin();
solar_admin_handle_post($admin);

$tabs = [
    'overview' => 'Quick Dashboard',
    'enquiries' => 'Customer Leads',
    'brand' => 'Phone, Email, Domain & Address',
    'homepage' => 'Homepage Banner & Stats',
    'projects' => 'Projects Gallery & Geo Map',
    'calculator' => 'Solar Calculator Rates',
    'solutions' => 'Solar Services',
    'testimonials' => 'Customer Reviews',
    'subsidy' => 'Government Subsidy & FAQs',
    'blog' => 'Blog & Guides',
    'legal' => 'Privacy Policy & Terms',
    'media' => 'Photos Library',
    'security' => 'Admin Password & Security',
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

$editParam = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$isNewParam = !empty($_GET['new']);
$validItemEdit = false;

if ($isNewParam && in_array($tab, ['projects', 'testimonials', 'solutions', 'blog'], true)) {
    $validItemEdit = true;
} elseif ($editParam > 0) {
    if ($tab === 'projects') {
        foreach (solar_get_projects(true) as $row) {
            if ($row['id'] === $editParam) { $validItemEdit = true; break; }
        }
    } elseif ($tab === 'solutions') {
        $validItemEdit = solar_find_live_solution_by_id($editParam) !== null;
    } elseif ($tab === 'testimonials') {
        foreach (solar_get_testimonials(true) as $row) {
            if ($row['id'] === $editParam) { $validItemEdit = true; break; }
        }
    } elseif ($tab === 'blog') {
        foreach (solar_get_blog_posts(true) as $row) {
            if ($row['id'] === $editParam) { $validItemEdit = true; break; }
        }
    }
}

$previewRoutes = [
    'brand' => '/contact',
    'homepage' => '/',
    'calculator' => '/solar-calculator',
    'projects' => '/projects',
    'testimonials' => '/',
    'solutions' => '/',
    'subsidy' => '/government-subsidy',
    'blog' => '/blog',
    'legal' => '/privacy-policy',
];

$showSplitPreview = in_array($tab, ['brand', 'homepage', 'calculator', 'subsidy', 'legal'], true) || $validItemEdit;

solar_admin_render_header($admin, $tab, $tabs[$tab], $newLeadsCount, $previewRoutes[$tab] ?? '/');

if ($showSplitPreview) {
    echo '<div class="adm-split-workspace">';
    echo '<div class="adm-split-editor">';
    require __DIR__ . '/views/' . $tab . '.php';
    echo '</div>';
    echo '<aside class="adm-split-preview" aria-label="Live Website Preview">';
    solar_admin_render_live_preview($tab, $config, $previewRoutes[$tab] ?? '/');
    echo '</aside>';
    echo '</div>';
} else {
    require __DIR__ . '/views/' . $tab . '.php';
}

solar_admin_render_footer($mediaAssets);
