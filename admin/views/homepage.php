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

  <!-- Hero Section -->
  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>Homepage Hero Section</h2>
        <p>Main banner, headline, CTA buttons, trust strip, and hero photography.</p>
      </div>
    </div>

    <div class="adm-grid adm-grid--3">
      <div class="adm-field">
        <label for="h-badge">Hero Top Pill</label>
        <input id="h-badge" name="hero_badge" type="text" value="<?= e($hero['badge']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="h-b1">Heading Part 1 (White)</label>
        <input id="h-b1" name="hero_heading_before" type="text" value="<?= e($hero['heading_before']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="h-b2">Heading Highlight (Solar Yellow)</label>
        <input id="h-b2" name="hero_heading_highlight" type="text" value="<?= e($hero['heading_highlight']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="h-b3">Heading Part 3 (White)</label>
        <input id="h-b3" name="hero_heading_after" type="text" value="<?= e($hero['heading_after']) ?>" class="adm-input">
      </div>
      <?= solar_admin_preset_dropdown('hero_primary_cta', 'Primary CTA Button', $hero['primary_cta'], [
          'Get Free Solar Consultation',
          'Book Free Lucknow Site Survey',
          'Request Solar Quote Today',
      ], 'Enter button label...') ?>

      <?= solar_admin_preset_dropdown('hero_secondary_cta', 'Secondary CTA Button', $hero['secondary_cta'], [
          'Calculate Your Solar Savings',
          'Open Solar Savings Calculator',
          'Check System Size & Price',
      ], 'Enter button label...') ?>
    </div>

    <div class="adm-grid adm-grid--2 mt-4">
      <div class="adm-field">
        <label for="h-sub">Hero Supporting Text</label>
        <textarea id="h-sub" name="hero_subtitle" rows="2" class="adm-textarea"><?= e($hero['subtitle']) ?></textarea>
      </div>
      <div class="adm-field">
        <label for="h-trust">Trust Indicator Strip</label>
        <input id="h-trust" name="hero_trust_indicator" type="text" value="<?= e($hero['trust_indicator']) ?>" class="adm-input">
        <label for="h-alt" style="margin-top:0.4rem;">Hero Image Alt Text</label>
        <input id="h-alt" name="hero_image_alt" type="text" value="<?= e($hero['image_alt']) ?>" class="adm-input">
      </div>
    </div>

    <div class="mt-4">
      <?= solar_admin_image_field('hero_image', 'Hero Background Photo', $hero['image'], $mediaAssets, 'hero_image_upload') ?>
    </div>
  </div>

  <!-- Trust Statistics -->
  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>Trust Statistics Counters (4 Cards)</h2>
        <p>Uncheck "Placeholder" once you enter verified installation numbers to remove the placeholder badge.</p>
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
              <label for="st-pre-<?= $i ?>">Prefix (optional)</label>
              <input id="st-pre-<?= $i ?>" name="stat_prefix_<?= $i ?>" type="text" value="<?= e($m['prefix'] ?? '') ?>" placeholder="e.g. Up to " class="adm-input">
            </div>
            <div class="adm-field">
              <label for="st-suf-<?= $i ?>">Suffix</label>
              <input id="st-suf-<?= $i ?>" name="stat_suffix_<?= $i ?>" type="text" value="<?= e($m['suffix'] ?? '') ?>" placeholder="e.g. + or %" class="adm-input">
            </div>
          </div>
          <div class="adm-grid adm-grid--2 mt-4">
            <div class="adm-field">
              <label for="st-lbl-<?= $i ?>">Label</label>
              <input id="st-lbl-<?= $i ?>" name="stat_label_<?= $i ?>" type="text" value="<?= e($m['label']) ?>" class="adm-input">
            </div>
            <div class="adm-field">
              <label for="st-hlp-<?= $i ?>">Helper Subtext</label>
              <input id="st-hlp-<?= $i ?>" name="stat_helper_<?= $i ?>" type="text" value="<?= e($m['helper_text']) ?>" class="adm-input">
            </div>
          </div>
          <label class="adm-check" style="margin-top:0.5rem;">
            <input type="checkbox" name="stat_placeholder_<?= $i ?>" value="1" <?= !empty($m['is_placeholder']) ? 'checked' : '' ?>>
            Mark as placeholder statistic
          </label>
        </div>
      <?php endfor; ?>
    </div>
  </div>

  <!-- Why Choose + How It Works -->
  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>Why Choose Solar Lucknow (8 Cards) &amp; How It Works (5 Steps)</h2>
        <p>Select descriptive icons from dropdowns and customize headlines and copy.</p>
      </div>
    </div>

    <div class="adm-grid adm-grid--2">
      <?php for ($i = 0; $i < 8; $i++):
        $w = $whyChoose[$i] ?? ['icon' => 'shield-check', 'title' => '', 'description' => ''];
        ?>
        <div class="sub-card">
          <h3>Why Choose Card #<?= $i + 1 ?></h3>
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

    <div class="adm-grid adm-grid--3 mt-6">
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

  <!-- About Us Page Content -->
  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>About Us Page Content</h2>
        <p>Controls /about mission, vision, introduction, engineering commitments, and team photo.</p>
      </div>
    </div>

    <div class="adm-grid adm-grid--3">
      <div class="adm-field">
        <label>Hero Badge</label>
        <input name="about_hero_badge" type="text" value="<?= e($about['hero_badge']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label>Hero Title</label>
        <input name="about_hero_title" type="text" value="<?= e($about['hero_title']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label>Intro Eyebrow</label>
        <input name="about_intro_eyebrow" type="text" value="<?= e($about['intro_eyebrow']) ?>" class="adm-input">
      </div>
    </div>

    <div class="adm-grid adm-grid--2 mt-4">
      <div class="adm-field">
        <label>Hero Subtitle</label>
        <textarea name="about_hero_subtitle" rows="2" class="adm-textarea"><?= e($about['hero_subtitle']) ?></textarea>
      </div>
      <div class="adm-field">
        <label>Intro Heading</label>
        <input name="about_intro_heading" type="text" value="<?= e($about['intro_heading']) ?>" class="adm-input">
        <label style="margin-top:0.4rem;">Team Photo Alt Text</label>
        <input name="about_team_image_alt" type="text" value="<?= e($about['team_image_alt']) ?>" class="adm-input">
      </div>
    </div>

    <div class="adm-grid adm-grid--2 mt-4">
      <div class="adm-field">
        <label>Intro Paragraph 1</label>
        <textarea name="about_intro_p1" rows="3" class="adm-textarea"><?= e($about['intro_p1']) ?></textarea>
      </div>
      <div class="adm-field">
        <label>Intro Paragraph 2</label>
        <textarea name="about_intro_p2" rows="3" class="adm-textarea"><?= e($about['intro_p2']) ?></textarea>
      </div>
    </div>

    <div class="mt-4">
      <?= solar_admin_image_field('about_team_image', 'About Us Team / Site Photo', $about['team_image'], $mediaAssets, 'about_team_image_upload') ?>
    </div>

    <div class="adm-grid adm-grid--2 mt-4">
      <div class="sub-card">
        <?= solar_admin_preset_dropdown('about_mission_title', 'Mission Heading', $about['mission_title'], [
            'Our Mission',
            'Our Engineering Mission',
            'Mission Statement',
        ], 'Enter mission heading...') ?>
        <div class="adm-field mt-4">
          <label>Mission Statement</label>
          <textarea name="about_mission_text" rows="3" class="adm-textarea"><?= e($about['mission_text']) ?></textarea>
        </div>
      </div>
      <div class="sub-card">
        <?= solar_admin_preset_dropdown('about_vision_title', 'Vision Heading', $about['vision_title'], [
            'Our Vision',
            'Our Long-Term Vision',
            'Vision Statement',
        ], 'Enter vision heading...') ?>
        <div class="adm-field mt-4">
          <label>Vision Statement</label>
          <textarea name="about_vision_text" rows="3" class="adm-textarea"><?= e($about['vision_text']) ?></textarea>
        </div>
      </div>
    </div>

    <div class="adm-grid adm-grid--2 mt-4">
      <?= solar_admin_repeater_single(
          'about_quality_points',
          'Quality Commitment Points',
          $about['quality_points'] ?? [],
          '+ Add Quality Point',
          'e.g. BIS & ALMM certified Tier-1 solar modules'
      ) ?>
      <?= solar_admin_repeater_single(
          'about_approach_points',
          'Customer Satisfaction Approach Points',
          $about['approach_points'] ?? [],
          '+ Add Approach Point',
          'e.g. Dedicated MVVNL net-metering & subsidy coordinator'
      ) ?>
    </div>
  </div>

  <div class="sticky-save-bar">
    <span>Saves Homepage Hero, Trust Counters, Why Choose cards, How It Works steps, and About Us content.</span>
    <button type="submit" class="adm-btn adm-btn--solar">Save Homepage &amp; About Us</button>
  </div>
</form>
