<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/layout.php';
$config = solar_get_live_config();

solar_render_header([
    'title' => 'Page Not Found | ' . $config['brand_name'],
    'description' => 'The requested page could not be found on ' . $config['brand_name'] . '.',
]);
?>

<section class="section">
  <div class="container" style="max-width:40rem; text-align:center; padding-block:3rem;">
    <span class="icon-box icon-box--amber" style="width:4rem; height:4rem; margin-inline:auto;">
      <?= solar_icon('sun', 'icon-md') ?>
    </span>
    <h1 class="mt-6" style="font-size:2.2rem;">Page Not Found</h1>
    <p class="mt-4" style="color:var(--text-muted);">
      The solar page or guide you requested could not be found. Explore our solar solutions or return to the <?= e($config['brand_name']) ?> homepage.
    </p>
    <div class="mt-8" style="display:flex; justify-content:center; flex-wrap:wrap; gap:0.8rem;">
      <a href="<?= e(solar_url('/')) ?>" class="btn btn--navy">
        <?= solar_icon('arrow-left', 'icon-sm') ?> Back to Home
      </a>
      <a href="<?= e(solar_url('/contact')) ?>" class="btn btn--solar">Contact <?= e($config['brand_name']) ?></a>
    </div>
  </div>
</section>

<?php solar_render_footer(); ?>
