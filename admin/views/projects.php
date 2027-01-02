<?php
declare(strict_types=1);

$projectsList = solar_get_projects(true);
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$isNew = !empty($_GET['new']);
$catFilter = trim((string) ($_GET['cat'] ?? 'all'));
$zoneFilter = trim((string) ($_GET['zone'] ?? 'all'));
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
        'location' => 'Indira Nagar, Lucknow, UP 226016',
        'zone_name' => 'Indira Nagar & Aliganj',
        'postal_code' => '226016',
        'latitude' => '',
        'longitude' => '',
        'installed_date' => date('d M Y'),
        'capacity_label' => 'Residential · GPS Verified',
        'system_type' => 'Elevated GI Rooftop Structure + Earthing Rod',
        'highlights' => [],
        'summary' => '',
        'image' => 'sites/13.jpeg',
        'image_alt' => '',
        'is_placeholder' => false,
        'sort_order' => count($projectsList) + 1,
        'is_active' => true,
    ];
}

if (!$editing) {
    if ($catFilter !== 'all') {
        $projectsList = array_values(array_filter($projectsList, fn ($p) => ($p['category'] ?? '') === $catFilter));
    }
    if ($zoneFilter !== 'all') {
        $projectsList = array_values(array_filter($projectsList, fn ($p) => ($p['zone_name'] ?? '') === $zoneFilter));
    }
}
?>

<?php if ($editing): ?>
  <form method="POST" action="<?= e(solar_admin_tab_url('projects')) ?>" enctype="multipart/form-data" class="adm-form">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    <input type="hidden" name="action" value="save_project">
    <input type="hidden" name="project_id" value="<?= (int) $editing['id'] ?>">

    <!-- Essential Main Fields Only -->
    <div class="adm-card">
      <div class="adm-card__head">
        <div>
          <h2><?= $editing['id'] > 0 ? 'Edit Site: ' . e($editing['title']) : 'Add New Field Site Photo + GPS Location' ?></h2>
          <p>Choose photo, locality, PIN &amp; GPS coordinates—see the live card &amp; map pin preview on the right.</p>
        </div>
        <a href="<?= e(solar_admin_tab_url('projects')) ?>" class="adm-btn adm-btn--outline adm-btn--sm">← Back to List</a>
      </div>

      <?= solar_admin_image_field('image', '1. Upload or Choose Installation Photo *', $editing['image'], $mediaAssets) ?>

      <div class="adm-grid adm-grid--2 mt-4">
        <div class="adm-field">
          <label for="pr-title">2. Site / Project Title *</label>
          <input id="pr-title" name="title" type="text" required value="<?= e($editing['title']) ?>" placeholder="e.g. Indira Nagar Home Solar Array" class="adm-input">
        </div>
        <?= solar_admin_preset_dropdown('zone_name', '3. Lucknow Coverage Zone', $editing['zone_name'] ?? 'Lucknow', SOLAR_PROJECT_ZONES, 'Enter zone...') ?>
      </div>

      <div class="adm-grid adm-grid--3 mt-4">
        <?= solar_admin_preset_dropdown('location', '4. Locality Address *', $editing['location'], [
            'Indira Nagar, Lucknow, UP 226016',
            'Aliganj, Lucknow, UP 226024',
            'Jankipuram, Lucknow, UP 226021',
            'Vikas Nagar, Lucknow, UP 226022',
            'Rajajipuram, Lucknow, UP 226017',
            'Dubagga, Lucknow, UP 226101',
            'Bakshi Ka Talab (BKT), UP 226201',
            'Mohanlalganj, Lucknow, UP 226301',
            'Gomti Nagar, Lucknow, UP 226010',
        ], 'Full street / locality & PIN...') ?>

        <div class="adm-field">
          <label for="pr-pin">PIN Code</label>
          <input id="pr-pin" name="postal_code" type="text" value="<?= e((string) ($editing['postal_code'] ?? '')) ?>" placeholder="226016" class="adm-input">
        </div>

        <div class="adm-field">
          <label for="pr-date">Capture / Install Date</label>
          <input id="pr-date" name="installed_date" type="text" value="<?= e((string) ($editing['installed_date'] ?? '')) ?>" placeholder="30 Sep 2026" class="adm-input">
        </div>
      </div>

      <div class="sub-card mt-4">
        <div class="adm-grid adm-grid--3">
          <div class="adm-field">
            <label for="pr-lat">5. GPS Latitude (Map Pin)</label>
            <input id="pr-lat" name="latitude" type="text" value="<?= e($editing['latitude'] !== null && $editing['latitude'] !== '' ? (string) $editing['latitude'] : '') ?>" placeholder="26.881108" class="adm-input" data-geo-lat>
          </div>
          <div class="adm-field">
            <label for="pr-lng">GPS Longitude (Map Pin)</label>
            <input id="pr-lng" name="longitude" type="text" value="<?= e($editing['longitude'] !== null && $editing['longitude'] !== '' ? (string) $editing['longitude'] : '') ?>" placeholder="80.989858" class="adm-input" data-geo-lng>
          </div>
          <div class="adm-field">
            <label for="pr-geo-paste">Quick Paste Maps Link / Photo Coords</label>
            <input id="pr-geo-paste" type="text" placeholder="Paste Lat 26.88 Long 80.98 or Maps URL" class="adm-input" data-geo-paste>
          </div>
        </div>
      </div>

      <div class="adm-grid adm-grid--3 mt-4">
        <div class="adm-field">
          <label for="pr-cat">Property Type</label>
          <select id="pr-cat" name="category" class="adm-select">
            <?php foreach (SOLAR_PROPERTY_TYPES as $cat): ?>
              <option value="<?= e($cat) ?>" <?= $editing['category'] === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <?= solar_admin_preset_dropdown('capacity_label', 'Badge Label', $editing['capacity_label'], [
            'Residential · GPS Verified',
            'Commercial · GPS Verified',
            'Industrial · GPS Verified',
            '3 kW On-Grid',
            '5 kW On-Grid',
            '10 kW On-Grid',
            '25 kW Commercial',
        ], 'e.g. 5 kW On-Grid') ?>

        <div class="adm-field">
          <label for="pr-tag">Verification Tag</label>
          <select id="pr-tag" name="is_placeholder" class="adm-select">
            <option value="0" <?= empty($editing['is_placeholder']) ? 'selected' : '' ?>>Verified Lucknow / UP Site</option>
            <option value="1" <?= !empty($editing['is_placeholder']) ? 'selected' : '' ?>>Sample Placeholder</option>
          </select>
        </div>
      </div>

      <div class="adm-field mt-4">
        <label for="pr-summary">Short Description *</label>
        <textarea id="pr-summary" name="summary" rows="2" required class="adm-textarea"><?= e($editing['summary']) ?></textarea>
      </div>
    </div>

    <!-- Optional Collapse: Extra Highlights & Settings -->
    <details class="adm-optional">
      <summary>Optional: System Type, Highlights Bullet List, Visibility &amp; Sort Order</summary>
      <div class="adm-optional__body">
        <div class="adm-grid adm-grid--2">
          <?= solar_admin_preset_dropdown('system_type', 'System Architecture', $editing['system_type'], [
              'Elevated GI Rooftop Structure + Earthing Rod',
              'Elevated Bifacial GI Structure + Lightning Arrestor',
              'On-Grid Rooftop Solar + MVVNL Net Metering',
              'Hybrid Solar System with Lithium Battery Backup',
              'Solax X1-Mini On-Grid Inverter + ACDB/DCDB + Panels',
          ], 'Enter system architecture...') ?>

          <div class="adm-grid adm-grid--2">
            <div class="adm-field">
              <label for="pr-active">Visibility</label>
              <select id="pr-active" name="is_active" class="adm-select">
                <option value="1" <?= !empty($editing['is_active']) ? 'selected' : '' ?>>Published</option>
                <option value="0" <?= empty($editing['is_active']) ? 'selected' : '' ?>>Hidden</option>
              </select>
            </div>
            <div class="adm-field">
              <label for="pr-order">Sort Order</label>
              <input id="pr-order" name="sort_order" type="number" value="<?= (int) $editing['sort_order'] ?>" class="adm-input">
            </div>
          </div>
        </div>

        <?= solar_admin_repeater_single('highlights', 'Key Highlights', $editing['highlights'] ?? [], '+ Add Highlight', 'e.g. Elevated structure preserving roof walkability') ?>

        <div class="adm-grid adm-grid--2">
          <div class="adm-field"><label for="pr-slug">URL Slug (auto if blank)</label><input id="pr-slug" name="slug" type="text" value="<?= e($editing['slug']) ?>" class="adm-input"></div>
          <div class="adm-field"><label for="pr-alt">Photo Alt Text (auto if blank)</label><input id="pr-alt" name="image_alt" type="text" value="<?= e($editing['image_alt']) ?>" class="adm-input"></div>
        </div>
      </div>
    </details>

    <div class="sticky-save-bar">
      <a href="<?= e(solar_admin_tab_url('projects')) ?>" class="adm-btn adm-btn--outline" style="background:rgba(255,255,255,0.08); color:#fff; border-color:rgba(255,255,255,0.2);">Cancel</a>
      <button type="submit" class="adm-btn adm-btn--solar">Save Site &amp; Publish to Map</button>
    </div>
  </form>
<?php else: ?>
  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>Projects &amp; Geographical Map Pins (<?= count($projectsList) ?>)</h2>
        <p>Click "Edit" on any installation to see its card &amp; GPS pin live beside the form.</p>
      </div>
      <div style="display:flex; flex-wrap:wrap; gap:0.5rem; align-items:center;">
        <form method="GET" action="<?= e(solar_url('/admin')) ?>" style="display:flex; flex-wrap:wrap; gap:0.4rem;">
          <input type="hidden" name="tab" value="projects">
          <select name="zone" aria-label="Filter projects by zone" class="adm-select" style="min-height:36px; font-size:0.82rem;" onchange="this.form.submit()">
            <option value="all" <?= $zoneFilter === 'all' ? 'selected' : '' ?>>All Zones</option>
            <?php foreach (SOLAR_PROJECT_ZONES as $z): ?>
              <option value="<?= e($z) ?>" <?= $zoneFilter === $z ? 'selected' : '' ?>><?= e($z) ?></option>
            <?php endforeach; ?>
          </select>
          <select name="cat" aria-label="Filter projects by category" class="adm-select" style="min-height:36px; font-size:0.82rem;" onchange="this.form.submit()">
            <option value="all" <?= $catFilter === 'all' ? 'selected' : '' ?>>All Sectors</option>
            <?php foreach (SOLAR_PROPERTY_TYPES as $c): ?>
              <option value="<?= e($c) ?>" <?= $catFilter === $c ? 'selected' : '' ?>><?= e($c) ?></option>
            <?php endforeach; ?>
          </select>
        </form>
        <a href="<?= e(solar_admin_tab_url('projects', ['new' => 1])) ?>" class="adm-btn adm-btn--solar">+ Add New Geo Site</a>
      </div>
    </div>

    <div class="table-wrapper" tabindex="0" role="region" aria-label="Projects Table">
      <table class="adm-table">
        <thead>
          <tr>
            <th scope="col">Order</th>
            <th scope="col">Site &amp; Address</th>
            <th scope="col">Zone &amp; GPS Coordinates</th>
            <th scope="col">Tag</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($projectsList as $p):
            $hasCoords = ($p['latitude'] ?? null) !== null && ($p['longitude'] ?? null) !== null;
            ?>
            <tr>
              <th><?= (int) $p['sort_order'] ?></th>
              <td>
                <div style="display:flex; align-items:center; gap:0.75rem;">
                  <img src="<?= e(solar_asset($p['image'])) ?>" alt="" width="60" height="44" style="border-radius:0.45rem; object-fit:cover;">
                  <div>
                    <strong><?= e($p['title']) ?></strong><br>
                    <span class="adm-hint"><?= e($p['location']) ?></span>
                  </div>
                </div>
              </td>
              <td>
                <strong><?= e($p['zone_name'] ?? 'Lucknow') ?></strong>
                <?php if (!empty($p['installed_date'])): ?>
                  · <span class="adm-hint"><?= e($p['installed_date']) ?></span>
                <?php endif; ?>
                <br>
                <?php if ($hasCoords): ?>
                  <code><?= e(number_format((float) $p['latitude'], 4)) ?>°N, <?= e(number_format((float) $p['longitude'], 4)) ?>°E</code>
                <?php else: ?>
                  <span class="adm-hint">No GPS pin set</span>
                <?php endif; ?>
              </td>
              <td>
                <span class="status-pill <?= $p['is_placeholder'] ? 'status-pill--new' : 'status-pill--converted' ?>">
                  <?= $p['is_placeholder'] ? 'Sample Placeholder' : 'GPS Verified' ?>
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
