<?php
declare(strict_types=1);
?>

<div class="adm-card">
  <div class="adm-card__head">
    <div>
      <h2>Upload New Image</h2>
      <p>Upload solar installation photos, team photos, or customer portraits (JPG, PNG, WebP up to 5 MB).</p>
    </div>
  </div>

  <form method="POST" action="<?= e(solar_admin_tab_url('media')) ?>" enctype="multipart/form-data" style="display:flex; flex-wrap:wrap; gap:0.85rem; align-items:center;">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    <input type="hidden" name="action" value="upload_media">
    <input type="file" name="media_file" required accept="image/jpeg,image/png,image/webp" class="adm-input" style="max-width:24rem; padding:0.45rem;">
    <button type="submit" class="adm-btn adm-btn--solar">Upload Image</button>
  </form>
</div>

<div class="adm-card">
  <div class="adm-card__head">
    <div>
      <h2>Website Media Library (<?= count($mediaAssets) ?> files)</h2>
      <p>All files listed below are selectable across Hero, About, Solutions, Projects, Testimonials, and Blog editors.</p>
    </div>
  </div>

  <div class="media-grid">
    <?php foreach ($mediaAssets as $m): ?>
      <div class="media-tile">
        <img src="<?= e(solar_asset($m['path'])) ?>" alt="<?= e($m['filename']) ?>" loading="lazy">
        <div class="media-tile__body">
          <span class="media-tile__path"><?= e($m['path']) ?></span>
          <span class="adm-hint"><?= e($m['folder']) ?> · <?= (int) $m['size_kb'] ?> KB</span>
          <?php if ($m['folder'] === 'uploads'): ?>
            <form method="POST" action="<?= e(solar_admin_tab_url('media')) ?>" onsubmit="return confirm('Delete uploaded file <?= e($m['filename']) ?>?');">
              <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
              <input type="hidden" name="action" value="delete_media">
              <input type="hidden" name="media_path" value="<?= e($m['path']) ?>">
              <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm" style="width:100%;">Delete Upload</button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
