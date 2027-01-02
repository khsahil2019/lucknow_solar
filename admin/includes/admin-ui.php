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
              <div class="image-picker-controls">
                <div class="image-picker-controls-row">
                  <select id="fld-%1$s" name="%1$s" class="adm-select" data-image-select>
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

function solar_admin_render_header(array $admin, string $activeTab, string $pageTitle, int $newLeadsCount = 0, string $livePreviewRoute = '/'): void
{
    $cfg = solar_get_live_config();
    $navGroups = [
        'Main Controls' => [
            ['id' => 'overview', 'label' => 'Quick Dashboard'],
            ['id' => 'enquiries', 'label' => 'Customer Leads', 'badge' => $newLeadsCount],
            ['id' => 'brand', 'label' => 'Phone, Email & Domain'],
            ['id' => 'homepage', 'label' => 'Homepage Banner & Stats'],
            ['id' => 'projects', 'label' => 'Projects & Geo Map'],
        ],
        'More Sections' => [
            ['id' => 'calculator', 'label' => 'Calculator Rates'],
            ['id' => 'solutions', 'label' => 'Solar Services'],
            ['id' => 'subsidy', 'label' => 'Subsidy & FAQs'],
            ['id' => 'testimonials', 'label' => 'Customer Reviews'],
            ['id' => 'blog', 'label' => 'Blog & Guides'],
            ['id' => 'legal', 'label' => 'Privacy & Terms'],
            ['id' => 'media', 'label' => 'Photos Library'],
            ['id' => 'security', 'label' => 'Admin Password'],
        ],
    ];

    $csrf = solar_csrf_token();
    $domainHost = preg_replace('#^https?://#', '', rtrim((string) ($cfg['domain'] ?? 'https://lucknowsolar.in'), '/')) ?: 'lucknowsolar.in';
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($pageTitle) ?> | <?= e($cfg['brand_name']) ?> Admin</title>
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
            <p class="admin-brand__title"><?= e($cfg['brand_name']) ?></p>
            <p class="admin-brand__sub"><?= e($domainHost) ?> · Admin</p>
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
            <?php if ($flash['type'] !== 'error' && !empty($_GET['saved'])): ?>
              <a href="<?= e(solar_url($livePreviewRoute)) ?>" target="_blank" rel="noopener noreferrer" class="adm-btn adm-btn--solar adm-btn--sm">
                View Change on Website ↗
              </a>
            <?php endif; ?>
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

/**
 * Renders the sticky Side-by-Side Live Website Preview widget on admin edit tabs.
 */
function solar_admin_render_live_preview(string $tab, array $config, string $previewRoute = '/'): void
{
    $liveUrl = solar_url($previewRoute);
    $hero = $config['hero'];
    $contact = $config['contact'];
    $metrics = $config['trust_metrics'];

    $whereMap = [
        'brand' => [
            ['label' => 'Header Top Bar', 'url' => '/'],
            ['label' => 'Contact Page (/contact)', 'url' => '/contact'],
            ['label' => 'Footer & Call Links', 'url' => '/#site-footer'],
            ['label' => 'Floating WhatsApp', 'url' => '/contact'],
        ],
        'homepage' => [
            ['label' => 'Homepage Top Banner', 'url' => '/'],
            ['label' => '4 Stats Strip', 'url' => '/#trust-stats-heading'],
            ['label' => 'About Us Page (/about)', 'url' => '/about'],
        ],
        'projects' => [
            ['label' => 'Geographical Map (/projects)', 'url' => '/projects'],
            ['label' => 'Homepage Map & Cards', 'url' => '/#projects-heading'],
        ],
        'calculator' => [
            ['label' => 'Calculator Page (/solar-calculator)', 'url' => '/solar-calculator'],
            ['label' => 'Homepage Estimator', 'url' => '/#solar-calculator'],
        ],
        'solutions' => [
            ['label' => 'Homepage Service Cards', 'url' => '/'],
            ['label' => 'Enquiry Service Dropdown', 'url' => '/contact'],
        ],
        'testimonials' => [
            ['label' => 'Homepage Customer Reviews', 'url' => '/'],
        ],
        'subsidy' => [
            ['label' => 'Subsidy Guide (/government-subsidy)', 'url' => '/government-subsidy'],
            ['label' => 'Homepage Subsidy & FAQs', 'url' => '/'],
        ],
        'blog' => [
            ['label' => 'Blog Hub (/blog)', 'url' => '/blog'],
            ['label' => 'Homepage Guides Row', 'url' => '/'],
        ],
        'legal' => [
            ['label' => 'Privacy Policy', 'url' => '/privacy-policy'],
            ['label' => 'Terms & Conditions', 'url' => '/terms-and-conditions'],
        ],
    ];
    $whereLinks = $whereMap[$tab] ?? [['label' => 'Website', 'url' => $previewRoute]];
    ?>
    <section class="live-preview-card" aria-label="Live Website Change Preview" data-live-preview-panel data-preview-tab="<?= e($tab) ?>">
      <header class="live-preview-card__head">
        <div class="live-preview-card__title">
          <span class="live-dot" aria-hidden="true"></span>
          <span>Live Website Preview</span>
        </div>
        <div style="display:flex; flex-wrap:wrap; align-items:center; gap:0.45rem;">
          <div class="lp-tabs" role="tablist" aria-label="Preview mode">
            <button type="button" class="lp-tab-btn is-active" data-lp-switch="spot" aria-selected="true">Instant Spot</button>
            <button type="button" class="lp-tab-btn" data-lp-switch="iframe" aria-selected="false">Saved Page</button>
          </div>
          <button type="button" class="adm-preview-collapse-btn" data-lp-mobile-toggle aria-expanded="true">Hide ▴</button>
        </div>
      </header>

      <div class="live-preview-card__body" data-lp-pane="spot">
        <div class="where-pills-strip">
          <strong style="color:var(--adm-navy-900); margin-right:0.2rem;">Where edits appear on site:</strong>
          <?php foreach ($whereLinks as $wl): ?>
            <a href="<?= e(solar_url($wl['url'])) ?>" target="_blank" rel="noopener noreferrer" class="where-pill" title="Open <?= e($wl['label']) ?> on website">
              <?= e($wl['label']) ?> ↗
            </a>
          <?php endforeach; ?>
        </div>
        <p class="adm-hint" style="margin:0;">Type in any field on the editor to watch that exact spot glow and update immediately—then click <strong>Save &amp; Publish</strong> to make it permanent.</p>

        <?php if ($tab === 'brand'): ?>
          <div class="lp-spot-box">
            <div class="lp-spot-label">
              <span>Spot 1 · Website Header &amp; Navbar Logo</span>
              <span>All Pages</span>
            </div>
            <div class="lp-spot-content">
              <div class="lp-mini-topbar">
                <span><strong data-live-bind="city"><?= e($config['city']) ?></strong> · <span data-live-bind="domain"><?= e($config['domain']) ?></span></span>
                <span><strong data-live-bind="phone_display"><?= e($contact['phone_display']) ?></strong> · <span data-live-bind="email"><?= e($contact['email']) ?></span></span>
              </div>
              <div class="lp-mini-nav">
                <div>
                  <strong style="color:#0b1f3a; font-size:0.95rem;" data-live-bind="brand_name"><?= e($config['brand_name']) ?></strong>
                  <span style="display:block; font-size:0.68rem; color:#166a4e;" data-live-bind="tagline"><?= e($config['tagline']) ?></span>
                </div>
                <span class="lp-pill-green">Free Consultation</span>
              </div>
            </div>
          </div>

          <div class="lp-spot-box">
            <div class="lp-spot-label">
              <span>Spot 2 · Contact Desk, Footer &amp; WhatsApp</span>
              <span>/contact &amp; Footer</span>
            </div>
            <div class="lp-spot-content">
              <p><strong>Stylized Name:</strong> <span data-live-bind="brand_stylized"><?= e($config['brand_stylized']) ?></span></p>
              <p><strong>Call Button (`tel:`):</strong> <code data-live-bind="phone_href"><?= e($contact['phone_href']) ?></code></p>
              <p><strong>WhatsApp Link:</strong> <code>wa.me/<span data-live-bind="whatsapp_number"><?= e($contact['whatsapp_number']) ?></span></code></p>
              <p><strong>Address:</strong> <span data-live-bind="address_line1"><?= e($contact['address_line1']) ?></span>, <span data-live-bind="address_line2"><?= e($contact['address_line2']) ?></span> — <strong data-live-bind="postal_code"><?= e($contact['postal_code']) ?></strong></p>
              <p class="adm-hint" style="margin:0;" data-live-bind="hours_weekdays"><?= e($config['hours']['weekdays']) ?></p>
            </div>
          </div>

        <?php elseif ($tab === 'homepage'): ?>
          <div class="lp-spot-box">
            <div class="lp-spot-label">
              <span>Spot 1 · Homepage Top Hero Banner</span>
              <span>Top of Homepage (/)</span>
            </div>
            <div class="lp-spot-content">
              <div class="lp-mini-hero">
                <img src="<?= e(solar_asset($hero['image'])) ?>" alt="Hero preview" data-live-img="hero_image">
                <div class="lp-mini-hero__inner">
                  <span style="font-size:0.68rem; color:#fde047; font-weight:700;" data-live-bind="hero_badge"><?= e($hero['badge']) ?></span>
                  <h4>
                    <span data-live-bind="hero_heading_before"><?= e($hero['heading_before']) ?></span>
                    <span class="is-yellow" data-live-bind="hero_heading_highlight"><?= e($hero['heading_highlight']) ?></span>
                    <span data-live-bind="hero_heading_after"><?= e($hero['heading_after']) ?></span>
                  </h4>
                  <p style="font-size:0.74rem; color:#e2e8f0; margin:0;" data-live-bind="hero_subtitle"><?= e($hero['subtitle']) ?></p>
                  <div style="display:flex; flex-wrap:wrap; gap:0.4rem; margin-top:0.25rem;">
                    <span style="background:#facc15; color:#061224; padding:0.22rem 0.55rem; border-radius:0.4rem; font-size:0.7rem; font-weight:800;" data-live-bind="hero_primary_cta"><?= e($hero['primary_cta']) ?></span>
                    <span style="background:rgba(255,255,255,0.18); color:#fff; padding:0.22rem 0.55rem; border-radius:0.4rem; font-size:0.7rem; font-weight:700;" data-live-bind="hero_secondary_cta"><?= e($hero['secondary_cta']) ?></span>
                  </div>
                </div>
              </div>
              <p class="adm-hint" style="margin:0;">Trust Strip: <span data-live-bind="hero_trust_indicator"><?= e($hero['trust_indicator']) ?></span></p>
            </div>
          </div>

          <div class="lp-spot-box">
            <div class="lp-spot-label">
              <span>Spot 2 · 4 Trust Counters Bar</span>
              <span>Below Hero</span>
            </div>
            <div class="lp-spot-content">
              <div class="lp-stat-mini-grid">
                <?php for ($i = 0; $i < 4; $i++): $m = $metrics[$i] ?? []; ?>
                  <div class="lp-stat-mini">
                    <strong>
                      <span data-live-bind="stat_prefix_<?= $i ?>"><?= e($m['prefix'] ?? '') ?></span><span data-live-bind="stat_value_<?= $i ?>"><?= (int) ($m['value'] ?? 0) ?></span><span data-live-bind="stat_suffix_<?= $i ?>"><?= e($m['suffix'] ?? '') ?></span>
                    </strong>
                    <span data-live-bind="stat_label_<?= $i ?>"><?= e($m['label'] ?? '') ?></span>
                  </div>
                <?php endfor; ?>
              </div>
            </div>
          </div>

        <?php elseif ($tab === 'projects'): ?>
          <div class="lp-spot-box">
            <div class="lp-spot-label">
              <span>Spot 1 · Gallery Photo Card &amp; Map Pin</span>
              <span>/projects &amp; Homepage</span>
            </div>
            <div class="lp-spot-content">
              <img src="<?= e(solar_asset('sites/13.jpeg')) ?>" alt="Project preview" class="lp-mini-photo" data-live-img="image">
              <div style="display:flex; justify-content:space-between; gap:0.4rem; align-items:center;">
                <span class="lp-pill-green" data-live-bind="zone_name">Lucknow Zone</span>
                <span class="adm-hint" data-live-bind="installed_date">Date</span>
              </div>
              <strong style="font-size:0.95rem; color:#0b1f3a;" data-live-bind="title">Project Title</strong>
              <span style="font-size:0.78rem; color:#166a4e; font-weight:700;" data-live-bind="location">Locality &amp; Address</span>
              <span class="adm-hint">GPS Pin: <code data-live-bind="latitude">—</code>°N, <code data-live-bind="longitude">—</code>°E · PIN <span data-live-bind="postal_code">—</span></span>
              <p style="font-size:0.76rem; color:#475569; margin:0;" data-live-bind="summary">Summary preview...</p>
            </div>
          </div>

        <?php elseif ($tab === 'calculator'): ?>
          <div class="lp-spot-box">
            <div class="lp-spot-label">
              <span>Spot 1 · Live Test Calculation (₹4,500 Home Bill)</span>
              <span>/solar-calculator &amp; Homepage</span>
            </div>
            <div class="lp-spot-content" data-live-calc-preview>
              <div class="lp-stat-mini-grid">
                <div class="lp-stat-mini">
                  <strong data-calc-out="kw">~4 kW</strong>
                  <span>Suggested System</span>
                </div>
                <div class="lp-stat-mini">
                  <strong data-calc-out="cost">₹2.2L – ₹2.7L</strong>
                  <span>Est. Installation Cost</span>
                </div>
                <div class="lp-stat-mini">
                  <strong data-calc-out="monthly">₹3,200/mo</strong>
                  <span>Est. Monthly Savings</span>
                </div>
                <div class="lp-stat-mini">
                  <strong data-calc-out="payback">~4.0 yrs</strong>
                  <span>Est. Payback</span>
                </div>
              </div>
              <p class="adm-hint" style="margin:0;" data-live-bind="calc_disclaimer"><?= e($config['pricing_guidelines']['disclaimer'] ?? '') ?></p>
            </div>
          </div>

        <?php elseif ($tab === 'testimonials'): ?>
          <div class="lp-spot-box">
            <div class="lp-spot-label">
              <span>Spot 1 · Customer Testimonial Card</span>
              <span>Homepage Navy Section</span>
            </div>
            <div class="lp-spot-content" style="background:#0b1f3a; color:#ffffff; border-radius:0.75rem;">
              <span style="color:#facc15; font-weight:800;">★★★★★ <span data-live-bind="rating">5</span>/5</span>
              <p style="margin:0; font-size:0.8rem; color:#e2e8f0;" data-live-bind="quote">“Customer review quote appears here.”</p>
              <div style="display:flex; align-items:center; gap:0.65rem; margin-top:0.35rem;">
                <img src="<?= e(solar_asset('images/sample-customer-1.jpg')) ?>" alt="" width="40" height="40" style="border-radius:999px; object-fit:cover;" data-live-img="avatar">
                <div>
                  <strong style="display:block; color:#fff;" data-live-bind="name">Customer Name</strong>
                  <span style="font-size:0.72rem; color:#cbd5e1;" data-live-bind="role_or_locality">Lucknow</span> · <span style="font-size:0.72rem; color:#fde047;" data-live-bind="system_badge">Solar System</span>
                </div>
              </div>
            </div>
          </div>

        <?php else: ?>
          <div class="lp-spot-box">
            <div class="lp-spot-label">
              <span>Spot Preview · Public Card / Page</span>
              <span><?= e($previewRoute) ?></span>
            </div>
            <div class="lp-spot-content">
              <?php if (in_array($tab, ['solutions', 'blog'], true)): ?>
                <img src="<?= e(solar_asset('images/hero-solar-home.jpg')) ?>" alt="" class="lp-mini-photo" data-live-img="image">
                <span class="lp-pill-green" data-live-bind="category">Category</span>
                <strong style="font-size:0.95rem; color:#0b1f3a;" data-live-bind="title">Title preview</strong>
                <p style="margin:0; font-size:0.76rem; color:#475569;" data-live-bind="<?= $tab === 'blog' ? 'excerpt' : 'summary' ?>">Summary appears live here.</p>
              <?php elseif ($tab === 'subsidy'): ?>
                <p><strong>Subsidy Disclaimer:</strong></p>
                <p style="margin:0; font-size:0.76rem; color:#475569;" data-live-bind="disclaimer"><?= e($config['subsidy']['disclaimer'] ?? '') ?></p>
              <?php else: ?>
                <p><strong>Last Updated:</strong> <span data-live-bind="privacy_updated"><?= e($config['legal']['privacy_updated'] ?? '') ?></span></p>
                <p style="margin:0; font-size:0.76rem; color:#475569;" data-live-bind="privacy_collected"><?= e($config['legal']['privacy_collected'] ?? '') ?></p>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <div class="live-preview-card__body" data-lp-pane="iframe" hidden>
        <div class="lp-iframe-bar">
          <div style="display:flex; gap:0.35rem;">
            <button type="button" class="adm-btn adm-btn--outline adm-btn--sm" data-lp-viewport="desktop">Desktop</button>
            <button type="button" class="adm-btn adm-btn--outline adm-btn--sm" data-lp-viewport="mobile">Mobile</button>
            <button type="button" class="adm-btn adm-btn--navy adm-btn--sm" data-lp-reload>↻ Refresh</button>
          </div>
          <a href="<?= e($liveUrl) ?>" target="_blank" rel="noopener noreferrer" class="adm-btn adm-btn--solar adm-btn--sm">Open ↗</a>
        </div>
        <div class="lp-iframe-shell" data-lp-frame-shell>
          <iframe src="<?= e($liveUrl) ?>" title="Live Public Website Preview" loading="lazy" data-lp-iframe></iframe>
        </div>
      </div>
    </section>
    <?php
}
