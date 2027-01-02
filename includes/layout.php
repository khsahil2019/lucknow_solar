<?php
declare(strict_types=1);

require_once __DIR__ . '/components.php';

function solar_render_header(array $meta): void
{
    $config = solar_get_live_config();
    $title = $meta['title'] ?? ($config['seo']['home_title'] ?? ($config['brand_name'] . ' | Rooftop Solar Company in Lucknow, UP'));
    $description = $meta['description'] ?? ($config['seo']['home_description'] ?? ($config['brand_name'] . ' provides residential, commercial, and industrial rooftop solar panel installations in Lucknow, Uttar Pradesh.'));
    $keywords = $meta['keywords'] ?? ($config['seo']['keywords'] ?? 'solar company in Lucknow, solar panel installation in Lucknow, best rooftop solar company in Lucknow');
    $canonicalPath = $meta['canonical'] ?? solar_current_route();
    $canonicalUrl = rtrim($config['domain'], '/') . ($canonicalPath === '/' ? '/' : '/' . ltrim($canonicalPath, '/'));
    $jsonLdExtra = $meta['schema_json'] ?? '';

    $localBusinessSchema = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => $config['brand_name'],
        'description' => 'Rooftop solar energy systems, solar panel installation, hybrid & off-grid solutions, and maintenance services in Lucknow, Uttar Pradesh.',
        'url' => $config['domain'],
        'telephone' => $config['contact']['phone_display'],
        'email' => $config['contact']['email'],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $config['contact']['address_line1'],
            'addressLocality' => $config['city'],
            'addressRegion' => 'UP',
            'postalCode' => $config['contact']['postal_code'],
            'addressCountry' => 'IN',
        ],
        'areaServed' => $config['service_areas'],
        'openingHours' => ['Mo-Fr 09:30-19:00', 'Sa 10:00-18:00'],
    ], JSON_UNESCAPED_SLASHES);

    $primaryNav = [
        ['href' => '/', 'label' => 'Home'],
        ['href' => '/about', 'label' => 'About Us'],
    ];
    $primaryNavTail = [
        ['href' => '/solar-calculator', 'label' => 'Calculator'],
        ['href' => '/government-subsidy', 'label' => 'Subsidy'],
        ['href' => '/projects', 'label' => 'Projects'],
        ['href' => '/blog', 'label' => 'Blog'],
        ['href' => '/contact', 'label' => 'Contact'],
    ];
    $solutionDropdown = array_map(fn ($s) => [
        'href' => $s['dedicated_route'] ?: ('/solutions/' . $s['slug']),
        'label' => $s['short_title'] ?: $s['title'],
    ], solar_get_solutions());
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($description) ?>">
  <meta name="keywords" content="<?= e($keywords) ?>">
  <link rel="canonical" href="<?= e($canonicalUrl) ?>">
  <link rel="icon" type="image/svg+xml" href="<?= e(solar_asset('images/favicon.svg')) ?>">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_IN">
  <meta property="og:site_name" content="<?= e($config['brand_name']) ?>">
  <meta property="og:title" content="<?= e($title) ?>">
  <meta property="og:description" content="<?= e($description) ?>">
  <meta property="og:image" content="<?= e(rtrim($config['domain'], '/') . '/assets/images/hero-solar-home.jpg') ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(solar_asset('css/styles.css')) ?>">

  <script type="application/ld+json"><?= $localBusinessSchema ?></script>
  <?php if ($jsonLdExtra): ?>
    <script type="application/ld+json"><?= $jsonLdExtra ?></script>
  <?php endif; ?>
</head>
<body>
  <a href="#main-content" class="skip-link visually-hidden">Skip to main content</a>

  <header class="site-header">
    <div class="utility-bar">
      <div class="container utility-bar__inner">
        <p class="utility-bar__loc">
          <?= solar_icon('sun', 'icon-xs text-solar') ?>
          <span>Serving <?= e($config['city']) ?> &amp; Nearby Districts (<?= e($config['discom']) ?>)</span>
        </p>
        <div class="utility-bar__right">
          <span><?= e($config['hours']['weekdays']) ?></span>
          <a href="<?= e($config['contact']['phone_href']) ?>" class="utility-phone">
            <?= solar_icon('phone', 'icon-xs') ?> <?= e($config['contact']['phone_display']) ?>
          </a>
        </div>
      </div>
    </div>

    <div class="container header-main">
      <a href="<?= e(solar_url('/')) ?>" aria-label="<?= e($config['brand_name']) ?> Home" class="logo-link">
        <?= solar_brand_mark(false, true, $config) ?>
      </a>

      <nav aria-label="Primary" class="primary-nav">
        <ul class="nav-list">
          <?php foreach ($primaryNav as $item):
            $active = solar_is_active_route($item['href']);
            ?>
            <li>
              <a
                href="<?= e(solar_url($item['href'])) ?>"
                class="nav-link <?= $active ? 'is-active' : '' ?>"
                <?= $active ? 'aria-current="page"' : '' ?>
              ><?= e($item['label']) ?></a>
            </li>
          <?php endforeach; ?>

          <li class="nav-dropdown" data-nav-dropdown>
            <button
              type="button"
              class="nav-link nav-dropdown__btn <?= solar_is_solutions_active() ? 'is-active' : '' ?>"
              aria-expanded="false"
              aria-controls="desktop-solutions-menu"
              data-dropdown-trigger
            >
              Solar Solutions <?= solar_icon('chevron-down', 'icon-xs chevron-icon') ?>
            </button>
            <ul id="desktop-solutions-menu" class="nav-dropdown__menu" hidden>
              <?php foreach ($solutionDropdown as $sub):
                $subActive = solar_is_active_route($sub['href']);
                ?>
                <li>
                  <a
                    href="<?= e(solar_url($sub['href'])) ?>"
                    class="<?= $subActive ? 'is-active' : '' ?>"
                    <?= $subActive ? 'aria-current="page"' : '' ?>
                  ><?= e($sub['label']) ?></a>
                </li>
              <?php endforeach; ?>
            </ul>
          </li>

          <?php foreach ($primaryNavTail as $item):
            $active = solar_is_active_route($item['href']);
            ?>
            <li>
              <a
                href="<?= e(solar_url($item['href'])) ?>"
                class="nav-link <?= $active ? 'is-active' : '' ?>"
                <?= $active ? 'aria-current="page"' : '' ?>
              ><?= e($item['label']) ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <div class="header-actions">
        <button
          type="button"
          class="btn btn--solar btn--header-cta"
          data-open-consultation
          data-source="<?= e(solar_current_route()) ?>"
        >
          Free Solar Consultation
        </button>

        <button
          type="button"
          class="mobile-menu-btn"
          aria-label="Open navigation menu"
          aria-controls="mobile-nav-drawer"
          aria-expanded="false"
          data-open-drawer
        >
          <?= solar_icon('menu', 'icon-md') ?>
        </button>
      </div>
    </div>
  </header>

  <!-- Native top-layer Mobile Navigation Drawer -->
  <dialog id="mobile-nav-drawer" closedby="any" aria-label="Mobile Navigation" class="solar-dialog mobile-drawer">
    <div class="mobile-drawer__inner">
      <div class="mobile-drawer__head">
        <?= solar_brand_mark(false, false, $config) ?>
        <button type="button" class="icon-close-btn" aria-label="Close navigation menu" data-close-drawer autofocus>
          <?= solar_icon('x', 'icon-md') ?>
        </button>
      </div>

      <nav aria-label="Mobile Primary" class="mobile-drawer__nav">
        <ul>
          <?php foreach (array_merge($primaryNav, $primaryNavTail) as $item):
            $active = solar_is_active_route($item['href']);
            ?>
            <li>
              <a href="<?= e(solar_url($item['href'])) ?>" class="<?= $active ? 'is-active' : '' ?>" <?= $active ? 'aria-current="page"' : '' ?>>
                <?= e($item['label']) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>

        <p class="mobile-drawer__subhead">Solar Solutions</p>
        <ul>
          <?php foreach ($solutionDropdown as $sub):
            $subActive = solar_is_active_route($sub['href']);
            ?>
            <li>
              <a href="<?= e(solar_url($sub['href'])) ?>" class="<?= $subActive ? 'is-active' : '' ?>" <?= $subActive ? 'aria-current="page"' : '' ?>>
                <?= e($sub['label']) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <div class="mobile-drawer__foot">
        <button type="button" class="btn btn--solar btn--full" data-open-consultation data-close-drawer-first data-source="<?= e(solar_current_route()) ?>">
          Get Free Solar Consultation
        </button>
        <a href="<?= e($config['contact']['phone_href']) ?>" class="btn btn--outline btn--full">
          <?= solar_icon('phone', 'icon-sm text-green') ?> <?= e($config['contact']['phone_display']) ?>
        </a>
      </div>
    </div>
  </dialog>

  <main id="main-content" tabindex="-1">
    <?php
}

function solar_render_footer(): void
{
    $config = solar_get_live_config();
    $year = date('Y');
    $quickLinks = [
        ['href' => '/', 'label' => 'Home'],
        ['href' => '/about', 'label' => 'About Us'],
        ['href' => '/solar-calculator', 'label' => 'Solar Calculator'],
        ['href' => '/government-subsidy', 'label' => 'Government Subsidy'],
        ['href' => '/projects', 'label' => 'Our Projects'],
        ['href' => '/blog', 'label' => 'Solar Blog & Tips'],
        ['href' => '/contact', 'label' => 'Contact Us'],
    ];
    $solutionLinks = array_slice(
        array_map(fn ($s) => [
            'href' => $s['dedicated_route'] ?: ('/solutions/' . $s['slug']),
            'label' => $s['title'],
        ], solar_get_solutions()),
        0,
        7
    );
    ?>
  </main>

  <footer id="site-footer" class="site-footer">
    <div class="container footer-grid">
      <div class="footer-brand">
        <a href="<?= e(solar_url('/')) ?>" aria-label="<?= e($config['brand_name']) ?> Home">
          <?= solar_brand_mark(true, true, $config) ?>
        </a>
        <p>Engineering reliable rooftop, commercial, and industrial solar energy systems across <?= e($config['city']) ?> and nearby districts of <?= e($config['state']) ?>.</p>
        <div class="social-pills">
          <?php foreach ($config['socials'] as $soc): ?>
            <a href="<?= e($soc['href']) ?>" target="_blank" rel="noopener noreferrer" class="social-pill"><?= e($soc['label']) ?></a>
          <?php endforeach; ?>
        </div>
      </div>

      <div>
        <h2 class="footer-heading">Explore</h2>
        <ul class="footer-links">
          <?php foreach ($quickLinks as $link): ?>
            <li><a href="<?= e(solar_url($link['href'])) ?>"><?= e($link['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div>
        <h2 class="footer-heading">Solar Solutions</h2>
        <ul class="footer-links">
          <?php foreach ($solutionLinks as $link): ?>
            <li><a href="<?= e(solar_url($link['href'])) ?>"><?= e($link['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="footer-contact">
        <h2 class="footer-heading"><?= e($config['city']) ?> Desk</h2>
        <ul>
          <li><?= solar_icon('map-pin', 'icon-sm text-solar') ?><span><?= e($config['contact']['address_line1'] . ', ' . $config['contact']['address_line2'] . ' — ' . $config['contact']['postal_code']) ?></span></li>
          <li><?= solar_icon('phone', 'icon-sm text-solar') ?><a href="<?= e($config['contact']['phone_href']) ?>" class="footer-phone"><?= e($config['contact']['phone_display']) ?></a></li>
          <li><?= solar_icon('mail', 'icon-sm text-solar') ?><a href="mailto:<?= e($config['contact']['email']) ?>"><?= e($config['contact']['email']) ?></a></li>
          <li><?= solar_icon('clock', 'icon-sm text-solar') ?><span><?= e($config['hours']['weekdays']) ?><br><?= e($config['hours']['saturday']) ?><?= !empty($config['hours']['sunday']) ? '<br>' . e($config['hours']['sunday']) : '' ?></span></li>
        </ul>
        <a href="<?= e(solar_whatsapp_url($config)) ?>" target="_blank" rel="noopener noreferrer" class="btn btn--green btn--sm mt-4">WhatsApp Enquiry</a>
      </div>
    </div>

    <div class="container footer-bottom">
      <p>© <?= e($year) ?> <?= e($config['brand_name']) ?> (<?= e($config['brand_stylized']) ?>). All rights reserved. Figures, savings estimates, and placeholder gallery/review samples are for informational demonstration until verified site &amp; company updates are applied.</p>
      <div class="footer-legal">
        <a href="<?= e(solar_url('/privacy-policy')) ?>">Privacy Policy</a>
        <a href="<?= e(solar_url('/terms-and-conditions')) ?>">Terms &amp; Conditions</a>
        <a href="<?= e(solar_url('/admin')) ?>">Admin Panel</a>
      </div>
    </div>
  </footer>

  <!-- Floating WhatsApp Button -->
  <a
    href="<?= e(solar_whatsapp_url($config)) ?>"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Chat with <?= e($config['brand_name']) ?> on WhatsApp"
    class="floating-whatsapp"
  >
    <?= solar_icon('message-circle', 'icon-md text-solar') ?>
    <span>WhatsApp Solar Desk</span>
  </a>

  <!-- Global Native Free Solar Consultation Dialog -->
  <dialog id="consultation-dialog" closedby="any" aria-labelledby="consultation-dialog-title" class="solar-dialog modal-card">
    <div class="modal-card__head">
      <div class="modal-card__title-wrap">
        <span class="modal-card__icon"><?= solar_icon('sparkles', 'icon-sm') ?></span>
        <div>
          <h1 id="consultation-dialog-title">Book Your Free Solar Consultation</h1>
          <p>Lucknow rooftop assessment, sizing &amp; net-metering guidance</p>
        </div>
      </div>
      <button type="button" class="icon-close-btn icon-close-btn--dark" aria-label="Close consultation dialog" data-close-consultation>
        <?= solar_icon('x', 'icon-md') ?>
      </button>
    </div>
    <div class="modal-card__body">
      <?php solar_render_enquiry_form($config, ['compact' => true, 'source_page' => 'consultation-popup']); ?>
    </div>
  </dialog>

  <!-- Global Native Project Detail Lightbox Dialog -->
  <dialog id="project-lightbox" closedby="any" aria-labelledby="project-lightbox-title" class="solar-dialog modal-card modal-card--wide">
    <div class="lightbox-media">
      <img id="lightbox-img" src="" alt="" width="1200" height="900">
      <button type="button" class="lightbox-close" aria-label="Close project detail view" data-close-lightbox>
        <?= solar_icon('x', 'icon-md') ?>
      </button>
      <span id="lightbox-badge" class="lightbox-badge"></span>
    </div>
    <div class="modal-card__body">
      <div class="lightbox-meta-row">
        <p id="lightbox-type" class="eyebrow"></p>
        <span id="lightbox-verified-badge" class="verified-geo-badge">
          <?= solar_icon('map-pinned', 'icon-xs') ?>
          <span id="lightbox-verified-text">GPS-Verified Site Photo</span>
        </span>
      </div>
      <h1 id="project-lightbox-title" class="lightbox-title"></h1>
      <div id="lightbox-geo-strip" class="lightbox-geo-strip">
        <span id="lightbox-location-chip" class="geo-chip"><?= solar_icon('map-pin', 'icon-xs text-green') ?> <span></span></span>
        <span id="lightbox-coords-chip" class="geo-chip"><?= solar_icon('compass', 'icon-xs text-navy') ?> <span></span></span>
        <span id="lightbox-date-chip" class="geo-chip"><?= solar_icon('calendar', 'icon-xs text-navy') ?> <span></span></span>
      </div>
      <p id="lightbox-summary" class="lightbox-summary"></p>
      <ul id="lightbox-highlights" class="check-list lightbox-highlights"></ul>
      <div class="lightbox-actions">
        <button type="button" class="btn btn--solar" id="lightbox-quote-btn">Book Free Site Visit Nearby</button>
        <a href="#" target="_blank" rel="noopener noreferrer" id="lightbox-map-link" class="btn btn--navy" hidden>
          <?= solar_icon('external-link', 'icon-sm text-solar') ?>
          <span>Open Exact GPS on Google Maps</span>
        </a>
        <button type="button" class="btn btn--outline" data-close-lightbox>Close</button>
      </div>
    </div>
  </dialog>

  <script defer src="<?= e(solar_asset('js/main.js')) ?>"></script>
</body>
</html>
    <?php
}
