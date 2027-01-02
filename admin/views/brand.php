<?php
declare(strict_types=1);

$socialMap = [];
foreach ($config['socials'] as $s) {
    $socialMap[$s['platform']] = $s['href'];
}

$presetAreas = [
    'Gomti Nagar',
    'Gomti Nagar Extension',
    'Indira Nagar',
    'Aliganj',
    'Hazratganj',
    'Mahanagar',
    'Jankipuram',
    'Vikas Nagar',
    'Ashiyana',
    'Sushant Golf City',
    'Shaheed Path',
    'Chinhat',
    'Amausi Industrial Area',
    'Alambagh',
    'Rajajipuram',
    'Vrindavan Yojana',
    'Telibagh',
    'Kursi Road',
    'Faizabad Road',
    'Kanpur Road',
    'Barabanki & Nearby Districts',
];
$activeAreas = $config['service_areas'] ?? [];
$customAreas = array_values(array_diff($activeAreas, $presetAreas));

$phoneDigits = preg_replace('/\D/', '', $config['contact']['phone_display'] ?? '') ?? '';
if (strlen($phoneDigits) === 10) {
    $phoneDigits = '91' . $phoneDigits;
}
$waIsSame = $phoneDigits !== '' && $phoneDigits === ($config['contact']['whatsapp_number'] ?? '');
$mapIsGoogleAuto = str_contains((string) ($config['contact']['maps_embed_url'] ?? ''), 'google.com/maps?q=');
?>

<form method="POST" action="<?= e(solar_admin_tab_url('brand')) ?>" class="adm-form" data-brand-sync-form>
  <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
  <input type="hidden" name="action" value="save_brand_seo">

  <!-- Core Main Settings (Always Visible, Clean & Simple) -->
  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>Main Business Details (Brand, Phone, Email &amp; Address)</h2>
        <p>Edit only the essentials here—watch the Live Website Preview update on the right as you type.</p>
      </div>
    </div>

    <div class="adm-grid adm-grid--3">
      <div class="adm-field">
        <label for="b-name">Brand Name *</label>
        <input id="b-name" name="brand_name" type="text" required value="<?= e($config['brand_name']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="b-stylized">Short Name</label>
        <input id="b-stylized" name="brand_stylized" type="text" required value="<?= e($config['brand_stylized']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="b-domain">Website URL *</label>
        <input id="b-domain" name="domain" type="url" required value="<?= e($config['domain']) ?>" placeholder="https://lucknowsolar.in" class="adm-input">
      </div>
    </div>

    <div class="adm-grid adm-grid--2 mt-4">
      <?= solar_admin_preset_dropdown('tagline', 'Tagline', $config['tagline'], [
          'Power Your Future with the Sun.',
          'Clean Rooftop Solar for Lucknow Homes & Businesses.',
          'Switch to Reliable Solar Power Across Uttar Pradesh.',
      ], 'Enter custom tagline...') ?>

      <div class="adm-field">
        <label for="c-email">Official Email Address *</label>
        <input id="c-email" name="email" type="email" required value="<?= e($config['contact']['email']) ?>" class="adm-input">
      </div>
    </div>

    <div class="adm-grid adm-grid--2 mt-4">
      <div class="adm-field">
        <label for="c-phone">Mobile / Phone Number *</label>
        <input id="c-phone" name="phone_display" type="text" required value="<?= e($config['contact']['phone_display']) ?>" class="adm-input">
        <label class="adm-check" style="min-height:28px; font-size:0.78rem; color:var(--adm-muted);">
          <input id="c-auto-phone" type="checkbox" name="auto_sync_phone" value="1" checked>
          <span>Auto-update click-to-call link (<code>tel:</code>)</span>
        </label>
        <input id="c-phone-href" name="phone_href" type="hidden" value="<?= e($config['contact']['phone_href']) ?>">
      </div>

      <div class="adm-field">
        <label for="c-wa">WhatsApp Number (91 + 10 digits) *</label>
        <input id="c-wa" name="whatsapp_number" type="text" required value="<?= e($config['contact']['whatsapp_number']) ?>" class="adm-input">
        <label class="adm-check" style="min-height:28px; font-size:0.78rem; color:var(--adm-muted);">
          <input id="c-wa-same" type="checkbox" name="whatsapp_same_as_mobile" value="1" <?= $waIsSame ? 'checked' : '' ?>>
          <span>Use same number for WhatsApp button</span>
        </label>
      </div>
    </div>

    <div class="adm-grid adm-grid--3 mt-4">
      <div class="adm-field">
        <label for="c-addr1">Office Address *</label>
        <input id="c-addr1" name="address_line1" type="text" required value="<?= e($config['contact']['address_line1']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="c-addr2">Area / City &amp; State</label>
        <input id="c-addr2" name="address_line2" type="text" value="<?= e($config['contact']['address_line2']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="c-postal">PIN Code</label>
        <input id="c-postal" name="postal_code" type="text" value="<?= e($config['contact']['postal_code']) ?>" class="adm-input">
      </div>
    </div>

    <div class="mt-4" style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:0.75rem;">
      <label class="adm-check">
        <input type="checkbox" name="is_placeholder_contact" value="1" <?= !empty($config['contact']['is_placeholder_contact']) ? 'checked' : '' ?>>
        <span>Show "Placeholder Contact" reminder badge on Contact page (uncheck after putting your real number)</span>
      </label>
      <label class="adm-check">
        <input id="c-auto-maps" type="checkbox" name="auto_sync_maps" value="1" <?= $mapIsGoogleAuto ? 'checked' : '' ?>>
        <span>Auto-update Google Maps from address</span>
      </label>
    </div>
  </div>

  <!-- Optional Collapse 1: Hours & Maps -->
  <details class="adm-optional">
    <summary>Optional: Operating Hours, WhatsApp Greeting &amp; Custom Google Maps Links</summary>
    <div class="adm-optional__body">
      <div class="adm-grid adm-grid--3">
        <?= solar_admin_preset_dropdown('hours_weekdays', 'Weekdays Hours', $config['hours']['weekdays'], [
            'Mon – Fri: 9:30 AM – 7:00 PM',
            'Mon – Fri: 9:00 AM – 6:30 PM',
            'Mon – Sat: 9:30 AM – 7:00 PM',
        ], 'Enter weekday hours...') ?>

        <?= solar_admin_preset_dropdown('hours_saturday', 'Saturday Hours', $config['hours']['saturday'], [
            'Saturday: 10:00 AM – 6:00 PM',
            'Saturday: 10:00 AM – 4:00 PM',
            'Saturday: Closed',
        ], 'Enter Saturday hours...') ?>

        <?= solar_admin_preset_dropdown('hours_sunday', 'Sunday Hours', $config['hours']['sunday'], [
            'Sunday: By Appointment (Site Visits)',
            'Sunday: 10:00 AM – 2:00 PM (Site Surveys)',
            'Sunday: Closed',
        ], 'Enter Sunday hours...') ?>
      </div>

      <div class="adm-field">
        <label for="c-wa-msg">WhatsApp Default Prefill Message</label>
        <input id="c-wa-msg" name="whatsapp_prefill" type="text" value="<?= e($config['contact']['whatsapp_prefill']) ?>" class="adm-input">
      </div>

      <div class="adm-grid adm-grid--2">
        <div class="adm-field">
          <label for="c-map-url">Google Maps Button URL</label>
          <input id="c-map-url" name="maps_query_url" type="url" value="<?= e($config['contact']['maps_query_url']) ?>" class="adm-input">
        </div>
        <div class="adm-field">
          <label for="c-map-embed">Map Embed Iframe URL</label>
          <input id="c-map-embed" name="maps_embed_url" type="url" value="<?= e($config['contact']['maps_embed_url']) ?>" class="adm-input">
        </div>
      </div>
    </div>
  </details>

  <!-- Optional Collapse 2: Service Areas, City/DISCOM & Social Links -->
  <details class="adm-optional">
    <summary>Optional: City, DISCOM Utility, Covered Localities &amp; Social Links</summary>
    <div class="adm-optional__body">
      <div class="adm-grid adm-grid--3">
        <?= solar_admin_preset_dropdown('city', 'Primary City', $config['city'], ['Lucknow', 'Barabanki', 'Unnao', 'Kanpur'], 'City name...') ?>
        <?= solar_admin_preset_dropdown('state', 'State', $config['state'], ['Uttar Pradesh', 'Uttarakhand', 'Delhi NCR'], 'State name...') ?>
        <?= solar_admin_preset_dropdown('discom', 'DISCOM Utility', $config['discom'], ['MVVNL (Madhyanchal Vidyut Vitran Nigam Ltd.)', 'LESA / MVVNL', 'UPPCL / UPNEDA'], 'DISCOM...') ?>
      </div>

      <div class="adm-field">
        <label>Covered Localities &amp; Service Areas</label>
        <div class="area-check-grid">
          <?php foreach ($presetAreas as $area): ?>
            <label class="adm-check" style="min-height:30px; font-size:0.8rem;">
              <input type="checkbox" name="service_areas_checks[]" value="<?= e($area) ?>" <?= in_array($area, $activeAreas, true) ? 'checked' : '' ?>>
              <span><?= e($area) ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <?= solar_admin_repeater_single(
          'service_areas_custom',
          'Extra Localities',
          $customAreas,
          '+ Add Area',
          'e.g. Mohanlalganj or Niralanagar'
      ) ?>

      <div class="adm-grid adm-grid--4">
        <div class="adm-field"><label for="s-ig">Instagram</label><input id="s-ig" name="social_instagram" type="url" value="<?= e($socialMap['instagram'] ?? '') ?>" class="adm-input"></div>
        <div class="adm-field"><label for="s-fb">Facebook</label><input id="s-fb" name="social_facebook" type="url" value="<?= e($socialMap['facebook'] ?? '') ?>" class="adm-input"></div>
        <div class="adm-field"><label for="s-li">LinkedIn</label><input id="s-li" name="social_linkedin" type="url" value="<?= e($socialMap['linkedin'] ?? '') ?>" class="adm-input"></div>
        <div class="adm-field"><label for="s-yt">YouTube</label><input id="s-yt" name="social_youtube" type="url" value="<?= e($socialMap['youtube'] ?? '') ?>" class="adm-input"></div>
      </div>
    </div>
  </details>

  <!-- Optional Collapse 3: SEO Tags -->
  <details class="adm-optional">
    <summary>Optional: Google Search Title &amp; SEO Keywords</summary>
    <div class="adm-optional__body">
      <div class="adm-field">
        <label for="seo-title">Homepage Meta Title</label>
        <input id="seo-title" name="seo_home_title" type="text" value="<?= e($config['seo']['home_title'] ?? '') ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="seo-desc">Homepage Meta Description</label>
        <textarea id="seo-desc" name="seo_home_description" rows="2" class="adm-textarea"><?= e($config['seo']['home_description'] ?? '') ?></textarea>
      </div>
      <div class="adm-field">
        <label for="seo-kw">SEO Keywords</label>
        <textarea id="seo-kw" name="seo_keywords" rows="2" class="adm-textarea"><?= e($config['seo']['keywords'] ?? '') ?></textarea>
      </div>
    </div>
  </details>

  <div class="sticky-save-bar">
    <span>Save to update your live phone, WhatsApp, email, domain &amp; address across the entire site.</span>
    <button type="submit" class="adm-btn adm-btn--solar">Save &amp; Publish Changes</button>
  </div>
</form>
