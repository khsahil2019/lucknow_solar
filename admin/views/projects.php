<?php
declare(strict_types=1);

$projectsList = solar_get_projects(true);
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$isNew = !empty($_GET['new']);
$catFilter = trim((string) ($_GET['cat'] ?? 'all'));
$editing = null;

if ($editId > 0) {
    foreach ($projectsList as $p) {
        if ($p['id'] === $editId) {
            $editing = $p;
            break;
        }
    }
} elseif ($isNew) {
    $editing = [
        'id' => 0,
        'slug' => '',
        'title' => '',
        'category' => 'Residential',
        'location' => 'Gomti Nagar, Lucknow',
        'capacity_label' => '5 kW On-Grid',
        'system_type' => 'On-Grid Rooftop Solar + MVVNL Net Metering',
        'highlights' => [],
        'summary' => '',
        'image' => 'images/hero-solar-home.jpg',
        'image_alt' => '',
        'is_placeholder' => false,
        'sort_order' => count($projectsList) + 1,
        'is_active' => true,
    ];
}

if (!$editing && $catFilter !== 'all') {
    $projectsList = array_values(array_filter($projectsList, fn ($p) => ($p['category'] ?? '') === $catFilter));
}
?>

<?php if ($editing): ?>
  <form method="POST" action="<?= e(solar_admin_tab_url('projects')) ?>" enctype="multipart/form-data" class="adm-form">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    <input type="hidden" name="action" value="save_project">
    <input type="hidden" name="project_id" value="<?= (int) $editing['id'] ?>">

    <div class="adm-card">
      <div class="adm-card__head">
        <div>
          <h2><?= $editing['id'] > 0 ? 'Edit Project: ' . e($editing['title']) : 'Add New Project' ?></h2>
          <p>Switch Project Tag to "Verified Project" once real Lucknow site photos and project details are uploaded.</p>
        </div>
        <a href="<?= e(solar_admin_tab_url('projects')) ?>" class="adm-btn adm-btn--outline adm-btn--sm">← Back to Projects</a>
      </div>

      <div class="adm-grid adm-grid--3">
        <div class="adm-field">
          <label for="pr-title">Project Title *</label>
          <input id="pr-title" name="title" type="text" required value="<?= e($editing['title']) ?>" class="adm-input">
        </div>
        <div class="adm-field">
          <label for="pr-cat">Project Category</label>
          <select id="pr-cat" name="category" class="adm-select">
            <?php foreach (['Residential', 'Commercial', 'Industrial'] as $cat): ?>
              <option value="<?= e($cat) ?>" <?= $editing['category'] === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <?= solar_admin_preset_dropdown('capacity_label', 'Capacity Badge', $editing['capacity_label'], [
            '3 kW On-Grid',
            '5 kW On-Grid',
            '8 kW Hybrid',
            '10 kW On-Grid',
            '25 kW Commercial',
            '50 kW Commercial',
            '100 kW Industrial',
            '250 kW Industrial',
        ], 'e.g. 15 kW Hybrid') ?>
      </div>

      <div class="adm-grid adm-grid--3 mt-4">
        <?= solar_admin_preset_dropdown('location', 'Lucknow / UP Location', $editing['location'], [
            'Gomti Nagar, Lucknow',
            'Gomti Nagar Extension, Lucknow',
            'Indira Nagar, Lucknow',
            'Aliganj, Lucknow',
            'Sushant Golf City, Lucknow',
            'Ashiyana, Lucknow',
            'Chinhat Industrial Area, Lucknow',
            'Amausi Industrial Area, Lucknow',
            'Lucknow, UP',
        ], 'Enter custom site locality...') ?>

        <?= solar_admin_preset_dropdown('system_type', 'System Architecture', $editing['system_type'], [
            'On-Grid Rooftop Solar + MVVNL Net Metering',
            'Hybrid Solar System with Lithium Battery Backup',
            'Commercial On-Grid Rooftop Array',
            'High-Capacity Industrial Rooftop Plant',
            'Off-Grid Backup Solar System',
        ], 'Enter system architecture...') ?>

        <div class="adm-field">
          <label for="pr-slug">URL Slug (auto if blank)</label>
          <input id="pr-slug" name="slug" type="text" value="<?= e($editing['slug']) ?>" class="adm-input">
        </div>
      </div>

      <div class="adm-field mt-4">
        <label for="pr-summary">Project Summary *</label>
        <textarea id="pr-summary" name="summary" rows="3" required class="adm-textarea"><?= e($editing['summary']) ?></textarea>
      </div>

      <div class="mt-4">
        <?= solar_admin_repeater_single(
            'highlights',
            'Key Technical Highlights',
            $editing['highlights'] ?? [],
            '+ Add Highlight',
            'e.g. Elevated GI mounting structure keeping roof walkable'
        ) ?>
      </div>

      <div class="mt-4">
        <?= solar_admin_image_field('image', 'Project Photograph', $editing['image'], $mediaAssets) ?>
      </div>

      <div class="adm-grid adm-grid--4 mt-4">
        <div class="adm-field">
          <label for="pr-alt">Image Alt Text</label>
          <input id="pr-alt" name="image_alt" type="text" value="<?= e($editing['image_alt']) ?>" class="adm-input">
        </div>
        <div class="adm-field">
          <label for="pr-order">Sort Order</label>
          <input id="pr-order" name="sort_order" type="number" value="<?= (int) $editing['sort_order'] ?>" class="adm-input">
        </div>
        <div class="adm-field">
          <label for="pr-active">Visibility</label>
          <select id="pr-active" name="is_active" class="adm-select">
            <option value="1" <?= !empty($editing['is_active']) ? 'selected' : '' ?>>Published on Website</option>
            <option value="0" <?= empty($editing['is_active']) ? 'selected' : '' ?>>Hidden Draft</option>
          </select>
        </div>
        <div class="adm-field">
          <label for="pr-tag">Verification Label</label>
          <select id="pr-tag" name="is_placeholder" class="adm-select">
            <option value="0" <?= empty($editing['is_placeholder']) ? 'selected' : '' ?>>Verified Lucknow Project</option>
            <option value="1" <?= !empty($editing['is_placeholder']) ? 'selected' : '' ?>>Sample Placeholder (Shows Disclaimer Tag)</option>
          </select>
        </div>
      </div>
    </div>

    <div class="sticky-save-bar">
      <a href="<?= e(solar_admin_tab_url('projects')) ?>" class="adm-btn adm-btn--outline" style="background:rgba(255,255,255,0.08); color:#fff; border-color:rgba(255,255,255,0.2);">Cancel</a>
      <button type="submit" class="adm-btn adm-btn--solar">Save Project</button>
    </div>
  </form>
<?php else: ?>
  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>Projects Gallery (<?= count($projectsList) ?>)</h2>
        <p>Upload real Lucknow rooftop installations and switch placeholder tags to verified once real photos are added.</p>
      </div>
      <div style="display:flex; flex-wrap:wrap; gap:0.5rem; align-items:center;">
        <form method="GET" action="<?= e(solar_url('/admin')) ?>">
          <input type="hidden" name="tab" value="projects">
          <select name="cat" aria-label="Filter projects by category" class="adm-select" style="min-height:36px; font-size:0.82rem;" onchange="this.form.submit()">
            <option value="all" <?= $catFilter === 'all' ? 'selected' : '' ?>>All Sectors</option>
            <?php foreach (['Residential', 'Commercial', 'Industrial'] as $c): ?>
              <option value="<?= e($c) ?>" <?= $catFilter === $c ? 'selected' : '' ?>><?= e($c) ?></option>
            <?php endforeach; ?>
          </select>
        </form>
        <a href="<?= e(solar_admin_tab_url('projects', ['new' => 1])) ?>" class="adm-btn adm-btn--solar">+ Add New Project</a>
      </div>
    </div>

    <div class="table-wrapper" tabindex="0" role="region" aria-label="Projects Table">
      <table class="adm-table">
        <thead>
          <tr>
            <th scope="col">Order</th>
            <th scope="col">Project</th>
            <th scope="col">Category &amp; Capacity</th>
            <th scope="col">Tag</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($projectsList as $p): ?>
            <tr>
              <th><?= (int) $p['sort_order'] ?></th>
              <td>
                <div style="display:flex; align-items:center; gap:0.75rem;">
                  <img src="<?= e(solar_asset($p['image'])) ?>" alt="" width="56" height="42" style="border-radius:0.45rem; object-fit:cover;">
                  <div>
                    <strong><?= e($p['title']) ?></strong><br>
                    <span class="adm-hint"><?= e($p['location']) ?></span>
                  </div>
                </div>
              </td>
              <td><?= e($p['category']) ?> · <?= e($p['capacity_label']) ?></td>
              <td>
                <span class="status-pill <?= $p['is_placeholder'] ? 'status-pill--new' : 'status-pill--converted' ?>">
                  <?= $p['is_placeholder'] ? 'Sample Placeholder' : 'Verified Project' ?>
                </span>
              </td>
              <td>
                <div style="display:flex; gap:0.4rem;">
                  <a href="<?= e(solar_admin_tab_url('projects', ['edit' => $p['id']])) ?>" class="adm-btn adm-btn--navy adm-btn--sm">Edit</a>
                  <form method="POST" action="<?= e(solar_admin_tab_url('projects')) ?>" onsubmit="return confirm('Delete project <?= e($p['title']) ?>?');">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="delete_project">
                    <input type="hidden" name="project_id" value="<?= (int) $p['id'] ?>">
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
