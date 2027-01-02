<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
$config = solar_get_live_config();

solar_render_header([
    'title' => 'Solar Energy Blog & Lucknow Buyer Guides | ' . $config['brand_name'],
    'description' => 'Read practical guides on solar system pricing in Lucknow, PM Surya Ghar subsidy steps, MVVNL net metering, on-grid vs. hybrid batteries, and panel cleaning.',
    'canonical' => '/blog',
]);

solar_render_page_hero([
    'badge' => 'Knowledge Hub',
    'title' => 'Solar Energy Guides & Tips for Lucknow',
    'subtitle' => 'Clear, practical engineering guides covering rooftop sizing, net metering, PM Surya Ghar paperwork, and summer maintenance in Uttar Pradesh.',
    'image' => 'images/hero-solar-home.jpg',
    'image_alt' => 'Modern Lucknow home with rooftop solar array',
    'breadcrumbs' => [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Blog'],
    ],
]);

$posts = solar_get_blog_posts();
?>

<section class="section">
  <div class="container">
    <div class="cards-grid cards-grid--2">
      <?php foreach ($posts as $post): ?>
        <article class="blog-card">
          <div class="service-card__media" style="aspect-ratio: 16 / 9;">
            <img
              src="<?= e(solar_asset($post['image'])) ?>"
              alt="<?= e($post['image_alt']) ?>"
              width="1000"
              height="560"
              loading="lazy"
            >
            <span class="chip chip--navy" style="position:absolute; top:1rem; left:1rem;"><?= e($post['category']) ?></span>
          </div>
          <div class="blog-card__body">
            <div>
              <div class="blog-meta-row">
                <?= solar_icon('book-open', 'icon-xs') ?>
                <span><?= e($post['read_time']) ?></span>
                <span>·</span>
                <span><?= e($post['published_label']) ?></span>
              </div>
              <h2 class="mt-4"><a href="<?= e(solar_url('/blog/' . $post['slug'])) ?>"><?= e($post['title']) ?></a></h2>
              <p><?= e($post['excerpt']) ?></p>
            </div>
            <div class="blog-card__footer" style="display:flex; justify-content:space-between; align-items:center; gap:0.5rem;">
              <span style="font-size:0.78rem; font-weight:600; color:var(--text-muted);">By <?= e($post['author']) ?></span>
              <a href="<?= e(solar_url('/blog/' . $post['slug'])) ?>" class="link-arrow">
                Read Full Guide <?= solar_icon('arrow-right', 'icon-sm') ?>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
solar_render_cta_banner($config, ['source_page' => '/blog']);
solar_render_footer();
?>
