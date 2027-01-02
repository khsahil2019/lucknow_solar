<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
$config = solar_get_live_config();

solar_render_header([
    'title' => 'Solar Savings & System Price Calculator Lucknow | ' . $config['brand_name'],
    'description' => 'Calculate your recommended kW solar system size, approximate installation cost in Lucknow, monthly & annual electricity bill savings, and estimated payback period.',
    'canonical' => '/solar-calculator',
]);

solar_render_page_hero([
    'badge' => 'Interactive Estimator',
    'title' => 'Lucknow Solar Savings & Capacity Calculator',
    'subtitle' => 'Estimate your recommended rooftop solar capacity, indicative system cost, monthly savings, and payback range based on your electricity bill or unit usage.',
    'image' => 'images/solar-panels-closeup.jpg',
    'image_alt' => 'Photovoltaic solar panel array tilted under bright sky',
    'breadcrumbs' => [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Solar Calculator'],
    ],
]);
?>

<section class="section">
  <div class="container">
    <?php solar_render_calculator($config, '/solar-calculator'); ?>

    <div class="cards-grid cards-grid--3 mt-12">
      <div class="info-card" style="background: var(--surface-cream);">
        <h3>Roof Space &amp; Shading Check</h3>
        <p class="mt-4">Allow approximately 85–100 sq. ft. per kW on RCC roofs. Parapet walls, overhead water tanks, and adjacent trees are evaluated during our physical survey.</p>
      </div>
      <div class="info-card" style="background: var(--surface-cream);">
        <h3>Sanctioned Load Alignment</h3>
        <p class="mt-4">For MVVNL net metering in Lucknow, rooftop capacity generally aligns with your sanctioned electricity load (or requires a quick load upgrade prior to commissioning).</p>
      </div>
      <div class="info-card" style="background: var(--surface-cream);">
        <h3>Transparent Pricing Inputs</h3>
        <p class="mt-4">Elevated terrace structures, hybrid battery storage, and long DC cable runs change turnkey price compared to standard flush-mount on-grid installations.</p>
      </div>
    </div>
  </div>
</section>

<div class="container pb-14">
  <?php solar_render_faq_accordion(solar_get_faqs()); ?>
</div>

<?php
solar_render_cta_banner($config, ['source_page' => '/solar-calculator']);
solar_render_footer();
?>
