<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
$config = solar_get_live_config();
$hero = $config['hero'];

$faqs = solar_get_faqs();
$faqSchema = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn ($f) => [
        '@type' => 'Question',
        'name' => $f['question'],
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => $f['answer'],
        ],
    ], $faqs),
], JSON_UNESCAPED_SLASHES);

solar_render_header([
    'title' => $config['seo']['home_title'] ?? 'SOLAR LUCKNOW | Best Rooftop Solar Company in Lucknow, Uttar Pradesh',
    'description' => $config['seo']['home_description'] ?? 'Switch to solar in Lucknow with SOLAR LUCKNOW. Residential, commercial & industrial solar panel installation, calculator, MVVNL net metering & PM Surya Ghar subsidy help.',
    'canonical' => '/',
    'schema_json' => $faqSchema,
]);

$blogPosts = solar_get_blog_posts();
?>

<!-- 1. HERO SECTION -->
<section class="hero-home">
  <img
    src="<?= e(solar_asset($hero['image'])) ?>"
    alt="<?= e($hero['image_alt']) ?>"
    width="1408"
    height="768"
    fetchpriority="high"
    class="hero-home__bg"
  >
  <div class="hero-home__overlay"></div>

  <div class="container hero-home__content">
    <div class="hero-home__copy">
      <p class="pill-badge pill-badge--dark">
        <?= solar_icon('sun', 'icon-sm text-solar') ?>
        <span><?= e($hero['badge']) ?></span>
      </p>

      <h1>
        <?= e($hero['heading_before']) ?>
        <span class="text-solar"><?= e($hero['heading_highlight']) ?></span>
        <?= e($hero['heading_after']) ?>
      </h1>

      <p class="hero-home__subtitle"><?= e($hero['subtitle']) ?></p>

      <div class="hero-home__actions">
        <button
          type="button"
          class="btn btn--solar btn--lg"
          data-open-consultation
          data-source="/"
          data-heading="<?= e($hero['primary_cta']) ?>"
        >
          <?= e($hero['primary_cta']) ?> <?= solar_icon('arrow-right', 'icon-sm') ?>
        </button>

        <a href="#solar-calculator" class="btn btn--glass btn--lg">
          <?= solar_icon('calculator', 'icon-sm text-solar') ?>
          <?= e($hero['secondary_cta']) ?>
        </a>
      </div>

      <p class="trust-pill">
        <?= solar_icon('sparkles', 'icon-sm text-solar') ?>
        <span><?= e($hero['trust_indicator']) ?></span>
      </p>
    </div>
  </div>
</section>

<!-- 2. TRUST STATISTICS -->
<?php solar_render_trust_stats($config); ?>

<!-- 3. OUR SOLAR SOLUTIONS -->
<section id="solutions" aria-labelledby="solutions-heading" class="section">
  <div class="container">
    <div class="section-header-row">
      <div class="section-header">
        <span class="eyebrow">Complete Clean-Energy Portfolio</span>
        <h2 id="solutions-heading">Our Solar Solutions</h2>
        <p>Engineered rooftop, hybrid, battery backup, and maintenance solutions built for Lucknow’s climate and MVVNL grid requirements.</p>
      </div>
      <a href="<?= e(solar_url('/contact')) ?>" class="btn btn--mint-outline">
        Not sure which system fits? Ask an engineer <?= solar_icon('arrow-right', 'icon-sm') ?>
      </a>
    </div>

    <div class="mt-10">
      <?php solar_render_services_grid(); ?>
    </div>
  </div>
</section>

<!-- 4. SOLAR SAVINGS CALCULATOR -->
<section id="solar-calculator" aria-labelledby="calculator-heading" class="section section--slate">
  <div class="container">
    <div class="section-header-row mb-10">
      <div class="section-header">
        <span class="eyebrow">Interactive Solar Estimator</span>
        <h2 id="calculator-heading">Calculate Your Solar Savings in Lucknow</h2>
        <p>Enter your monthly electricity bill or unit consumption to explore indicative kW size, approximate cost, monthly savings, and payback period.</p>
      </div>
      <a href="<?= e(solar_url('/solar-calculator')) ?>" class="link-arrow">Open Full-Screen Calculator →</a>
    </div>

    <div class="mt-10">
      <?php solar_render_calculator($config, '/'); ?>
    </div>
  </div>
</section>

<!-- 5. GOVERNMENT SUBSIDY INFORMATION -->
<?php solar_render_subsidy_section(true, '/'); ?>

<!-- 6. WHY CHOOSE SOLAR LUCKNOW -->
<?php solar_render_why_choose(); ?>

<!-- 7. OUR PROJECTS / GEOGRAPHICAL WORK GALLERY -->
<section aria-labelledby="projects-heading" class="section">
  <div class="container">
    <div class="section-header-row">
      <div class="section-header">
        <span class="eyebrow">GPS-Verified Field Map &amp; Gallery</span>
        <h2 id="projects-heading">Where Our Solar Work Is Installed Across Lucknow</h2>
        <p>Explore our interactive geographical installation map and geotagged field photographs showing exact Lucknow localities, PIN codes, and elevated structures.</p>
      </div>
      <a href="<?= e(solar_url('/projects')) ?>" class="btn btn--navy">
        View Full Map &amp; All Photos <?= solar_icon('arrow-right', 'icon-sm text-solar') ?>
      </a>
    </div>

    <div class="mt-10">
      <?php solar_render_project_gallery('/', 6); ?>
    </div>
  </div>
</section>

<!-- 8. HOW IT WORKS -->
<?php solar_render_how_it_works(); ?>

<!-- 9. CUSTOMER TESTIMONIALS -->
<?php solar_render_testimonials(); ?>

<!-- 10. BLOG & FAQ ACCORDION -->
<section aria-labelledby="home-blog-heading" class="section">
  <div class="container">
    <div class="section-header-row">
      <div class="section-header">
        <span class="eyebrow">Solar Guides &amp; Tips</span>
        <h2 id="home-blog-heading">Smart Solar Knowledge for Lucknow</h2>
      </div>
      <a href="<?= e(solar_url('/blog')) ?>" class="link-arrow">Read All Guides →</a>
    </div>

    <div class="cards-grid cards-grid--4 mt-8">
      <?php foreach ($blogPosts as $post): ?>
        <article class="blog-card">
          <img
            src="<?= e(solar_asset($post['image'])) ?>"
            alt="<?= e($post['image_alt']) ?>"
            width="600"
            height="400"
            loading="lazy"
            class="blog-card__img"
          >
          <div class="blog-card__body">
            <div>
              <span class="eyebrow"><?= e($post['category'] . ' · ' . $post['read_time']) ?></span>
              <h3><a href="<?= e(solar_url('/blog/' . $post['slug'])) ?>"><?= e($post['title']) ?></a></h3>
              <p><?= e($post['excerpt']) ?></p>
            </div>
            <div class="blog-card__footer">
              <a href="<?= e(solar_url('/blog/' . $post['slug'])) ?>" class="link-arrow">
                Read Article <?= solar_icon('arrow-right', 'icon-sm') ?>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="mt-12">
      <?php solar_render_faq_accordion($faqs); ?>
    </div>
  </div>
</section>

<!-- 11. LEAD GENERATION & CONTACT HUB -->
<section aria-labelledby="home-contact-heading" class="section section--tint-light border-top">
  <div class="container">
    <div class="contact-layout">
      <div class="contact-sidebar">
        <div class="section-header">
          <span class="eyebrow">Connect With Us</span>
          <h2 id="home-contact-heading">Schedule Your Free Solar Site Assessment</h2>
          <p>Share your monthly electricity bill and property details below. All submissions are saved directly to our PHP database so an engineer can prepare your assessment.</p>
        </div>

        <div class="info-card">
          <ul class="doc-list">
            <li>
              <?= solar_icon('map-pin', 'icon-md text-green') ?>
              <div>
                <strong>Lucknow Office</strong>
                <p><?= e($config['contact']['address_line1'] . ', ' . $config['contact']['address_line2'] . ' — ' . $config['contact']['postal_code']) ?></p>
              </div>
            </li>
            <li>
              <?= solar_icon('clock', 'icon-md text-green') ?>
              <div>
                <strong>Operating Hours</strong>
                <p><?= e($config['hours']['weekdays'] . ' · ' . $config['hours']['saturday']) ?></p>
              </div>
            </li>
          </ul>

          <div class="filter-pills mt-5">
            <a href="<?= e($config['contact']['phone_href']) ?>" class="btn btn--navy btn--sm">
              <?= solar_icon('phone', 'icon-sm text-solar') ?> Call <?= e($config['contact']['phone_display']) ?>
            </a>
            <a href="<?= e(solar_whatsapp_url($config)) ?>" target="_blank" rel="noopener noreferrer" class="btn btn--green btn--sm">
              <?= solar_icon('message-circle', 'icon-sm') ?> WhatsApp Enquiry
            </a>
            <a href="mailto:<?= e($config['contact']['email']) ?>" class="btn btn--outline btn--sm">
              <?= solar_icon('mail', 'icon-sm text-green') ?> <?= e($config['contact']['email']) ?>
            </a>
          </div>
        </div>

        <div class="map-card">
          <iframe
            title="<?= e($config['brand_name']) ?> Service Area Map (<?= e($config['city']) ?>)"
            src="<?= e($config['contact']['maps_embed_url']) ?>"
            width="600"
            height="260"
            loading="lazy"
          ></iframe>
          <div class="map-card__foot">
            <span>Serving <?= e($config['city']) ?> &amp; nearby <?= e($config['state']) ?> districts</span>
            <a href="<?= e($config['contact']['maps_query_url']) ?>" target="_blank" rel="noopener noreferrer" class="link-arrow">Open in Google Maps →</a>
          </div>
        </div>
      </div>

      <div class="contact-form-card">
        <?php
        solar_render_enquiry_form($config, [
            'title' => 'Request a Free Solar Proposal',
            'subtitle' => 'Fill out your electricity & property details — an engineer will get back with tailored sizing.',
            'source_page' => '/',
        ]);
        ?>
      </div>
    </div>
  </div>
</section>

<?php solar_render_footer(); ?>
