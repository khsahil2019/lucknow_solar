<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
$config = solar_get_live_config();
$projectsAll = solar_get_projects();
$realGeoCount = count(array_filter($projectsAll, fn ($p) => empty($p['is_placeholder'])));
$siteCountLabel = $realGeoCount > 0 ? $realGeoCount . ' GPS-Verified Sites' : 'Lucknow & UP Portfolio';

solar_render_header([
    'title' => 'Solar Projects & Geographical Map Gallery in Lucknow | ' . $config['brand_name'],
    'description' => 'Explore completed solar installations across Lucknow — Indira Nagar, Aliganj, Jankipuram, Vikas Nagar, Rajajipuram, Dubagga, BKT, Sadrauna, and Mohanlalganj — pinned on an interactive geographical map with real GPS site photos.',
    'canonical' => '/projects',
]);

solar_render_page_hero([
    'badge' => 'Field Installation Portfolio · ' . $siteCountLabel,
    'title' => 'Where Our Solar Work Stands Across Lucknow',
    'subtitle' => 'Inspect geotagged field installation photos with exact GPS coordinates, locality PIN codes, and an interactive geographical map of work completed across Lucknow & Uttar Pradesh.',
    'image' => $projectsAll[0]['image'] ?? 'images/solar-farm-aerial.jpg',
    'image_alt' => $projectsAll[0]['image_alt'] ?? 'Rooftop solar array installed in Lucknow',
    'breadcrumbs' => [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Our Projects & Field Map'],
    ],
]);
?>

<section class="section">
  <div class="container">
    <?php solar_render_project_gallery('/projects', 0); ?>
  </div>
</section>

<?php
solar_render_cta_banner($config, [
    'source_page' => '/projects',
    'title' => 'Want Our Team on Your Lucknow Rooftop Next?',
    'subtitle' => 'Book a free physical site inspection in any Lucknow locality to get a custom height, shadow-checked structure design and net-metering quote.',
]);
solar_render_footer();
?>
