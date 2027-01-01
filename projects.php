<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
$config = solar_get_live_config();

solar_render_header([
    'title' => 'Solar Projects & Installation Gallery in Lucknow | SOLAR LUCKNOW',
    'description' => 'Browse sample residential, commercial, and industrial solar panel installation concepts designed for Lucknow homes, offices, schools, and factories.',
    'canonical' => '/projects',
]);

solar_render_page_hero([
    'badge' => 'Portfolio Showcase (Design Placeholders)',
    'title' => 'Our Solar Projects & System Showcase',
    'subtitle' => 'Filter sample residential, commercial, and industrial rooftop solar configurations tailored for Lucknow neighborhoods and surrounding industrial corridors.',
    'image' => 'images/solar-farm-aerial.jpg',
    'image_alt' => 'Aerial view of modern solar panel array',
    'breadcrumbs' => [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Our Projects'],
    ],
]);
?>

<section class="section">
  <div class="container">
    <?php solar_render_project_gallery('/projects'); ?>
  </div>
</section>

<?php
solar_render_cta_banner($config, [
    'source_page' => '/projects',
    'title' => 'Want a Custom Rooftop Layout for Your Property?',
    'subtitle' => 'Book a free physical site inspection in Lucknow to receive a shadow-checked engineering layout tailored to your exact terrace or shed roof.',
]);
solar_render_footer();
?>
