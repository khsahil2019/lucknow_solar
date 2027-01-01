<?php
declare(strict_types=1);

$p = $config['pricing_guidelines'];
?>

<form method="POST" action="<?= e(solar_admin_tab_url('calculator')) ?>" class="adm-form">
  <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
  <input type="hidden" name="action" value="save_calculator">

  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>Solar Savings Calculator Benchmarks &amp; Tariffs</h2>
        <p>Live values drive both the Homepage calculator and /solar-calculator page immediately.</p>
      </div>
    </div>

    <div class="sub-card" style="margin-bottom:1.25rem; display:flex; flex-wrap:wrap; align-items:end; justify-content:space-between; gap:1rem;">
      <div class="adm-field" style="flex:1; min-width:16rem;">
        <label for="calc-preset-select">Quick Market Pricing Preset Dropdown</label>
        <select id="calc-preset-select" class="adm-select" data-calc-preset>
          <option value="">-- Choose a Preset Tier to Auto-Fill Values Below --</option>
          <option value="standard">Standard Lucknow Benchmarks (Mono-PERC · ₹55k–₹68k/kW)</option>
          <option value="economy">Economy / Budget Package (₹48k–₹58k/kW)</option>
          <option value="premium">Premium Bifacial TOPCon / Hybrid (₹64k–₹82k/kW)</option>
        </select>
      </div>
      <span class="adm-hint">Selecting a preset populates the fields below so you can fine-tune before saving.</span>
    </div>

    <div class="adm-grid adm-grid--3">
      <div class="sub-card">
        <h3>Residential Cost / kW (₹)</h3>
        <div class="adm-grid adm-grid--2">
          <div class="adm-field">
            <label for="res-min">Min ₹ / kW</label>
            <input id="res-min" name="res_min" type="number" min="10000" value="<?= (int) $p['residential_per_kw']['min'] ?>" class="adm-input">
          </div>
          <div class="adm-field">
            <label for="res-max">Max ₹ / kW</label>
            <input id="res-max" name="res_max" type="number" min="10000" value="<?= (int) $p['residential_per_kw']['max'] ?>" class="adm-input">
          </div>
        </div>
      </div>

      <div class="sub-card">
        <h3>Commercial Cost / kW (₹)</h3>
        <div class="adm-grid adm-grid--2">
          <div class="adm-field">
            <label for="com-min">Min ₹ / kW</label>
            <input id="com-min" name="com_min" type="number" min="10000" value="<?= (int) $p['commercial_per_kw']['min'] ?>" class="adm-input">
          </div>
          <div class="adm-field">
            <label for="com-max">Max ₹ / kW</label>
            <input id="com-max" name="com_max" type="number" min="10000" value="<?= (int) $p['commercial_per_kw']['max'] ?>" class="adm-input">
          </div>
        </div>
      </div>

      <div class="sub-card">
        <h3>Industrial Cost / kW (₹)</h3>
        <div class="adm-grid adm-grid--2">
          <div class="adm-field">
            <label for="ind-min">Min ₹ / kW</label>
            <input id="ind-min" name="ind_min" type="number" min="10000" value="<?= (int) $p['industrial_per_kw']['min'] ?>" class="adm-input">
          </div>
          <div class="adm-field">
            <label for="ind-max">Max ₹ / kW</label>
            <input id="ind-max" name="ind_max" type="number" min="10000" value="<?= (int) $p['industrial_per_kw']['max'] ?>" class="adm-input">
          </div>
        </div>
      </div>
    </div>

    <div class="adm-grid adm-grid--4 mt-4">
      <div class="adm-field">
        <label for="daily-yield">Lucknow Yield (kWh / kW / Day)</label>
        <input id="daily-yield" name="daily_yield" type="number" step="0.1" min="1" max="8" value="<?= e((string) $p['avg_daily_units_per_kw_lucknow']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="tariff-res">Residential Tariff (₹ / Unit)</label>
        <input id="tariff-res" name="tariff_res" type="number" step="0.1" min="1" max="25" value="<?= e((string) $p['avg_tariff_by_property']['residential']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="tariff-com">Commercial Tariff (₹ / Unit)</label>
        <input id="tariff-com" name="tariff_com" type="number" step="0.1" min="1" max="25" value="<?= e((string) $p['avg_tariff_by_property']['commercial']) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="tariff-ind">Industrial Tariff (₹ / Unit)</label>
        <input id="tariff-ind" name="tariff_ind" type="number" step="0.1" min="1" max="25" value="<?= e((string) $p['avg_tariff_by_property']['industrial']) ?>" class="adm-input">
      </div>
    </div>

    <div class="adm-field mt-4">
      <label for="calc-disclaimer">Calculator Pricing Disclaimer</label>
      <textarea id="calc-disclaimer" name="calc_disclaimer" rows="2" class="adm-textarea"><?= e($p['disclaimer']) ?></textarea>
    </div>
  </div>

  <div class="sticky-save-bar">
    <span>Changes update the public savings calculator formulas immediately.</span>
    <button type="submit" class="adm-btn adm-btn--solar">Save Calculator Benchmarks</button>
  </div>
</form>
