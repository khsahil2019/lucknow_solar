<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/auth.php';
require_once dirname(__DIR__, 2) . '/includes/icons.php';
require_once dirname(__DIR__, 2) . '/includes/data.php';

function solar_admin_flash_set(string $type, string $message): void
{
    solar_start_admin_session();
    $_SESSION['admin_flash'] = ['type' => $type, 'message' => $message];
}

function solar_admin_flash_pop(): ?array
{
    solar_start_admin_session();
    $flash = $_SESSION['admin_flash'] ?? null;
    unset($_SESSION['admin_flash']);
    return is_array($flash) ? $flash : null;
}

function solar_admin_tab_url(string $tab, array $params = []): string
{
    $query = array_merge(['tab' => $tab], $params);
    return solar_url('/admin') . '?' . http_build_query($query);
}

function solar_admin_icon_options(): array
{
    return [
        'hard-hat' => 'Engineer / Hard Hat',
        'shield-check' => 'Quality Shield Check',
        'compass' => 'Custom Design Compass',
        'badge-rupee' => 'Transparent Pricing (₹)',
        'wrench' => 'Installation / Wrench',
        'headset' => 'Customer Support Headset',
        'piggy-bank' => 'Energy Savings',
        'leaf' => 'Eco / Green Technology',
        'message-square' => 'Contact / Message',
        'clipboard-check' => 'Consultation Checklist',
        'map-pinned' => 'Site Inspection Pin',
        'file-spreadsheet' => 'Proposal Document',
        'sun' => 'Solar Sun',
        'zap' => 'Power / Lightning',
    ];
}

/**
 * Renders a dropdown with presets PLUS an automatic "Custom..." input fallback.
 * Submits the selected/custom value cleanly under `$fieldName`.
 */
function solar_admin_preset_dropdown(
    string $fieldName,
    string $label,
    string $currentValue,
    array $presets,
    string $customPlaceholder = 'Enter custom value...'
): string {
    $id = 'fld-' . preg_replace('/[^a-zA-Z0-9_-]/', '-', $fieldName);
    $isPreset = in_array($currentValue, $presets, true);
    $opts = '';
    foreach ($presets as $p) {
        $sel = ($isPreset && $p === $currentValue) ? 'selected' : '';
        $opts .= sprintf('<option value="%s" %s>%s</option>', e($p), $sel, e($p));
    }
    $customSel = !$isPreset ? 'selected' : '';
    $customHidden = $isPreset ? 'hidden' : '';

    return sprintf(
        '<div class="adm-field">
          <label for="%1$s">%2$s</label>
          <div class="preset-wrap" data-preset-wrap>
            <input type="hidden" name="%3$s" value="%4$s" data-preset-value>
            <select id="%1$s" class="adm-select" data-preset-select>
              %5$s
              <option value="__custom__" %6$s>Custom (Type my own)...</option>
            </select>
            <input type="text" class="adm-input" value="%4$s" placeholder="%7$s" data-preset-custom %8$s>
          </div>
        </div>',
        e($id),
        e($label),
        e($fieldName),
        e($currentValue),
        $opts,
        $customSel,
        e($customPlaceholder),
        $customHidden
    );
}

/**
 * Renders an image dropdown + live thumbnail preview + Visual Media Browser button + file upload input.
 */
function solar_admin_image_field(string $fieldName, string $label, string $currentPath, array $mediaAssets, string $uploadInputName = ''): string
{
    $uploadName = $uploadInputName !== '' ? $uploadInputName : $fieldName . '_upload';
    $previewSrc = $currentPath !== '' ? solar_asset($currentPath) : '';
    $assetBase = solar_url('/assets/');
    $optionsHtml = '';
    $matchedInAssets = false;
    foreach ($mediaAssets as $m) {
        $sel = $m['path'] === $currentPath ? 'selected' : '';
        if ($sel !== '') {
            $matchedInAssets = true;
        }
        $optionsHtml .= sprintf(
            '<option value="%s" %s>%s (%s)</option>',
            e($m['path']),
            $sel,
            e($m['filename']),
            e($m['folder'])
        );
    }
    $keepOption = (!$matchedInAssets && $currentPath !== '')
        ? sprintf('<option value="%s" selected>Current (%s)</option>', e($currentPath), e($currentPath))
        : '';

    return sprintf(
        '<div class="adm-field">
          <label for="fld-%1$s">%2$s</label>
          <div class="image-picker-box" data-image-picker data-asset-base="%7$s">
            <div class="image-picker-preview">
              <img src="%3$s" alt="Selected preview" loading="lazy" data-image-preview>
              <div style="flex:1; display:grid; gap:0.45rem;">
                <div style="display:flex; flex-wrap:wrap; gap:0.45rem;">
                  <select id="fld-%1$s" name="%1$s" class="adm-select" style="flex:1; min-width:12rem;" data-image-select>
                    %4$s
                    %5$s
                  </select>
                  <button type="button" class="adm-btn adm-btn--navy adm-btn--sm" data-open-media-picker>Browse Visual Library</button>
                </div>
                <input type="file" name="%6$s" accept="image/jpeg,image/png,image/webp" class="adm-input" style="padding:0.4rem;" data-image-upload>
              </div>
            </div>
            <span class="adm-hint">Choose from dropdown, click "Browse Visual Library", or upload a new JPG/PNG/WebP photo (max 5 MB).</span>
          </div>
        </div>',
        e($fieldName),
        e($label),
        e($previewSrc),
        $keepOption,
        $optionsHtml,
        e($uploadName),
        e($assetBase)
    );
}

/**
 * Renders a dynamic single-input repeater list (no raw newlines/pipe syntax needed).
 */
function solar_admin_repeater_single(string $inputName, string $label, array $items, string $addLabel = '+ Add Item', string $placeholder = 'Enter item...'): string
{
    $rowsHtml = '';
    foreach ($items as $item) {
        $rowsHtml .= sprintf(
            '<div class="repeater-row" data-repeater-row>
              <div class="repeater-row__fields">
                <input type="text" name="%1$s[]" value="%2$s" placeholder="%3$s" class="adm-input">
              </div>
              <button type="button" class="repeater-remove-btn" data-repeater-remove>Remove</button>
            </div>',
            e($inputName),
            e((string) $item),
            e($placeholder)
        );
    }

    return sprintf(
        '<div class="adm-field">
          <label>%1$s</label>
          <div class="repeater-box" data-repeater>
            <div class="repeater-list" data-repeater-list>%2$s</div>
            <template data-repeater-template>
              <div class="repeater-row" data-repeater-row>
                <div class="repeater-row__fields">
                  <input type="text" name="%3$s[]" value="" placeholder="%4$s" class="adm-input">
                </div>
                <button type="button" class="repeater-remove-btn" data-repeater-remove>Remove</button>
              </div>
            </template>
            <div>
              <button type="button" class="adm-btn adm-btn--outline adm-btn--sm" data-repeater-add>%5$s</button>
            </div>
          </div>
        </div>',
        e($label),
        $rowsHtml,
        e($inputName),
        e($placeholder),
        e($addLabel)
    );
}

/**
 * Renders a dynamic two-column repeater list (e.g. Title + Detail or Label + Value).
 */
function solar_admin_repeater_pair(
    string $firstInputName,
    string $secondInputName,
    string $label,
    array $items,
    string $firstKey,
    string $secondKey,
    string $firstPh,
    string $secondPh,
    string $addLabel = '+ Add Row'
): string {
    $rowsHtml = '';
    foreach ($items as $item) {
        $rowsHtml .= sprintf(
            '<div class="repeater-row" data-repeater-row>
              <div class="repeater-row__fields repeater-row__fields--2">
                <input type="text" name="%1$s[]" value="%2$s" placeholder="%3$s" class="adm-input">
                <input type="text" name="%4$s[]" value="%5$s" placeholder="%6$s" class="adm-input">
              </div>
              <button type="button" class="repeater-remove-btn" data-repeater-remove>Remove</button>
            </div>',
            e($firstInputName),
            e((string) ($item[$firstKey] ?? '')),
            e($firstPh),
            e($secondInputName),
            e((string) ($item[$secondKey] ?? '')),
            e($secondPh)
        );
    }

    return sprintf(
        '<div class="adm-field">
          <label>%1$s</label>
          <div class="repeater-box" data-repeater>
            <div class="repeater-list" data-repeater-list>%2$s</div>
            <template data-repeater-template>
              <div class="repeater-row" data-repeater-row>
                <div class="repeater-row__fields repeater-row__fields--2">
                  <input type="text" name="%3$s[]" value="" placeholder="%4$s" class="adm-input">
                  <input type="text" name="%5$s[]" value="" placeholder="%6$s" class="adm-input">
                </div>
                <button type="button" class="repeater-remove-btn" data-repeater-remove>Remove</button>
              </div>
            </template>
            <div>
              <button type="button" class="adm-btn adm-btn--outline adm-btn--sm" data-repeater-add>%7$s</button>
            </div>
          </div>
        </div>',
        e($label),
        $rowsHtml,
        e($firstInputName),
        e($firstPh),
        e($secondInputName),
        e($secondPh),
        e($addLabel)
    );
}

function solar_admin_render_header(array $admin, string $activeTab, string $pageTitle, int $newLeadsCount = 0): void
{
    $navGroups = [
        'Operations' => [
            ['id' => 'overview', 'label' => 'Dashboard'],
            ['id' => 'enquiries', 'label' => 'Customer Enquiries', 'badge' => $newLeadsCount],
        ],
        'Site & Brand' => [
            ['id' => 'brand', 'label' => 'Brand, Phone, Email & SEO'],
            ['id' => 'homepage', 'label' => 'Hero, Stats & About Us'],
            ['id' => 'calculator', 'label' => 'Calculator Rates & Tariffs'],
        ],
        'Content Managers' => [
            ['id' => 'solutions', 'label' => 'Solar Solutions (Services)'],
            ['id' => 'projects', 'label' => 'Projects Gallery'],
            ['id' => 'testimonials', 'label' => 'Testimonials'],
            ['id' => 'subsidy', 'label' => 'Subsidy & FAQs'],
            ['id' => 'blog', 'label' => 'Blog & Guides'],
            ['id' => 'legal', 'label' => 'Privacy & Terms'],
        ],
        'System' => [
            ['id' => 'media', 'label' => 'Media Library'],
            ['id' => 'security', 'label' => 'Admin Account'],
        ],
    ];

    $csrf = solar_csrf_token();
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($pageTitle) ?> | SOLAR LUCKNOW Admin</title>
  <link rel="icon" type="image/svg+xml" href="<?= e(solar_asset('images/favicon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(solar_asset('css/admin.css')) ?>">
</head>
<body class="admin-body">
  <div class="admin-shell">
    <aside class="admin-sidebar" aria-label="Admin Navigation">
      <div>
        <div class="admin-brand">
          <span class="admin-brand__icon"><?= solar_icon('sun', 'icon-md') ?></span>
          <div>
            <p class="admin-brand__title">SOLAR LUCKNOW</p>
            <p class="admin-brand__sub">CMS &amp; Lead Admin</p>
          </div>
        </div>

        <nav class="admin-nav">
          <?php foreach ($navGroups as $groupName => $items): ?>
            <p class="admin-nav-label"><?= e($groupName) ?></p>
            <?php foreach ($items as $item):
              $isActive = $activeTab === $item['id'];
              ?>
              <a href="<?= e(solar_admin_tab_url($item['id'])) ?>" class="<?= $isActive ? 'is-active' : '' ?>" <?= $isActive ? 'aria-current="page"' : '' ?>>
                <span><?= e($item['label']) ?></span>
                <?php if (!empty($item['badge']) && (int) $item['badge'] > 0): ?>
                  <span class="nav-count"><?= (int) $item['badge'] ?></span>
                <?php endif; ?>
              </a>
            <?php endforeach; ?>
          <?php endforeach; ?>
        </nav>
      </div>

      <div class="admin-sidebar__foot">
        <a href="<?= e(solar_url('/')) ?>" target="_blank" rel="noopener noreferrer" class="adm-btn adm-btn--solar" style="width:100%;">
          View Live Website ↗
        </a>
        <form action="<?= e(solar_url('/admin/logout')) ?>" method="POST" style="margin:0;">
          <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
          <button type="submit" class="adm-btn adm-btn--outline" style="width:100%; background:rgba(255,255,255,0.08); color:#fff; border-color:rgba(255,255,255,0.18);">
            Log Out (<?= e($admin['username']) ?>)
          </button>
        </form>
      </div>
    </aside>

    <div class="admin-main">
      <header class="admin-topbar">
        <div class="admin-topbar__left">
          <h1><?= e($pageTitle) ?></h1>
        </div>

        <div class="admin-topbar__actions">
          <select
            aria-label="Switch Admin Section"
            class="mobile-nav-select"
            onchange="if (this.value) window.location.href = this.value;"
          >
            <?php foreach ($navGroups as $groupName => $items): ?>
              <optgroup label="<?= e($groupName) ?>">
                <?php foreach ($items as $item): ?>
                  <option value="<?= e(solar_admin_tab_url($item['id'])) ?>" <?= $activeTab === $item['id'] ? 'selected' : '' ?>>
                    <?= e($item['label']) ?>
                  </option>
                <?php endforeach; ?>
              </optgroup>
            <?php endforeach; ?>
          </select>

          <a href="<?= e(solar_url('/')) ?>" target="_blank" rel="noopener noreferrer" class="adm-btn adm-btn--outline adm-btn--sm">
            Live Site ↗
          </a>
          <form action="<?= e(solar_url('/admin/logout')) ?>" method="POST" style="margin:0;">
            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
            <button type="submit" class="adm-btn adm-btn--navy adm-btn--sm">Log Out</button>
          </form>
        </div>
      </header>

      <main class="admin-content">
        <?php if (!empty($admin['is_default_password'])): ?>
          <div class="adm-banner adm-banner--warning">
            <span><strong>Security Notice:</strong> You are currently using the starter admin password. Update your password under Admin Account for production security.</span>
            <a href="<?= e(solar_admin_tab_url('security')) ?>" class="adm-btn adm-btn--solar adm-btn--sm">Change Password →</a>
          </div>
        <?php endif; ?>

        <?php if ($flash = solar_admin_flash_pop()): ?>
          <div role="status" class="adm-banner adm-banner--<?= e($flash['type'] === 'error' ? 'error' : 'success') ?>">
            <span><?= e($flash['message']) ?></span>
          </div>
        <?php endif; ?>
    <?php
}

function solar_admin_render_footer(array $mediaAssets = []): void
{
    ?>
      </main>
    </div>
  </div>

  <!-- Visual Media Picker Dialog -->
  <dialog id="admin-media-modal" closedby="any" aria-labelledby="admin-media-modal-title" class="adm-dialog">
    <div class="adm-dialog__head">
      <h2 id="admin-media-modal-title">Choose Image From Library</h2>
      <button type="button" class="icon-close-btn icon-close-btn--dark" aria-label="Close media library modal" data-close-media-modal>
        <?= solar_icon('x', 'icon-md') ?>
      </button>
    </div>
    <div class="adm-dialog__body">
      <div class="media-grid">
        <?php foreach ($mediaAssets as $m): ?>
          <button
            type="button"
            class="pick-media-btn"
            data-pick-media="<?= e($m['path']) ?>"
            data-pick-src="<?= e(solar_asset($m['path'])) ?>"
          >
            <img src="<?= e(solar_asset($m['path'])) ?>" alt="<?= e($m['filename']) ?>" loading="lazy">
            <span><?= e($m['filename']) ?></span>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </dialog>

  <script defer src="<?= e(solar_asset('js/admin.js')) ?>"></script>
</body>
</html>
    <?php
}
