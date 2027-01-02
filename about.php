<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
$config = solar_get_live_config();
$about = $config['about'];

solar_render_header([
    'title' => 'About Us | Solar Energy Company in Lucknow | ' . $config['brand_name'],
    'description' => 'Learn about ' . $config['brand_name'] . '—our mission to bring clean, transparent, and dependable rooftop solar systems to homes, businesses, and industries in Lucknow, Uttar Pradesh.',
    'canonical' => '/about',
]);

solar_render_page_hero([
    'badge' => $about['hero_badge'],
    'title' => $about['hero_title'],
    'subtitle' => $about['hero_subtitle'],
    'image' => $about['team_image'],
    'image_alt' => $about['team_image_alt'],
    'breadcrumbs' => [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'About Us'],
    ],
]);
?>

<section class="section">
  <div class="container">
    <div class="about-split">
      <div>
        <span class="eyebrow"><?= e($about['intro_eyebrow']) ?></span>
        <h2 class="mt-4"><?= e($about['intro_heading']) ?></h2>
        <p class="lead-p"><?= e($about['intro_p1']) ?></p>
        <p class="lead-p"><?= e($about['intro_p2']) ?></p>

        <div class="area-chips">
          <?php foreach (array_slice($config['service_areas'], 0, 8) as $area): ?>
            <span class="area-chip"><?= e($area) ?></span>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="about-media">
        <img
          src="<?= e(solar_asset($about['team_image'])) ?>"
          alt="<?= e($about['team_image_alt']) ?>"
          width="1200"
          height="675"
        >
      </div>
    </div>

    <div class="cards-grid cards-grid--2 mt-12">
      <div class="info-card" style="background: var(--surface-cream);">
        <span class="icon-box icon-box--navy"><?= solar_icon('compass', 'icon-md') ?></span>
        <h3 class="mt-4"><?= e($about['mission_title']) ?></h3>
        <p class="mt-4"><?= e($about['mission_text']) ?></p>
      </div>

      <div class="info-card" style="background: var(--surface-cream);">
        <span class="icon-box icon-box--mint"><?= solar_icon('award', 'icon-md') ?></span>
        <h3 class="mt-4"><?= e($about['vision_title']) ?></h3>
        <p class="mt-4"><?= e($about['vision_text']) ?></p>
      </div>

      <div class="info-card">
        <span class="icon-box icon-box--mint"><?= solar_icon('shield-check', 'icon-md') ?></span>
        <h3 class="mt-4">Our Commitment to Quality</h3>
        <ul class="check-list">
          <?php foreach ($about['quality_points'] as $pt): ?>
            <li><?= solar_icon('check-circle', 'icon-sm text-green') ?><span><?= e($pt) ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="info-card">
        <span class="icon-box icon-box--amber"><?= solar_icon('heart-handshake', 'icon-md') ?></span>
        <h3 class="mt-4">Our Approach to Customer Satisfaction</h3>
        <ul class="check-list">
          <?php foreach ($about['approach_points'] as $pt): ?>
            <li><?= solar_icon('check-circle', 'icon-sm text-green') ?><span><?= e($pt) ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>

<?php
solar_render_why_choose();
solar_render_how_it_works();
solar_render_cta_banner($config, [
    'source_page' => '/about',
    'title' => 'Speak Directly With Our Lucknow Solar Engineering Desk',
    'subtitle' => 'Book a no-obligation rooftop inspection to check shadow-free capacity, structure options, and net-metering readiness.',
]);
solar_render_footer();
?>
