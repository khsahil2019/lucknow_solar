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

  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>Brand Identity &amp; Lucknow Coverage</h2>
        <p>Every change updates header, footer, structured data (JSON-LD), privacy policy, and service-area dropdowns site-wide.</p>
      </div>
    </div>

    <div class="adm-grid adm-grid--3">
      <div class="adm-field">
        <label for="b-name">Brand Name *</label>
        <input id="b-name" name="brand_name" type="text" required value="<?= e($config['brand_name']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="b-stylized">Stylized Brand Name *</label>
        <input id="b-stylized" name="brand_stylized" type="text" required value="<?= e($config['brand_stylized']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="b-domain">Website Domain URL *</label>
        <input id="b-domain" name="domain" type="url" required value="<?= e($config['domain']) ?>" class="adm-input">
      </div>
    </div>

    <div class="adm-grid adm-grid--2 mt-4">
      <?= solar_admin_preset_dropdown('tagline', 'Brand Tagline', $config['tagline'], [
          'Power Your Future with the Sun.',
          'Clean Rooftop Solar for Lucknow Homes & Businesses.',
          'Switch to Reliable Solar Power Across Uttar Pradesh.',
      ], 'Enter custom tagline...') ?>

      <?= solar_admin_preset_dropdown('discom', 'Electricity Distribution Utility (DISCOM)', $config['discom'], [
          'MVVNL (Madhyanchal Vidyut Vitran Nigam Ltd.)',
          'LESA / MVVNL (Lucknow Urban & Rural)',
          'UPPCL / UPNEDA Registered Grid Utility',
          'PVVNL / DVVNL / PuVVNL',
      ], 'Enter DISCOM name...') ?>
    </div>

    <div class="adm-grid adm-grid--2 mt-4">
      <?= solar_admin_preset_dropdown('city', 'Primary City', $config['city'], [
          'Lucknow',
          'Barabanki',
          'Unnao',
          'Sitapur',
          'Kanpur',
          'Raebareli',
          'Ayodhya',
      ], 'Enter city name...') ?>

      <?= solar_admin_preset_dropdown('state', 'State', $config['state'], [
          'Uttar Pradesh',
          'Uttarakhand',
          'Delhi NCR',
          'Madhya Pradesh',
          'Bihar',
      ], 'Enter state name...') ?>
    </div>

    <div class="adm-field mt-4">
      <label>Covered Localities &amp; Service Areas (used on Contact Page, Homepage &amp; Form Suggestions)</label>
      <div class="area-check-grid">
        <?php foreach ($presetAreas as $area): ?>
          <label class="adm-check" style="min-height:32px; font-size:0.82rem;">
            <input type="checkbox" name="service_areas_checks[]" value="<?= e($area) ?>" <?= in_array($area, $activeAreas, true) ? 'checked' : '' ?>>
            <span><?= e($area) ?></span>
          </label>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="mt-4">
      <?= solar_admin_repeater_single(
          'service_areas_custom',
          'Custom / Additional Areas Outside Checklist',
          $customAreas,
          '+ Add Custom Area',
          'e.g. Mohanlalganj or Niralanagar'
      ) ?>
    </div>
  </div>

  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>Mobile Number, WhatsApp, Email, Office Address &amp; Map</h2>
        <p>Updating your phone, email, or address immediately updates all header links, floating WhatsApp button, footer, and contact forms.</p>
      </div>
    </div>

    <div class="adm-grid adm-grid--3">
      <div class="adm-field">
        <label for="c-phone">Mobile / Phone Display *</label>
        <input id="c-phone" name="phone_display" type="text" required value="<?= e($config['contact']['phone_display']) ?>" class="adm-input">
        <label class="adm-check" style="min-height:28px; font-size:0.78rem; color:var(--adm-muted);">
          <input id="c-auto-phone" type="checkbox" name="auto_sync_phone" value="1" checked>
          <span>Auto-sync <code>tel:</code> click-to-call link</span>
        </label>
      </div>

      <div class="adm-field">
        <label for="c-phone-href">Click-to-Call `tel:` Link</label>
        <input id="c-phone-href" name="phone_href" type="text" value="<?= e($config['contact']['phone_href']) ?>" class="adm-input">
        <span class="adm-hint">Automatically updated from Mobile Display unless unchecked.</span>
      </div>

      <div class="adm-field">
        <label for="c-wa">WhatsApp Number (91 + 10 digits) *</label>
        <input id="c-wa" name="whatsapp_number" type="text" required value="<?= e($config['contact']['whatsapp_number']) ?>" class="adm-input">
        <label class="adm-check" style="min-height:28px; font-size:0.78rem; color:var(--adm-muted);">
          <input id="c-wa-same" type="checkbox" name="whatsapp_same_as_mobile" value="1" <?= $waIsSame ? 'checked' : '' ?>>
          <span>Same as Mobile Number above</span>
        </label>
      </div>
    </div>

    <div class="adm-grid adm-grid--3 mt-4">
      <div class="adm-field">
        <label for="c-email">Official Email Address *</label>
        <input id="c-email" name="email" type="email" required value="<?= e($config['contact']['email']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="c-addr1">Office Address Line 1 *</label>
        <input id="c-addr1" name="address_line1" type="text" required value="<?= e($config['contact']['address_line1']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="c-addr2">Area / City &amp; PIN Code *</label>
        <div class="adm-grid adm-grid--2">
          <input id="c-addr2" name="address_line2" type="text" value="<?= e($config['contact']['address_line2']) ?>" class="adm-input" aria-label="Address Line 2">
          <input id="c-postal" name="postal_code" type="text" value="<?= e($config['contact']['postal_code']) ?>" class="adm-input" aria-label="PIN Code">
        </div>
      </div>
    </div>

    <div class="adm-grid adm-grid--2 mt-4">
      <div class="adm-field">
        <label for="c-wa-msg">WhatsApp Prefill Enquiry Message</label>
        <input id="c-wa-msg" name="whatsapp_prefill" type="text" value="<?= e($config['contact']['whatsapp_prefill']) ?>" class="adm-input">
      </div>
      <div class="adm-field" style="justify-content:end;">
        <label class="adm-check">
          <input type="checkbox" name="is_placeholder_contact" value="1" <?= !empty($config['contact']['is_placeholder_contact']) ? 'checked' : '' ?>>
          Show "Placeholder Contact" reminder notice (uncheck after entering your real business number &amp; address)
        </label>
      </div>
    </div>

    <div class="sub-card mt-4">
      <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:0.75rem; margin-bottom:0.75rem;">
        <h3 style="margin:0;">Google Maps Integration</h3>
        <label class="adm-check" style="min-height:28px;">
          <input id="c-auto-maps" type="checkbox" name="auto_sync_maps" value="1" <?= $mapIsGoogleAuto ? 'checked' : '' ?>>
          <span>Auto-generate Google Maps links from office address above</span>
        </label>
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

    <div class="adm-grid adm-grid--3 mt-4">
      <?= solar_admin_preset_dropdown('hours_weekdays', 'Weekdays Hours', $config['hours']['weekdays'], [
          'Mon – Fri: 9:30 AM – 7:00 PM',
          'Mon – Fri: 9:00 AM – 6:30 PM',
          'Mon – Fri: 10:00 AM – 7:00 PM',
          'Mon – Sat: 9:30 AM – 7:00 PM',
      ], 'Enter weekday hours...') ?>

      <?= solar_admin_preset_dropdown('hours_saturday', 'Saturday Hours', $config['hours']['saturday'], [
          'Saturday: 10:00 AM – 6:00 PM',
          'Saturday: 9:30 AM – 6:30 PM',
          'Saturday: 10:00 AM – 4:00 PM',
          'Saturday: Closed',
      ], 'Enter Saturday hours...') ?>

      <?= solar_admin_preset_dropdown('hours_sunday', 'Sunday Hours', $config['hours']['sunday'], [
          'Sunday: By Appointment (Site Visits)',
          'Sunday: 10:00 AM – 2:00 PM (Site Surveys)',
          'Sunday: Closed',
          'Sunday: Open 10:00 AM – 5:00 PM',
      ], 'Enter Sunday hours...') ?>
    </div>

    <div class="adm-grid adm-grid--4 mt-4">
      <div class="adm-field">
        <label for="s-ig">Instagram URL</label>
        <input id="s-ig" name="social_instagram" type="url" value="<?= e($socialMap['instagram'] ?? '') ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="s-fb">Facebook URL</label>
        <input id="s-fb" name="social_facebook" type="url" value="<?= e($socialMap['facebook'] ?? '') ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="s-li">LinkedIn URL</label>
        <input id="s-li" name="social_linkedin" type="url" value="<?= e($socialMap['linkedin'] ?? '') ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="s-yt">YouTube URL</label>
        <input id="s-yt" name="social_youtube" type="url" value="<?= e($socialMap['youtube'] ?? '') ?>" class="adm-input">
      </div>
    </div>
  </div>

  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>Global SEO &amp; Homepage Meta Tags</h2>
        <p>Optimize titles, descriptions, and local Lucknow search keywords.</p>
      </div>
    </div>

    <div class="adm-grid">
      <div class="adm-field">
        <label for="seo-title">Homepage Meta Title</label>
        <input id="seo-title" name="seo_home_title" type="text" value="<?= e($config['seo']['home_title'] ?? '') ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="seo-desc">Homepage Meta Description</label>
        <textarea id="seo-desc" name="seo_home_description" rows="2" class="adm-textarea"><?= e($config['seo']['home_description'] ?? '') ?></textarea>
      </div>
      <div class="adm-field">
        <label for="seo-kw">Global Meta Keywords</label>
        <textarea id="seo-kw" name="seo_keywords" rows="2" class="adm-textarea"><?= e($config['seo']['keywords'] ?? '') ?></textarea>
      </div>
    </div>
  </div>

  <div class="sticky-save-bar">
    <span>Changes take effect immediately across Header, Footer, Contact Page, Floating WhatsApp, and SEO tags.</span>
    <button type="submit" class="adm-btn adm-btn--solar">Save Brand, Contact &amp; SEO</button>
  </div>
</form>
