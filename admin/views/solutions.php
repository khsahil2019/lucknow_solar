<?php
declare(strict_types=1);

$solutionsList = solar_get_solutions(true);
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$isNew = !empty($_GET['new']);
$catFilter = trim((string) ($_GET['cat'] ?? 'all'));
$editing = null;

if ($editId > 0) {
    $editing = solar_find_live_solution_by_id($editId);
} elseif ($isNew) {
    $editing = [
        'id' => 0,
        'slug' => '',
        'title' => '',
        'short_title' => '',
        'category' => 'Sector',
        'badge' => 'Clean Energy',
        'tagline' => '',
        'summary' => '',
        'image' => 'images/residential-solar.jpg',
        'image_alt' => '',
        'ideal_for' => [],
        'capacity_range' => '3 kW to 25 kW',
        'key_benefits' => [],
        'specs' => [],
        'process_steps' => [],
        'dedicated_route' => '',
        'seo_title' => '',
        'seo_description' => '',
        'sort_order' => count($solutionsList) + 1,
        'is_active' => true,
    ];
}

if (!$editing && $catFilter !== 'all') {
    $solutionsList = array_values(array_filter($solutionsList, fn ($s) => ($s['category'] ?? '') === $catFilter));
}
?>

<?php if ($editing): ?>
  <form method="POST" action="<?= e(solar_admin_tab_url('solutions')) ?>" enctype="multipart/form-data" class="adm-form">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    <input type="hidden" name="action" value="save_solution">
    <input type="hidden" name="solution_id" value="<?= (int) $editing['id'] ?>">

    <div class="adm-card">
      <div class="adm-card__head">
        <div>
          <h2><?= $editing['id'] > 0 ? 'Edit Solution: ' . e($editing['title']) : 'Add New Solar Solution' ?></h2>
          <p>Controls Homepage service card, enquiry form service dropdown, and dedicated detail page.</p>
        </div>
        <a href="<?= e(solar_admin_tab_url('solutions')) ?>" class="adm-btn adm-btn--outline adm-btn--sm">← Back to Solutions</a>
      </div>

      <div class="adm-grid adm-grid--3">
        <div class="adm-field">
          <label for="sol-title">Service Title *</label>
          <input id="sol-title" name="title" type="text" required value="<?= e($editing['title']) ?>" class="adm-input">
        </div>
        <div class="adm-field">
          <label for="sol-short">Short Nav Label</label>
          <input id="sol-short" name="short_title" type="text" value="<?= e($editing['short_title']) ?>" class="adm-input">
        </div>
        <div class="adm-field">
          <label for="sol-slug">URL Slug (auto if blank)</label>
          <input id="sol-slug" name="slug" type="text" value="<?= e($editing['slug']) ?>" class="adm-input">
        </div>
        <div class="adm-field">
          <label for="sol-cat">Category</label>
          <select id="sol-cat" name="category" class="adm-select">
            <?php foreach (['Sector', 'System Type', 'Lifecycle Service'] as $cat): ?>
              <option value="<?= e($cat) ?>" <?= $editing['category'] === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <?= solar_admin_preset_dropdown('badge', 'Badge Label', $editing['badge'], [
            'Clean Energy',
            'Most Popular Home Choice',
            'Commercial Savings',
            'Industrial Scale',
            'Grid-Tied Net Metering',
            'Independent Backup Power',
            '24x7 Backup + Net Metering',
            'MNRE / CEA Standards',
            'Annual Maintenance',
        ], 'Enter custom badge...') ?>

        <?= solar_admin_preset_dropdown('capacity_range', 'Capacity Range', $editing['capacity_range'], [
            '1 kW to 10 kW+',
            '2 kW to 15 kW',
            '3 kW to 25 kW',
            '10 kW to 100 kW',
            '100 kW to 1 MW+',
            '2 kW to 500 kW',
            '1 kW to 50 kW',
            'AMC / Cleaning Package',
        ], 'Enter capacity range...') ?>
      </div>

      <div class="adm-grid adm-grid--2 mt-4">
        <div class="adm-field">
          <label for="sol-tag">Hero Tagline *</label>
          <input id="sol-tag" name="tagline" type="text" required value="<?= e($editing['tagline']) ?>" class="adm-input">
        </div>
        <div class="adm-field">
          <label for="sol-route">Dedicated Route (blank = /solutions/&lt;slug&gt;)</label>
          <input id="sol-route" name="dedicated_route" type="text" value="<?= e($editing['dedicated_route']) ?>" placeholder="/solutions/my-service" class="adm-input">
        </div>
      </div>

      <div class="adm-field mt-4">
        <label for="sol-summary">Summary Description *</label>
        <textarea id="sol-summary" name="summary" rows="3" required class="adm-textarea"><?= e($editing['summary']) ?></textarea>
      </div>

      <div class="mt-4">
        <?= solar_admin_image_field('image', 'Service Card & Banner Photo', $editing['image'], $mediaAssets) ?>
      </div>

      <div class="adm-grid adm-grid--2 mt-4">
        <div class="adm-field">
          <label for="sol-status">Visibility Status</label>
          <select id="sol-status" name="is_active" class="adm-select">
            <option value="1" <?= !empty($editing['is_active']) ? 'selected' : '' ?>>Active (Visible on Public Website)</option>
            <option value="0" <?= empty($editing['is_active']) ? 'selected' : '' ?>>Hidden Draft (Admin Only)</option>
          </select>
        </div>
        <div class="adm-field">
          <label for="sol-alt">Image Alt Text</label>
          <input id="sol-alt" name="image_alt" type="text" value="<?= e($editing['image_alt']) ?>" class="adm-input">
        </div>
      </div>
    </div>

    <details class="adm-optional">
      <summary>Optional: Benefits, Technical Specs, Steps, Sort Order &amp; SEO Tags</summary>
      <div class="adm-optional__body">
        <div class="adm-grid adm-grid--2">
          <?= solar_admin_repeater_single(
              'ideal_for',
              'Ideal For (Customer Segments)',
              $editing['ideal_for'] ?? [],
              '+ Add Ideal Customer',
              'e.g. Independent homes & duplexes in Lucknow'
          ) ?>
          <?= solar_admin_repeater_single(
              'process_steps',
              'Execution Workflow Steps',
              $editing['process_steps'] ?? [],
              '+ Add Workflow Step',
              'e.g. Rooftop shadow survey & load sizing'
          ) ?>
        </div>

        <div class="adm-grid adm-grid--2">
          <?= solar_admin_repeater_pair(
              'benefit_title',
              'benefit_detail',
              'Key Benefits',
              $editing['key_benefits'] ?? [],
              'title',
              'detail',
              'Benefit Title',
              'Explanation of customer benefit...',
              '+ Add Key Benefit'
          ) ?>
          <?= solar_admin_repeater_pair(
              'spec_label',
              'spec_value',
              'Technical Specifications',
              $editing['specs'] ?? [],
              'label',
              'value',
              'Spec Label (e.g. Panels)',
              'Spec Value (e.g. Tier-1 Mono-PERC / TOPCon)',
              '+ Add Specification'
          ) ?>
        </div>

        <div class="adm-grid adm-grid--3">
          <div class="adm-field">
            <label for="sol-order">Display Sort Order</label>
            <input id="sol-order" name="sort_order" type="number" value="<?= (int) $editing['sort_order'] ?>" class="adm-input">
          </div>
          <div class="adm-field">
            <label for="sol-seo-title">SEO Page Title</label>
            <input id="sol-seo-title" name="seo_title" type="text" value="<?= e($editing['seo_title']) ?>" class="adm-input">
          </div>
          <div class="adm-field">
            <label for="sol-seo-desc">SEO Meta Description</label>
            <textarea id="sol-seo-desc" name="seo_description" rows="2" class="adm-textarea"><?= e($editing['seo_description']) ?></textarea>
          </div>
        </div>
      </div>
    </details>

    <div class="sticky-save-bar">
      <a href="<?= e(solar_admin_tab_url('solutions')) ?>" class="adm-btn adm-btn--outline" style="background:rgba(255,255,255,0.08); color:#fff; border-color:rgba(255,255,255,0.2);">Cancel</a>
      <button type="submit" class="adm-btn adm-btn--solar">Save Solar Solution</button>
    </div>
  </form>
<?php else: ?>
  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>Solar Solutions &amp; Services (<?= count($solutionsList) ?>)</h2>
        <p>Edit any of the solar solutions, pick photos from the gallery, update specs, or add new services.</p>
      </div>
      <div style="display:flex; flex-wrap:wrap; gap:0.5rem; align-items:center;">
        <form method="GET" action="<?= e(solar_url('/admin')) ?>" style="display:flex; gap:0.4rem;">
          <input type="hidden" name="tab" value="solutions">
          <select name="cat" aria-label="Filter solutions by category" class="adm-select" style="min-height:36px; font-size:0.82rem;" onchange="this.form.submit()">
            <option value="all" <?= $catFilter === 'all' ? 'selected' : '' ?>>All Categories</option>
            <?php foreach (['Sector', 'System Type', 'Lifecycle Service'] as $c): ?>
              <option value="<?= e($c) ?>" <?= $catFilter === $c ? 'selected' : '' ?>><?= e($c) ?></option>
            <?php endforeach; ?>
          </select>
        </form>
        <a href="<?= e(solar_admin_tab_url('solutions', ['new' => 1])) ?>" class="adm-btn adm-btn--solar">+ Add New Solution</a>
      </div>
    </div>

    <div class="table-wrapper" tabindex="0" role="region" aria-label="Solar Solutions List">
      <table class="adm-table">
        <thead>
          <tr>
            <th scope="col">Order</th>
            <th scope="col">Solution</th>
            <th scope="col">Category &amp; Scale</th>
            <th scope="col">Route</th>
            <th scope="col">Status</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($solutionsList as $sol): ?>
            <tr>
              <th><?= (int) $sol['sort_order'] ?></th>
              <td>
                <div style="display:flex; align-items:center; gap:0.75rem;">
                  <img src="<?= e(solar_asset($sol['image'])) ?>" alt="" width="56" height="42" style="border-radius:0.45rem; object-fit:cover;">
                  <div>
                    <strong><?= e($sol['title']) ?></strong><br>
                    <span class="adm-hint"><?= e($sol['badge']) ?></span>
                  </div>
                </div>
              </td>
              <td>
                <?= e($sol['category']) ?><br>
                <span class="adm-hint"><?= e($sol['capacity_range']) ?></span>
              </td>
              <td><code><?= e($sol['dedicated_route']) ?></code></td>
              <td>
                <span class="status-pill <?= $sol['is_active'] ? 'status-pill--converted' : 'status-pill--archived' ?>">
                  <?= $sol['is_active'] ? 'Active' : 'Hidden' ?>
                </span>
              </td>
              <td>
                <div style="display:flex; gap:0.4rem;">
                  <a href="<?= e(solar_admin_tab_url('solutions', ['edit' => $sol['id']])) ?>" class="adm-btn adm-btn--navy adm-btn--sm">Edit</a>
                  <form method="POST" action="<?= e(solar_admin_tab_url('solutions')) ?>" onsubmit="return confirm('Delete solution <?= e($sol['title']) ?>?');">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="delete_solution">
                    <input type="hidden" name="solution_id" value="<?= (int) $sol['id'] ?>">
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
