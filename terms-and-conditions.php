<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
$config = solar_get_live_config();
$legal = $config['legal'];

solar_render_header([
    'title' => 'Terms and Conditions | ' . $config['brand_name'],
    'description' => 'Website usage terms, solar savings calculator disclaimers, subsidy eligibility conditions, and quotation guidelines for ' . $config['brand_name'] . '.',
    'canonical' => '/terms-and-conditions',
]);

solar_render_page_hero([
    'badge' => 'Legal & Disclaimers',
    'title' => 'Terms and Conditions',
    'subtitle' => 'Important terms governing website calculators, indicative solar estimates, project proposals, and government subsidy information.',
    'breadcrumbs' => [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Terms and Conditions'],
    ],
]);
?>

<section class="section">
  <div class="container legal-prose">
    <p><strong>Last Updated:</strong> <?= e($legal['terms_updated']) ?></p>

    <h2>1. Indicative Calculator &amp; Savings Figures</h2>
    <p><?= e($legal['terms_calculator']) ?></p>

    <h2>2. Government Subsidy Conditions</h2>
    <p><?= e($legal['terms_subsidy']) ?></p>

    <h2>3. Sample Visuals &amp; Design Placeholders</h2>
    <p><?= e($legal['terms_placeholders']) ?></p>

    <h2>4. Formal Proposals &amp; Warranties</h2>
    <p><?= e($legal['terms_proposals']) ?></p>
  </div>
</section>

<?php solar_render_footer(); ?>
