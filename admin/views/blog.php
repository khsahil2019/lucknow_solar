<?php
declare(strict_types=1);

$postsList = solar_get_blog_posts(true);
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$isNew = !empty($_GET['new']);
$editing = null;

if ($editId > 0) {
    foreach ($postsList as $bp) {
        if ($bp['id'] === $editId) {
            $editing = $bp;
            break;
        }
    }
} elseif ($isNew) {
    $editing = [
        'id' => 0,
        'slug' => '',
        'title' => '',
        'category' => 'Lucknow Solar Guide',
        'read_time' => '4 min read',
        'published_label' => 'Guide',
        'excerpt' => '',
        'image' => 'images/hero-solar-home.jpg',
        'image_alt' => '',
        'author' => 'LUCKNOW SOLAR Engineering Desk',
        'seo_description' => '',
        'sections' => [
            ['heading' => 'Introduction', 'paragraphs' => ['Write your solar guide introduction here.'], 'bullets' => ['Key Lucknow homeowner takeaway']],
        ],
        'is_published' => true,
    ];
}
?>

<?php if ($editing): ?>
  <form method="POST" action="<?= e(solar_admin_tab_url('blog')) ?>" enctype="multipart/form-data" class="adm-form">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    <input type="hidden" name="action" value="save_blog">
    <input type="hidden" name="blog_id" value="<?= (int) $editing['id'] ?>">

    <div class="adm-card">
      <div class="adm-card__head">
        <div>
          <h2><?= $editing['id'] > 0 ? 'Edit Article: ' . e($editing['title']) : 'Publish New Solar Guide' ?></h2>
          <p>Use preset dropdowns and visual section blocks — no Markdown syntax required.</p>
        </div>
        <a href="<?= e(solar_admin_tab_url('blog')) ?>" class="adm-btn adm-btn--outline adm-btn--sm">← Back to Blog</a>
      </div>

      <div class="adm-grid adm-grid--2">
        <div class="adm-field">
          <label for="bl-title">Article Title *</label>
          <input id="bl-title" name="title" type="text" required value="<?= e($editing['title']) ?>" class="adm-input">
        </div>
        <div class="adm-field">
          <label for="bl-slug">URL Slug (auto if blank)</label>
          <input id="bl-slug" name="slug" type="text" value="<?= e($editing['slug']) ?>" class="adm-input">
        </div>
      </div>

      <div class="adm-grid adm-grid--4 mt-4">
        <?= solar_admin_preset_dropdown('category', 'Category', $editing['category'], [
            'Lucknow Solar Guide',
            'Subsidy & Policy',
            'Cost & ROI',
            'System Sizing',
            'Maintenance Tips',
            'Commercial Solar',
        ], 'Enter custom category...') ?>

        <?= solar_admin_preset_dropdown('read_time', 'Read Time', $editing['read_time'], [
            '3 min read',
            '4 min read',
            '5 min read',
            '6 min read',
            '8 min read',
        ], 'e.g. 7 min read') ?>

        <?= solar_admin_preset_dropdown('published_label', 'Badge Label', $editing['published_label'], [
            'Guide',
            'Lucknow Solar Guide',
            'Updated Policy Brief',
            'Technical Explainer',
            'Checklist',
        ], 'Enter badge label...') ?>

        <?= solar_admin_preset_dropdown('author', 'Author', $editing['author'], [
            'LUCKNOW SOLAR Engineering Desk',
            'LUCKNOW SOLAR Policy Desk',
            'LUCKNOW SOLAR O&M Team',
        ], 'Enter author name...') ?>
      </div>

      <div class="adm-field mt-4">
        <label for="bl-excerpt">Excerpt (Card Summary) *</label>
        <textarea id="bl-excerpt" name="excerpt" rows="2" required class="adm-textarea"><?= e($editing['excerpt']) ?></textarea>
      </div>

      <div class="mt-4">
        <?= solar_admin_image_field('image', 'Article Cover Image', $editing['image'], $mediaAssets) ?>
      </div>

      <div class="adm-field mt-4">
        <label for="bl-pub">Publishing Status</label>
        <select id="bl-pub" name="is_published" class="adm-select">
          <option value="1" <?= !empty($editing['is_published']) ? 'selected' : '' ?>>Published &amp; Visible</option>
          <option value="0" <?= empty($editing['is_published']) ? 'selected' : '' ?>>Draft (Hidden)</option>
        </select>
      </div>

      <div class="adm-field mt-4">
        <label>Article Content Sections (Structured Blocks)</label>
        <div class="repeater-box" data-repeater>
          <div class="repeater-list" data-repeater-list>
            <?php foreach ($editing['sections'] ?? [] as $sec): ?>
              <div class="repeater-row" data-repeater-row style="grid-template-columns:1fr; background:#ffffff; padding:0.9rem; border:1px solid var(--adm-border); border-radius:0.85rem;">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:0.75rem; margin-bottom:0.65rem;">
                  <input type="text" name="sec_heading[]" value="<?= e($sec['heading'] ?? '') ?>" placeholder="Section Heading" class="adm-input" style="font-weight:700;">
                  <button type="button" class="repeater-remove-btn" data-repeater-remove>Remove Section</button>
                </div>
                <div class="adm-grid adm-grid--2">
                  <div class="adm-field">
                    <label>Paragraphs (one paragraph per line)</label>
                    <textarea name="sec_paragraphs[]" rows="4" placeholder="Enter paragraph text..." class="adm-textarea"><?= e(implode("\n", $sec['paragraphs'] ?? [])) ?></textarea>
                  </div>
                  <div class="adm-field">
                    <label>Optional Bullet Points (one bullet per line)</label>
                    <textarea name="sec_bullets[]" rows="4" placeholder="Optional bullet points..." class="adm-textarea"><?= e(implode("\n", $sec['bullets'] ?? [])) ?></textarea>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <template data-repeater-template>
            <div class="repeater-row" data-repeater-row style="grid-template-columns:1fr; background:#ffffff; padding:0.9rem; border:1px solid var(--adm-border); border-radius:0.85rem;">
              <div style="display:flex; justify-content:space-between; align-items:center; gap:0.75rem; margin-bottom:0.65rem;">
                <input type="text" name="sec_heading[]" value="" placeholder="New Section Heading" class="adm-input" style="font-weight:700;">
                <button type="button" class="repeater-remove-btn" data-repeater-remove>Remove Section</button>
              </div>
              <div class="adm-grid adm-grid--2">
                <div class="adm-field">
                  <label>Paragraphs (one paragraph per line)</label>
                  <textarea name="sec_paragraphs[]" rows="4" placeholder="Enter paragraph text..." class="adm-textarea"></textarea>
                </div>
                <div class="adm-field">
                  <label>Optional Bullet Points (one bullet per line)</label>
                  <textarea name="sec_bullets[]" rows="4" placeholder="Optional bullet points..." class="adm-textarea"></textarea>
                </div>
              </div>
            </div>
          </template>
          <div>
            <button type="button" class="adm-btn adm-btn--outline adm-btn--sm" data-repeater-add>+ Add Article Section</button>
          </div>
        </div>
      </div>
    </div>

    <details class="adm-optional">
      <summary>Optional: Image Alt Text &amp; SEO Meta Description</summary>
      <div class="adm-optional__body">
        <div class="adm-grid adm-grid--2">
          <div class="adm-field">
            <label for="bl-alt">Image Alt Text</label>
            <input id="bl-alt" name="image_alt" type="text" value="<?= e($editing['image_alt']) ?>" class="adm-input">
          </div>
          <div class="adm-field">
            <label for="bl-seo">SEO Meta Description</label>
            <input id="bl-seo" name="seo_description" type="text" value="<?= e($editing['seo_description']) ?>" class="adm-input">
          </div>
        </div>
      </div>
    </details>

    <div class="sticky-save-bar">
      <a href="<?= e(solar_admin_tab_url('blog')) ?>" class="adm-btn adm-btn--outline" style="background:rgba(255,255,255,0.08); color:#fff; border-color:rgba(255,255,255,0.2);">Cancel</a>
      <button type="submit" class="adm-btn adm-btn--solar">Save Blog Article</button>
    </div>
  </form>
<?php else: ?>
  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>Solar Energy Blog &amp; Guides (<?= count($postsList) ?>)</h2>
        <p>Publish Lucknow solar pricing guides, subsidy walkthroughs, and maintenance tips.</p>
      </div>
      <a href="<?= e(solar_admin_tab_url('blog', ['new' => 1])) ?>" class="adm-btn adm-btn--solar">+ Publish New Guide</a>
    </div>

    <div class="table-wrapper" tabindex="0" role="region" aria-label="Blog Articles Table">
      <table class="adm-table">
        <thead>
          <tr>
            <th scope="col">Article</th>
            <th scope="col">Category &amp; Author</th>
            <th scope="col">Status</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($postsList as $bp): ?>
            <tr>
              <td>
                <div style="display:flex; align-items:center; gap:0.75rem;">
                  <img src="<?= e(solar_asset($bp['image'])) ?>" alt="" width="56" height="36" style="border-radius:0.45rem; object-fit:cover;">
                  <div>
                    <strong><?= e($bp['title']) ?></strong><br>
                    <code class="adm-hint">/blog/<?= e($bp['slug']) ?></code>
                  </div>
                </div>
              </td>
              <td>
                <?= e($bp['category']) ?> · <?= e($bp['read_time']) ?><br>
                <span class="adm-hint"><?= e($bp['author']) ?></span>
              </td>
              <td>
                <span class="status-pill <?= $bp['is_published'] ? 'status-pill--converted' : 'status-pill--archived' ?>">
                  <?= $bp['is_published'] ? 'Published' : 'Draft' ?>
                </span>
              </td>
              <td>
                <div style="display:flex; gap:0.4rem;">
                  <a href="<?= e(solar_admin_tab_url('blog', ['edit' => $bp['id']])) ?>" class="adm-btn adm-btn--navy adm-btn--sm">Edit</a>
                  <form method="POST" action="<?= e(solar_admin_tab_url('blog')) ?>" onsubmit="return confirm('Delete article <?= e($bp['title']) ?>?');">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="delete_blog">
                    <input type="hidden" name="blog_id" value="<?= (int) $bp['id'] ?>">
                    <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>
