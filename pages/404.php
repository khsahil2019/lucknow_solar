<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/layout.php';

solar_render_header([
    'title' => 'Page Not Found | SOLAR LUCKNOW',
    'description' => 'The requested page could not be found on SOLAR LUCKNOW.',
]);
?>

<section class="section">
  <div class="container" style="max-width:40rem; text-align:center; padding-block:3rem;">
    <span class="icon-box icon-box--amber" style="width:4rem; height:4rem; margin-inline:auto;">
      <?= solar_icon('sun', 'icon-md') ?>
    </span>
    <h1 class="mt-6" style="font-size:2.2rem;">Page Not Found</h1>
    <p class="mt-4" style="color:var(--text-muted);">
      The solar page or guide you requested could not be found. Explore our solar solutions or return to the SOLAR LUCKNOW homepage.
    </p>
    <div class="mt-8" style="display:flex; justify-content:center; flex-wrap:wrap; gap:0.8rem;">
      <a href="<?= e(solar_url('/')) ?>" class="btn btn--navy">
        <?= solar_icon('arrow-left', 'icon-sm') ?> Back to Home
      </a>
      <a href="<?= e(solar_url('/contact')) ?>" class="btn btn--solar">Contact SOLAR LUCKNOW</a>
    </div>
  </div>
</section>

<?php solar_render_footer(); ?>
