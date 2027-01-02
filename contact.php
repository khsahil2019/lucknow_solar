<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
$config = solar_get_live_config();

solar_render_header([
    'title' => 'Contact ' . $config['brand_name'] . ' | Free Solar Site Visit & Consultation',
    'description' => 'Contact ' . $config['brand_name'] . ' for rooftop solar panel installation quotes, free site inspections, WhatsApp support, or PM Surya Ghar subsidy guidance in Lucknow, UP.',
    'canonical' => '/contact',
]);

solar_render_page_hero([
    'badge' => 'Lucknow Advisory Desk',
    'title' => 'Contact ' . $config['brand_name'],
    'subtitle' => 'Request a free rooftop survey, itemized solar quote, or subsidy documentation review anywhere in Lucknow and surrounding districts.',
    'image' => 'images/about-team-engineers.jpg',
    'image_alt' => $config['brand_name'] . ' engineering team ready to assist with solar site inspections',
    'breadcrumbs' => [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Contact Us'],
    ],
]);
?>

<section class="section">
  <div class="container">
    <div class="contact-layout">
      <div class="contact-sidebar">
        <div class="info-card" style="background: var(--surface-cream);">
          <h2>Direct Channels</h2>
          <ul class="doc-list mt-5">
            <li>
              <?= solar_icon('map-pin', 'icon-md text-green') ?>
              <div>
                <strong>Office Location</strong>
                <p><?= e($config['contact']['address_line1']) ?><br><?= e($config['contact']['address_line2'] . ' — ' . $config['contact']['postal_code']) ?></p>
              </div>
            </li>
            <li>
              <?= solar_icon('clock', 'icon-md text-green') ?>
              <div>
                <strong>Business Operating Hours</strong>
                <p><?= e($config['hours']['weekdays']) ?><br><?= e($config['hours']['saturday']) ?><br><?= e($config['hours']['sunday']) ?></p>
              </div>
            </li>
          </ul>

          <div class="mt-6" style="display:grid; gap:0.7rem;">
            <a href="<?= e($config['contact']['phone_href']) ?>" class="btn btn--navy btn--full">
              <?= solar_icon('phone', 'icon-sm text-solar') ?> Call <?= e($config['contact']['phone_display']) ?>
            </a>
            <a href="<?= e(solar_whatsapp_url($config)) ?>" target="_blank" rel="noopener noreferrer" class="btn btn--green btn--full">
              <?= solar_icon('message-circle', 'icon-sm') ?> Start WhatsApp Enquiry
            </a>
            <a href="mailto:<?= e($config['contact']['email']) ?>" class="btn btn--outline btn--full">
              <?= solar_icon('mail', 'icon-sm text-green') ?> <?= e($config['contact']['email']) ?>
            </a>
          </div>

          <?php if (!empty($config['contact']['is_placeholder_contact'])): ?>
            <p class="placeholder-badge mt-5" style="border-radius:0.75rem; width:100%;">
              Update phone, WhatsApp, email, and office address in the Admin Panel (/admin) before launch.
            </p>
          <?php endif; ?>
        </div>

        <div class="map-card">
          <iframe
            title="<?= e($config['brand_name']) ?> Location Map (<?= e($config['city']) ?>)"
            src="<?= e($config['contact']['maps_embed_url']) ?>"
            width="600"
            height="320"
            loading="lazy"
            style="height: 18rem;"
          ></iframe>
          <div class="map-card__foot">
            <span><?= e($config['contact']['address_line2'] . ' (' . $config['contact']['postal_code'] . ')') ?></span>
            <a href="<?= e($config['contact']['maps_query_url']) ?>" target="_blank" rel="noopener noreferrer" class="link-arrow">View in Google Maps →</a>
          </div>
        </div>
      </div>

      <div class="contact-form-card">
        <?php
        solar_render_enquiry_form($config, [
            'title' => 'Send Your Solar Enquiry',
            'subtitle' => 'Every submission is validated and recorded in our PHP database with a unique tracking reference code.',
            'source_page' => '/contact',
        ]);
        ?>
      </div>
    </div>
  </div>
</section>

<?php solar_render_footer(); ?>
