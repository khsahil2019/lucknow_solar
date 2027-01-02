<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
$config = solar_get_live_config();

$slug = trim((string) ($_GET['slug'] ?? ''));
$post = solar_find_blog_post($slug);

if (!$post) {
    http_response_code(404);
    require __DIR__ . '/pages/404.php';
    exit;
}

solar_render_header([
    'title' => $post['title'] . ' | ' . $config['brand_name'] . ' Blog',
    'description' => $post['seo_description'],
    'canonical' => '/blog/' . $post['slug'],
]);

solar_render_page_hero([
    'badge' => $post['category'] . ' · ' . $post['read_time'],
    'title' => $post['title'],
    'subtitle' => $post['excerpt'],
    'image' => $post['image'],
    'image_alt' => $post['image_alt'],
    'breadcrumbs' => [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Blog', 'href' => '/blog'],
        ['label' => $post['category']],
    ],
]);
?>

<article class="section">
  <div class="container blog-article-container">
    <img
      src="<?= e(solar_asset($post['image'])) ?>"
      alt="<?= e($post['image_alt']) ?>"
      width="1200"
      height="675"
      class="blog-article-hero-img"
    >

    <div class="blog-article-meta">
      <span>Written by <?= e($post['author']) ?></span>
      <span><?= e($post['published_label']) ?></span>
    </div>

    <?php foreach ($post['sections'] as $section): ?>
      <section class="blog-article-section">
        <h2><?= e($section['heading']) ?></h2>
        <?php foreach ($section['paragraphs'] as $p): ?>
          <p><?= e($p) ?></p>
        <?php endforeach; ?>
        <?php if (!empty($section['bullets'])): ?>
          <ul class="check-list" style="background:var(--surface-cream); padding:1.25rem; border-radius:1rem;">
            <?php foreach ($section['bullets'] as $b): ?>
              <li><?= solar_icon('check-circle', 'icon-sm text-green') ?><span><?= e($b) ?></span></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>
    <?php endforeach; ?>

    <div class="mt-10 border-top pt-6" style="padding-top:1.5rem;">
      <a href="<?= e(solar_url('/blog')) ?>" class="link-arrow">
        <?= solar_icon('arrow-left', 'icon-sm') ?> Back to All Solar Guides
      </a>
    </div>
  </div>
</article>

<?php
solar_render_cta_banner($config, ['source_page' => '/blog/' . $post['slug']]);
solar_render_footer();
?>
