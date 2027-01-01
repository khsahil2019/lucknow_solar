<?php
declare(strict_types=1);

$legal = $config['legal'];
?>

<form method="POST" action="<?= e(solar_admin_tab_url('legal')) ?>" class="adm-form">
  <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
  <input type="hidden" name="action" value="save_legal">

  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>Privacy Policy (/privacy-policy)</h2>
      </div>
    </div>

    <div class="adm-grid">
      <div class="adm-field">
        <label for="leg-pu">Last Updated Label</label>
        <input id="leg-pu" name="privacy_updated" type="text" value="<?= e($legal['privacy_updated']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="leg-pc">1. Information We Collect</label>
        <textarea id="leg-pc" name="privacy_collected" rows="3" class="adm-textarea"><?= e($legal['privacy_collected']) ?></textarea>
      </div>
      <?= solar_admin_repeater_single(
          'privacy_usage',
          '2. How We Use Your Details',
          $legal['privacy_usage'] ?? [],
          '+ Add Usage Clause',
          'e.g. Scheduling rooftop inspections in Lucknow'
      ) ?>
      <div class="adm-field">
        <label for="leg-pp">3. Data Protection &amp; Non-Sharing</label>
        <textarea id="leg-pp" name="privacy_protection" rows="3" class="adm-textarea"><?= e($legal['privacy_protection']) ?></textarea>
      </div>
    </div>
  </div>

  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>Terms &amp; Conditions (/terms-and-conditions)</h2>
      </div>
    </div>

    <div class="adm-grid">
      <div class="adm-field">
        <label for="leg-tu">Last Updated Label</label>
        <input id="leg-tu" name="terms_updated" type="text" value="<?= e($legal['terms_updated']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="leg-tc">1. Indicative Calculator &amp; Savings Figures</label>
        <textarea id="leg-tc" name="terms_calculator" rows="3" class="adm-textarea"><?= e($legal['terms_calculator']) ?></textarea>
      </div>
      <div class="adm-field">
        <label for="leg-ts">2. Government Subsidy Conditions</label>
        <textarea id="leg-ts" name="terms_subsidy" rows="3" class="adm-textarea"><?= e($legal['terms_subsidy']) ?></textarea>
      </div>
      <div class="adm-field">
        <label for="leg-tp">3. Sample Visuals &amp; Design Placeholders</label>
        <textarea id="leg-tp" name="terms_placeholders" rows="2" class="adm-textarea"><?= e($legal['terms_placeholders']) ?></textarea>
      </div>
      <div class="adm-field">
        <label for="leg-tpr">4. Formal Proposals &amp; Warranties</label>
        <textarea id="leg-tpr" name="terms_proposals" rows="2" class="adm-textarea"><?= e($legal['terms_proposals']) ?></textarea>
      </div>
    </div>
  </div>

  <div class="sticky-save-bar">
    <span>Updates Privacy Policy and Terms &amp; Conditions across public legal routes.</span>
    <button type="submit" class="adm-btn adm-btn--solar">Save Privacy Policy &amp; Terms</button>
  </div>
</form>
