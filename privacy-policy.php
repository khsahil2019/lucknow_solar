<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
$config = solar_get_live_config();
$legal = $config['legal'];

solar_render_header([
    'title' => 'Privacy Policy | ' . $config['brand_name'],
    'description' => 'How ' . $config['brand_name'] . ' collects, stores, and protects customer enquiry information submitted via our website forms.',
    'canonical' => '/privacy-policy',
]);

solar_render_page_hero([
    'badge' => 'Legal & Data Care',
    'title' => 'Privacy Policy',
    'subtitle' => 'How ' . $config['brand_name'] . ' handles enquiry details submitted for solar consultations and site assessments.',
    'breadcrumbs' => [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Privacy Policy'],
    ],
]);
?>

<section class="section">
  <div class="container legal-prose">
    <p><strong>Last Updated:</strong> <?= e($legal['privacy_updated']) ?></p>

    <h2>1. Information We Collect</h2>
    <p><?= e($legal['privacy_collected']) ?></p>

    <h2>2. How We Use Your Details</h2>
    <ul>
      <?php foreach ($legal['privacy_usage'] as $item): ?>
        <li><?= e($item) ?></li>
      <?php endforeach; ?>
    </ul>

    <h2>3. Data Protection &amp; Non-Sharing</h2>
    <p><?= e($legal['privacy_protection']) ?></p>

    <h2>4. Your Rights &amp; Contact</h2>
    <p>You may request correction or deletion of your enquiry records at any time by emailing <a href="mailto:<?= e($config['contact']['email']) ?>" class="link-arrow"><?= e($config['contact']['email']) ?></a>.</p>
  </div>
</section>

<?php solar_render_footer(); ?>
