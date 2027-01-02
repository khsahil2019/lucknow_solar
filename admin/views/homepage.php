<?php
declare(strict_types=1);

$hero = $config['hero'];
$about = $config['about'];
$metrics = $config['trust_metrics'];
$whyChoose = solar_get_why_choose();
$howItWorks = solar_get_how_it_works();
$iconOptions = solar_admin_icon_options();
?>

<form method="POST" action="<?= e(solar_admin_tab_url('homepage')) ?>" enctype="multipart/form-data" class="adm-form">
  <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
  <input type="hidden" name="action" value="save_homepage_about">

  <!-- Main Card 1: Homepage Hero Banner -->
  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>Main Homepage Banner (Top Hero Section)</h2>
        <p>Change headline text, buttons, or background photo—see live preview update on the right immediately.</p>
      </div>
    </div>

    <div class="adm-grid adm-grid--3">
      <div class="adm-field">
        <label for="h-b1">Heading Line 1 (White)</label>
        <input id="h-b1" name="hero_heading_before" type="text" value="<?= e($hero['heading_before']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="h-b2">Highlight Words (Yellow)</label>
        <input id="h-b2" name="hero_heading_highlight" type="text" value="<?= e($hero['heading_highlight']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="h-b3">Heading Ending (White)</label>
        <input id="h-b3" name="hero_heading_after" type="text" value="<?= e($hero['heading_after']) ?>" class="adm-input">
      </div>
    </div>

    <div class="adm-field mt-4">
      <label for="h-sub">Supporting Subtitle Text</label>
      <textarea id="h-sub" name="hero_subtitle" rows="2" class="adm-textarea"><?= e($hero['subtitle']) ?></textarea>
    </div>

    <div class="adm-grid adm-grid--2 mt-4">
      <?= solar_admin_preset_dropdown('hero_primary_cta', 'Main Yellow Button', $hero['primary_cta'], [
          'Get Free Solar Consultation',
          'Book Free Lucknow Site Survey',
          'Request Solar Quote Today',
      ], 'Enter button label...') ?>

      <?= solar_admin_preset_dropdown('hero_secondary_cta', 'Second Glass Button', $hero['secondary_cta'], [
          'Calculate Your Solar Savings',
          'Open Solar Savings Calculator',
          'Check System Size & Price',
      ], 'Enter button label...') ?>
    </div>

    <div class="adm-grid adm-grid--2 mt-4">
      <div class="adm-field">
        <label for="h-badge">Top Pill Badge</label>
        <input id="h-badge" name="hero_badge" type="text" value="<?= e($hero['badge']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="h-trust">Trust Strip Text</label>
        <input id="h-trust" name="hero_trust_indicator" type="text" value="<?= e($hero['trust_indicator']) ?>" class="adm-input">
      </div>
    </div>

    <input type="hidden" name="hero_image_alt" value="<?= e($hero['image_alt']) ?>">
    <div class="mt-4">
      <?= solar_admin_image_field('hero_image', 'Hero Background Photo', $hero['image'], $mediaAssets, 'hero_image_upload') ?>
    </div>
  </div>

  <!-- Main Card 2: Trust Statistics Counters -->
  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>4 Homepage Counter Numbers</h2>
        <p>Uncheck "Placeholder" once you put your verified numbers.</p>
      </div>
    </div>

    <div class="adm-grid adm-grid--2">
      <?php for ($i = 0; $i < 4; $i++):
        $m = $metrics[$i] ?? ['value' => 0, 'prefix' => '', 'suffix' => '', 'label' => '', 'helper_text' => '', 'is_placeholder' => true];
        ?>
        <div class="sub-card">
          <h3>Counter #<?= $i + 1 ?></h3>
          <div class="adm-grid adm-grid--3">
            <div class="adm-field">
              <label for="st-val-<?= $i ?>">Number</label>
              <input id="st-val-<?= $i ?>" name="stat_value_<?= $i ?>" type="number" min="0" value="<?= (int) $m['value'] ?>" class="adm-input">
            </div>
            <div class="adm-field">
              <label for="st-pre-<?= $i ?>">Prefix</label>
              <input id="st-pre-<?= $i ?>" name="stat_prefix_<?= $i ?>" type="text" value="<?= e($m['prefix'] ?? '') ?>" class="adm-input">
            </div>
            <div class="adm-field">
              <label for="st-suf-<?= $i ?>">Suffix</label>
              <input id="st-suf-<?= $i ?>" name="stat_suffix_<?= $i ?>" type="text" value="<?= e($m['suffix'] ?? '') ?>" placeholder="+ / %" class="adm-input">
            </div>
          </div>
          <div class="adm-field mt-4">
            <label for="st-lbl-<?= $i ?>">Label</label>
            <input id="st-lbl-<?= $i ?>" name="stat_label_<?= $i ?>" type="text" value="<?= e($m['label']) ?>" class="adm-input">
          </div>
          <input name="stat_helper_<?= $i ?>" type="hidden" value="<?= e($m['helper_text']) ?>">
          <label class="adm-check" style="margin-top:0.35rem;">
            <input type="checkbox" name="stat_placeholder_<?= $i ?>" value="1" <?= !empty($m['is_placeholder']) ? 'checked' : '' ?>>
            <span>Mark as placeholder number</span>
          </label>
        </div>
      <?php endfor; ?>
    </div>
  </div>

  <!-- Optional Collapse 1: Why Choose & How It Works -->
  <details class="adm-optional">
    <summary>Optional: Edit "Why Choose Us" (8 Cards) &amp; "How It Works" (5 Steps)</summary>
    <div class="adm-optional__body">
      <div class="adm-grid adm-grid--2">
        <?php for ($i = 0; $i < 8; $i++):
          $w = $whyChoose[$i] ?? ['icon' => 'shield-check', 'title' => '', 'description' => ''];
          ?>
          <div class="sub-card">
            <h3>Why Choose #<?= $i + 1 ?></h3>
            <div class="adm-grid adm-grid--2">
              <div class="adm-field">
                <label>Title</label>
                <input name="why_title_<?= $i ?>" type="text" value="<?= e($w['title']) ?>" class="adm-input">
              </div>
              <div class="adm-field">
                <label>Icon Style</label>
                <select name="why_icon_<?= $i ?>" class="adm-select">
                  <?php foreach ($iconOptions as $icKey => $icLabel): ?>
                    <option value="<?= e($icKey) ?>" <?= $icKey === $w['icon'] ? 'selected' : '' ?>><?= e($icLabel) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="adm-field mt-4">
              <label>Description</label>
              <textarea name="why_desc_<?= $i ?>" rows="2" class="adm-textarea"><?= e($w['description']) ?></textarea>
            </div>
          </div>
        <?php endfor; ?>
      </div>

      <div class="adm-grid adm-grid--3 mt-4">
        <?php for ($i = 0; $i < 5; $i++):
          $st = $howItWorks[$i] ?? ['icon' => 'wrench', 'title' => '', 'description' => ''];
          ?>
          <div class="sub-card">
            <h3>Step 0<?= $i + 1 ?></h3>
            <div class="adm-field">
              <label>Step Title</label>
              <input name="step_title_<?= $i ?>" type="text" value="<?= e($st['title']) ?>" class="adm-input">
            </div>
            <div class="adm-field mt-4">
              <label>Icon Style</label>
              <select name="step_icon_<?= $i ?>" class="adm-select">
                <?php foreach ($iconOptions as $icKey => $icLabel): ?>
                  <option value="<?= e($icKey) ?>" <?= $icKey === $st['icon'] ? 'selected' : '' ?>><?= e($icLabel) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="adm-field mt-4">
              <label>Description</label>
              <textarea name="step_desc_<?= $i ?>" rows="2" class="adm-textarea"><?= e($st['description']) ?></textarea>
            </div>
          </div>
        <?php endfor; ?>
      </div>
    </div>
  </details>

  <!-- Optional Collapse 2: About Us Page Content -->
  <details class="adm-optional">
    <summary>Optional: Edit About Us Page (/about Mission, Vision &amp; Team Photo)</summary>
    <div class="adm-optional__body">
      <div class="adm-grid adm-grid--3">
        <div class="adm-field"><label>Hero Badge</label><input name="about_hero_badge" type="text" value="<?= e($about['hero_badge']) ?>" class="adm-input"></div>
        <div class="adm-field"><label>Hero Title</label><input name="about_hero_title" type="text" value="<?= e($about['hero_title']) ?>" class="adm-input"></div>
        <div class="adm-field"><label>Intro Eyebrow</label><input name="about_intro_eyebrow" type="text" value="<?= e($about['intro_eyebrow']) ?>" class="adm-input"></div>
      </div>

      <div class="adm-grid adm-grid--2">
        <div class="adm-field"><label>Hero Subtitle</label><textarea name="about_hero_subtitle" rows="2" class="adm-textarea"><?= e($about['hero_subtitle']) ?></textarea></div>
        <div class="adm-field">
          <label>Intro Heading</label>
          <input name="about_intro_heading" type="text" value="<?= e($about['intro_heading']) ?>" class="adm-input">
          <input name="about_team_image_alt" type="hidden" value="<?= e($about['team_image_alt']) ?>">
        </div>
      </div>

      <div class="adm-grid adm-grid--2">
        <div class="adm-field"><label>Intro Paragraph 1</label><textarea name="about_intro_p1" rows="3" class="adm-textarea"><?= e($about['intro_p1']) ?></textarea></div>
        <div class="adm-field"><label>Intro Paragraph 2</label><textarea name="about_intro_p2" rows="3" class="adm-textarea"><?= e($about['intro_p2']) ?></textarea></div>
      </div>

      <?= solar_admin_image_field('about_team_image', 'About Us Team / Site Photo', $about['team_image'], $mediaAssets, 'about_team_image_upload') ?>

      <div class="adm-grid adm-grid--2">
        <div class="sub-card">
          <?= solar_admin_preset_dropdown('about_mission_title', 'Mission Heading', $about['mission_title'], ['Our Mission', 'Our Engineering Mission'], 'Heading...') ?>
          <div class="adm-field mt-4"><label>Mission Statement</label><textarea name="about_mission_text" rows="3" class="adm-textarea"><?= e($about['mission_text']) ?></textarea></div>
        </div>
        <div class="sub-card">
          <?= solar_admin_preset_dropdown('about_vision_title', 'Vision Heading', $about['vision_title'], ['Our Vision', 'Our Long-Term Vision'], 'Heading...') ?>
          <div class="adm-field mt-4"><label>Vision Statement</label><textarea name="about_vision_text" rows="3" class="adm-textarea"><?= e($about['vision_text']) ?></textarea></div>
        </div>
      </div>

      <div class="adm-grid adm-grid--2">
        <?= solar_admin_repeater_single('about_quality_points', 'Quality Commitment Points', $about['quality_points'] ?? [], '+ Add Point', 'Point...') ?>
        <?= solar_admin_repeater_single('about_approach_points', 'Customer Approach Points', $about['approach_points'] ?? [], '+ Add Point', 'Point...') ?>
      </div>
    </div>
  </details>

  <div class="sticky-save-bar">
    <span>Saves Homepage banner, counter numbers &amp; optional About content.</span>
    <button type="submit" class="adm-btn adm-btn--solar">Save &amp; Publish Changes</button>
  </div>
</form>
