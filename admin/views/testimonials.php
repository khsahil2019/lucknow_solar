<?php
declare(strict_types=1);

$testimonialsList = solar_get_testimonials(true);
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$isNew = !empty($_GET['new']);
$editing = null;

if ($editId > 0) {
    foreach ($testimonialsList as $t) {
        if ($t['id'] === $editId) {
            $editing = $t;
            break;
        }
    }
} elseif ($isNew) {
    $editing = [
        'id' => 0,
        'name' => '',
        'role_or_locality' => 'Gomti Nagar, Lucknow',
        'system_badge' => '5 kW On-Grid',
        'rating' => 5,
        'quote' => '',
        'avatar' => 'images/sample-customer-1.jpg',
        'avatar_alt' => 'Customer portrait',
        'is_placeholder' => false,
        'sort_order' => count($testimonialsList) + 1,
        'is_active' => true,
    ];
}
?>

<?php if ($editing): ?>
  <form method="POST" action="<?= e(solar_admin_tab_url('testimonials')) ?>" enctype="multipart/form-data" class="adm-form">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    <input type="hidden" name="action" value="save_testimonial">
    <input type="hidden" name="testimonial_id" value="<?= (int) $editing['id'] ?>">

    <div class="adm-card">
      <div class="adm-card__head">
        <div>
          <h2><?= $editing['id'] > 0 ? 'Edit Testimonial: ' . e($editing['name']) : 'Add Customer Testimonial' ?></h2>
          <p>Switch Review Tag to "Verified Review" once adding real consented Lucknow customer feedback.</p>
        </div>
        <a href="<?= e(solar_admin_tab_url('testimonials')) ?>" class="adm-btn adm-btn--outline adm-btn--sm">← Back to Testimonials</a>
      </div>

      <div class="adm-grid adm-grid--3">
        <div class="adm-field">
          <label for="tm-name">Customer Name *</label>
          <input id="tm-name" name="name" type="text" required value="<?= e($editing['name']) ?>" class="adm-input">
        </div>
        <?= solar_admin_preset_dropdown('role_or_locality', 'Locality / Business Role', $editing['role_or_locality'], [
            'Gomti Nagar, Lucknow',
            'Indira Nagar, Lucknow',
            'Aliganj, Lucknow',
            'Sushant Golf City, Lucknow',
            'Mahanagar, Lucknow',
            'Commercial Clinic Owner, Lucknow',
            'Factory Director, Amausi Lucknow',
        ], 'Enter locality or customer role...') ?>

        <?= solar_admin_preset_dropdown('system_badge', 'System Installed Badge', $editing['system_badge'], [
            '3 kW On-Grid',
            '5 kW On-Grid',
            '8 kW Hybrid',
            '10 kW Residential',
            '25 kW Commercial',
            '50 kW Industrial',
        ], 'e.g. 6 kW On-Grid') ?>
      </div>

      <div class="adm-grid adm-grid--4 mt-4">
        <div class="adm-field">
          <label for="tm-rating">Star Rating (1–5)</label>
          <select id="tm-rating" name="rating" class="adm-select">
            <?php for ($r = 5; $r >= 1; $r--): ?>
              <option value="<?= $r ?>" <?= (int) $editing['rating'] === $r ? 'selected' : '' ?>><?= $r ?> Stars</option>
            <?php endfor; ?>
          </select>
        </div>
        <div class="adm-field">
          <label for="tm-order">Sort Order</label>
          <input id="tm-order" name="sort_order" type="number" value="<?= (int) $editing['sort_order'] ?>" class="adm-input">
        </div>
        <div class="adm-field">
          <label for="tm-active">Visibility</label>
          <select id="tm-active" name="is_active" class="adm-select">
            <option value="1" <?= !empty($editing['is_active']) ? 'selected' : '' ?>>Published on Website</option>
            <option value="0" <?= empty($editing['is_active']) ? 'selected' : '' ?>>Hidden Draft</option>
          </select>
        </div>
        <div class="adm-field">
          <label for="tm-placeholder">Authenticity Label</label>
          <select id="tm-placeholder" name="is_placeholder" class="adm-select">
            <option value="0" <?= empty($editing['is_placeholder']) ? 'selected' : '' ?>>Verified Customer Review</option>
            <option value="1" <?= !empty($editing['is_placeholder']) ? 'selected' : '' ?>>Sample Placeholder Review</option>
          </select>
        </div>
      </div>

      <div class="adm-field mt-4">
        <label for="tm-quote">Customer Review Quote *</label>
        <textarea id="tm-quote" name="quote" rows="4" required class="adm-textarea"><?= e($editing['quote']) ?></textarea>
      </div>

      <div class="mt-4">
        <?= solar_admin_image_field('avatar', 'Customer Portrait Photo', $editing['avatar'], $mediaAssets, 'avatar_upload') ?>
      </div>

      <div class="adm-field mt-4">
        <label for="tm-alt">Photo Alt Text</label>
        <input id="tm-alt" name="avatar_alt" type="text" value="<?= e($editing['avatar_alt']) ?>" class="adm-input">
      </div>
    </div>

    <div class="sticky-save-bar">
      <a href="<?= e(solar_admin_tab_url('testimonials')) ?>" class="adm-btn adm-btn--outline" style="background:rgba(255,255,255,0.08); color:#fff; border-color:rgba(255,255,255,0.2);">Cancel</a>
      <button type="submit" class="adm-btn adm-btn--solar">Save Testimonial</button>
    </div>
  </form>
<?php else: ?>
  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>Customer Testimonials (<?= count($testimonialsList) ?>)</h2>
        <p>Manage customer reviews, ratings, and portraits displayed on the Homepage.</p>
      </div>
      <a href="<?= e(solar_admin_tab_url('testimonials', ['new' => 1])) ?>" class="adm-btn adm-btn--solar">+ Add Testimonial</a>
    </div>

    <div class="table-wrapper" tabindex="0" role="region" aria-label="Testimonials Table">
      <table class="adm-table">
        <thead>
          <tr>
            <th scope="col">Order</th>
            <th scope="col">Customer</th>
            <th scope="col">Review &amp; Rating</th>
            <th scope="col">Type</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($testimonialsList as $t): ?>
            <tr>
              <th><?= (int) $t['sort_order'] ?></th>
              <td>
                <div style="display:flex; align-items:center; gap:0.75rem;">
                  <img src="<?= e(solar_asset($t['avatar'])) ?>" alt="" width="44" height="44" style="border-radius:999px; object-fit:cover;">
                  <div>
                    <strong><?= e($t['name']) ?></strong><br>
                    <span class="adm-hint"><?= e($t['role_or_locality']) ?> · <?= e($t['system_badge']) ?></span>
                  </div>
                </div>
              </td>
              <td style="max-width:24rem;">
                <strong><?= (int) $t['rating'] ?>/5 ★</strong><br>
                <span class="adm-hint"><?= e($t['quote']) ?></span>
              </td>
              <td>
                <span class="status-pill <?= $t['is_placeholder'] ? 'status-pill--new' : 'status-pill--converted' ?>">
                  <?= $t['is_placeholder'] ? 'Sample Placeholder' : 'Verified Review' ?>
                </span>
              </td>
              <td>
                <div style="display:flex; gap:0.4rem;">
                  <a href="<?= e(solar_admin_tab_url('testimonials', ['edit' => $t['id']])) ?>" class="adm-btn adm-btn--navy adm-btn--sm">Edit</a>
                  <form method="POST" action="<?= e(solar_admin_tab_url('testimonials')) ?>" onsubmit="return confirm('Delete this testimonial?');">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="delete_testimonial">
                    <input type="hidden" name="testimonial_id" value="<?= (int) $t['id'] ?>">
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
