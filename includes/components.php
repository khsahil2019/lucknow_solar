<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/icons.php';
require_once __DIR__ . '/data.php';

function solar_brand_mark(bool $inverted = false, bool $showTagline = false, ?array $config = null): string
{
    $cfg = $config ?? solar_get_live_config();
    $brandName = trim((string) ($cfg['brand_name'] ?? 'SOLAR LUCKNOW'));
    $tagline = trim((string) ($cfg['tagline'] ?? 'Power Your Future with the Sun.'));

    $words = preg_split('/\s+/', $brandName) ?: ['SOLAR', 'LUCKNOW'];
    if (count($words) > 1) {
        $lastWord = array_pop($words);
        $brandHtml = e(implode(' ', $words)) . ' <span class="text-solar">' . e($lastWord) . '</span>';
    } else {
        $brandHtml = e($brandName);
    }

    $wrapClass = $inverted ? 'brand-badge brand-badge--inverted' : 'brand-badge';
    $nameClass = $inverted ? 'brand-name brand-name--inverted' : 'brand-name';
    $tagClass = $inverted ? 'brand-tagline brand-tagline--inverted' : 'brand-tagline';

    $svg = '<svg viewBox="0 0 36 36" class="brand-logo-svg" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
      <circle cx="18" cy="11.5" r="5" fill="#fbbf24"/>
      <path d="M18 3.5V5.5M18 17.5V19.5M10 11.5H12M24 11.5H26M12.3 5.8L13.7 7.2M22.3 15.8L23.7 17.2M23.7 5.8L22.3 7.2M13.7 15.8L12.3 17.2" stroke="#fcd34d" stroke-width="1.8" stroke-linecap="round"/>
      <path d="M6.5 28.5L10.5 20.5H25.5L29.5 28.5H6.5Z" fill="#166a4e" stroke="#ffffff" stroke-width="1.4" stroke-linejoin="round"/>
      <path d="M13 20.5L11.5 28.5M18 20.5V28.5M23 20.5L24.5 28.5M8.5 24.5H27.5" stroke="#fbbf24" stroke-width="1.1"/>
    </svg>';

    $taglineHtml = $showTagline
        ? '<span class="' . $tagClass . '">' . e($tagline) . '</span>'
        : '';

    return '<span class="brand-mark">
      <span class="' . $wrapClass . '">' . $svg . '</span>
      <span class="brand-text">
        <span class="' . $nameClass . '">' . $brandHtml . '</span>
        ' . $taglineHtml . '
      </span>
    </span>';
}

function solar_render_page_hero(array $opts): void
{
    $badge = $opts['badge'] ?? '';
    $title = $opts['title'] ?? '';
    $subtitle = $opts['subtitle'] ?? '';
    $breadcrumbs = $opts['breadcrumbs'] ?? [];
    $image = $opts['image'] ?? '';
    $imageAlt = $opts['image_alt'] ?? '';
    $actionsHtml = $opts['actions_html'] ?? '';
    ?>
    <section class="page-hero">
      <?php if ($image): ?>
        <img
          src="<?= e(solar_asset($image)) ?>"
          alt="<?= e($imageAlt) ?>"
          width="1600"
          height="900"
          fetchpriority="high"
          class="page-hero__bg"
        >
      <?php endif; ?>
      <div class="page-hero__overlay"></div>
      <div class="container page-hero__content">
        <?php if (!empty($breadcrumbs)): ?>
          <nav aria-label="Breadcrumb" class="breadcrumbs">
            <ol>
              <?php foreach ($breadcrumbs as $idx => $crumb): ?>
                <li>
                  <?php if ($idx > 0): ?>
                    <?= solar_icon('chevron-right', 'crumb-sep') ?>
                  <?php endif; ?>
                  <?php if (!empty($crumb['href'])): ?>
                    <a href="<?= e(solar_url($crumb['href'])) ?>"><?= e($crumb['label']) ?></a>
                  <?php else: ?>
                    <span aria-current="page" class="crumb-current"><?= e($crumb['label']) ?></span>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ol>
          </nav>
        <?php endif; ?>

        <div class="page-hero__copy">
          <?php if ($badge): ?>
            <span class="pill-badge pill-badge--dark"><?= e($badge) ?></span>
          <?php endif; ?>
          <h1><?= e($title) ?></h1>
          <p class="page-hero__subtitle"><?= e($subtitle) ?></p>
          <?php if ($actionsHtml): ?>
            <div class="page-hero__actions"><?= $actionsHtml ?></div>
          <?php endif; ?>
        </div>
      </div>
    </section>
    <?php
}

function solar_render_trust_stats(array $config): void
{
    $metrics = $config['trust_metrics'];
    $hasPlaceholder = false;
    foreach ($metrics as $m) {
        if (!empty($m['is_placeholder'])) {
            $hasPlaceholder = true;
            break;
        }
    }
    ?>
    <section aria-labelledby="trust-stats-heading" class="trust-strip-wrap">
      <div class="container">
        <div class="trust-card">
          <div class="trust-card__header">
            <h2 id="trust-stats-heading" class="eyebrow">SOLAR LUCKNOW Snapshot</h2>
            <?php if ($hasPlaceholder): ?>
              <span class="placeholder-badge">
                <?= solar_icon('info', 'icon-sm') ?>
                Editable placeholder metrics — update via Admin Panel with verified data
              </span>
            <?php endif; ?>
          </div>

          <div class="stats-grid">
            <?php foreach ($metrics as $metric): ?>
              <div class="stat-tile">
                <p class="stat-tile__value tabular-nums">
                  <span
                    data-counter
                    data-target="<?= (int) $metric['value'] ?>"
                    data-prefix="<?= e($metric['prefix'] ?? '') ?>"
                    data-suffix="<?= e($metric['suffix'] ?? '') ?>"
                  ><?= e(($metric['prefix'] ?? '') . number_format((int) $metric['value']) . ($metric['suffix'] ?? '')) ?></span>
                </p>
                <p class="stat-tile__label"><?= e($metric['label']) ?></p>
                <p class="stat-tile__hint"><?= e($metric['helper_text']) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>
    <?php
}

function solar_render_services_grid(): void
{
    $solutions = solar_get_solutions();
    ?>
    <div class="cards-grid cards-grid--3">
      <?php foreach ($solutions as $service): ?>
        <article class="service-card reveal-on-scroll">
          <div class="service-card__media">
            <img
              src="<?= e(solar_asset($service['image'])) ?>"
              alt="<?= e($service['image_alt']) ?>"
              width="800"
              height="600"
              loading="lazy"
            >
            <div class="service-card__scrim"></div>
            <div class="service-card__badges">
              <span class="chip chip--white"><?= e($service['category']) ?></span>
              <span class="chip chip--solar"><?= e($service['badge']) ?></span>
            </div>
            <p class="service-card__cap">Capacity: <?= e($service['capacity_range']) ?></p>
          </div>
          <div class="service-card__body">
            <div>
              <h3><?= e($service['title']) ?></h3>
              <p><?= e($service['summary']) ?></p>
            </div>
            <div class="service-card__footer">
              <a href="<?= e(solar_url($service['dedicated_route'])) ?>" class="link-arrow">
                Learn More <?= solar_icon('arrow-right', 'icon-sm') ?>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <?php
}

function solar_render_calculator(array $config, string $sourcePage = '/solar-calculator'): void
{
    $pricing = $config['pricing_guidelines'];
    $calcConfigJson = json_encode([
        'residentialPerKw' => $pricing['residential_per_kw'],
        'commercialPerKw' => $pricing['commercial_per_kw'],
        'industrialPerKw' => $pricing['industrial_per_kw'],
        'dailyYieldPerKw' => $pricing['avg_daily_units_per_kw_lucknow'],
        'tariffs' => $pricing['avg_tariff_by_property'],
        'disclaimer' => $pricing['disclaimer'],
    ], JSON_UNESCAPED_SLASHES);
    ?>
    <div
      class="calculator-shell"
      data-solar-calculator
      data-source-page="<?= e($sourcePage) ?>"
      data-config="<?= e($calcConfigJson ?: '{}') ?>"
    >
      <div class="calculator-controls">
        <div class="calc-head">
          <span class="icon-box icon-box--mint"><?= solar_icon('calculator', 'icon-md') ?></span>
          <div>
            <h3>Customize Your Usage Inputs</h3>
            <p>Calculates sizing &amp; savings estimates tailored to Lucknow irradiance</p>
          </div>
        </div>

        <fieldset class="calc-fieldset">
          <legend>1. Select Property Type</legend>
          <div class="property-toggle-grid">
            <button type="button" class="prop-btn is-active" data-prop="residential" aria-pressed="true">
              <?= solar_icon('home', 'icon-sm') ?> Residential
            </button>
            <button type="button" class="prop-btn" data-prop="commercial" aria-pressed="false">
              <?= solar_icon('building', 'icon-sm') ?> Commercial
            </button>
            <button type="button" class="prop-btn" data-prop="industrial" aria-pressed="false">
              <?= solar_icon('factory', 'icon-sm') ?> Industrial
            </button>
          </div>
        </fieldset>

        <div class="calc-block">
          <div class="calc-mode-header">
            <span class="calc-label-title">2. Enter Electricity Usage</span>
            <div class="mode-switch" role="group" aria-label="Input measurement mode">
              <button type="button" class="mode-btn is-active" data-mode="bill" aria-pressed="true">Monthly Bill (₹)</button>
              <button type="button" class="mode-btn" data-mode="units" aria-pressed="false">Monthly Units (kWh)</button>
            </div>
          </div>

          <div class="calc-input-card" data-panel="bill">
            <div class="calc-input-row">
              <label for="calc-bill-input">Monthly Electricity Bill (₹)</label>
              <div class="prefix-input-wrap">
                <span class="input-prefix">₹</span>
                <input id="calc-bill-input" type="number" min="500" max="2000000" step="500" value="4500" class="solar-input solar-input--num tabular-nums">
              </div>
            </div>
            <input id="calc-bill-range" type="range" aria-label="Adjust monthly electricity bill in rupees" min="1000" max="25000" step="500" value="4500" class="solar-range">
            <div class="range-scale tabular-nums">
              <span>₹1,000</span>
              <span data-bill-max-label>₹25,000+</span>
            </div>
          </div>

          <div class="calc-input-card" data-panel="units" hidden>
            <div class="calc-input-row">
              <label for="calc-units-input">Monthly Consumption (Units / kWh)</label>
              <div class="suffix-input-wrap">
                <input id="calc-units-input" type="number" min="50" max="200000" step="25" value="625" class="solar-input solar-input--num tabular-nums">
                <span class="input-suffix">kWh</span>
              </div>
            </div>
            <input id="calc-units-range" type="range" aria-label="Adjust monthly consumption in units" min="100" max="3200" step="50" value="625" class="solar-range">
            <div class="range-scale tabular-nums">
              <span>100 units</span>
              <span data-units-max-label>3,200+ units</span>
            </div>
          </div>
        </div>

        <div class="calc-block">
          <label for="calc-city-input" class="calc-label-title">3. City or PIN Code (<?= e($config['state']) ?>)</label>
          <input id="calc-city-input" type="text" list="calc-city-areas" value="<?= e($config['city'] . ' (' . $config['contact']['postal_code'] . ')') ?>" placeholder="e.g. Gomti Nagar, Lucknow 226010" class="solar-input">
          <datalist id="calc-city-areas">
            <?php foreach ($config['service_areas'] as $area): ?>
              <option value="<?= e($area . ', ' . $config['city']) ?>">
            <?php endforeach; ?>
          </datalist>
        </div>

        <div class="notice-box notice-box--amber">
          <p class="notice-box__title"><?= solar_icon('info', 'icon-sm') ?> Clearly Labelled Planning Estimates Only</p>
          <p data-calc-assumptions class="notice-box__body">
            Figures shown are indicative estimates for Lucknow assuming ~4.1 kWh/kW/day solar yield and an indicative tariff of ₹7.2/unit. Actual generation, system price, and savings depend on site inspection, roof shading, sanctioned load, tariff slab, equipment selection, and applicable MNRE/UPNEDA/DISCOM policies.
          </p>
        </div>
      </div>

      <div class="calculator-results">
        <div class="calc-results-top">
          <div class="calc-results-meta">
            <span class="pill-badge pill-badge--solar"><?= solar_icon('zap', 'icon-sm') ?> Estimated Solar Sizing</span>
            <span class="roof-area-label" data-out="roof-area">Approx. 450 sq. ft. roof needed</span>
          </div>

          <div class="calc-kpi-grid">
            <div class="calc-kpi">
              <p class="calc-kpi__label">Suggested Capacity</p>
              <p class="calc-kpi__val calc-kpi__val--solar tabular-nums" data-out="capacity">5 kW</p>
              <p class="calc-kpi__sub" data-out="units-note">Est. consumption ~625 units/mo</p>
            </div>
            <div class="calc-kpi">
              <p class="calc-kpi__label">Est. Annual Savings</p>
              <p class="calc-kpi__val calc-kpi__val--green tabular-nums" data-out="annual-savings">₹51,300</p>
              <p class="calc-kpi__sub" data-out="monthly-savings-sub">~₹4,275 / month estimated</p>
            </div>
          </div>

          <dl class="calc-breakdown tabular-nums">
            <div>
              <dt>Approx. Installation Cost Range</dt>
              <dd data-out="cost-range">₹2,75,000 – ₹3,40,000</dd>
            </div>
            <div data-subsidy-row>
              <dt>Indicative Subsidy Reference (If Eligible)</dt>
              <dd class="text-solar" data-out="subsidy-cap">Up to ₹1,08,000</dd>
            </div>
            <div>
              <dt>Estimated Monthly Bill Savings</dt>
              <dd class="text-emerald" data-out="monthly-savings">~₹4,275 / mo</dd>
            </div>
            <div>
              <dt>Estimated Payback Period</dt>
              <dd data-out="payback">~3.4 – 4.5 years</dd>
            </div>
            <div>
              <dt><?= solar_icon('leaf', 'icon-sm text-emerald') ?> Estimated Annual CO₂ Avoided</dt>
              <dd class="text-emerald" data-out="co2">~6,052 kg / yr</dd>
            </div>
          </dl>

          <p class="calc-subsidy-note">
            <?= solar_icon('battery-charging', 'icon-sm text-solar') ?>
            <span data-out="subsidy-note">Indicative residential on-grid subsidy potential: up to ₹78,000 (PM Surya Ghar Central CFA) + up to ₹30,000 (UP state top-up subject to active UPNEDA terms &amp; DCR panel compliance).</span>
          </p>
        </div>

        <div class="calc-results-bottom">
          <button type="button" class="btn btn--solar btn--full" data-calc-cta>
            Get Exact Site Quote &amp; Roof Assessment <?= solar_icon('arrow-right', 'icon-sm') ?>
          </button>
          <p class="calc-disclaimer">
            <?= solar_icon('check-circle', 'icon-sm text-emerald') ?>
            <?= e($pricing['disclaimer']) ?>
          </p>
        </div>
      </div>
    </div>
    <?php
}

function solar_render_subsidy_section(bool $compact = false, string $sourcePage = '/'): void
{
    $data = solar_get_subsidy_data();
    ?>
    <section aria-labelledby="subsidy-section-heading" class="section section--tinted">
      <div class="container">
        <div class="section-header-row">
          <div class="section-header">
            <span class="pill-badge pill-badge--mint"><?= solar_icon('landmark', 'icon-sm') ?> PM Surya Ghar: Muft Bijli Yojana + UP Policy Overview</span>
            <h2 id="subsidy-section-heading">Government Rooftop Solar Subsidy in Uttar Pradesh</h2>
            <p>Eligible residential homeowners in Lucknow (under MVVNL) installing DCR-compliant grid-connected rooftop solar can apply through the national portal for Central Financial Assistance plus applicable Uttar Pradesh state top-up support.</p>
          </div>

          <button
            type="button"
            class="btn btn--green shrink-0"
            data-open-consultation
            data-service="PM Surya Ghar Subsidy Assistance"
            data-property="Residential"
            data-source="<?= e($sourcePage) ?>"
            data-heading="Get Help With Your Solar Subsidy Application"
          >
            Get Help With Your Solar Subsidy Application
          </button>
        </div>

        <div class="table-card">
          <div class="table-scroll">
            <table class="data-table">
              <caption class="visually-hidden">Current PM Surya Ghar and Uttar Pradesh residential rooftop solar subsidy structure</caption>
              <thead>
                <tr>
                  <th scope="col">Residential System Capacity</th>
                  <th scope="col">Central CFA (PM Surya Ghar)</th>
                  <th scope="col">UP State Top-Up (UPNEDA)</th>
                  <th scope="col" class="text-solar">Combined Indicative Potential</th>
                  <th scope="col">Key Conditions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($data['tiers'] as $tier): ?>
                  <tr>
                    <th scope="row"><?= e($tier['capacity']) ?></th>
                    <td><?= e($tier['central_subsidy']) ?></td>
                    <td><?= e($tier['up_state_top_up']) ?></td>
                    <td class="highlight-cell"><?= e($tier['combined_potential']) ?></td>
                    <td class="muted-cell"><?= e($tier['notes']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="cards-grid cards-grid--2 mt-8">
          <div class="info-card">
            <h3>Eligibility Overview</h3>
            <ul class="check-list">
              <?php foreach ($data['eligibility'] as $rule): ?>
                <li><?= solar_icon('check-circle', 'icon-sm text-green') ?><span><?= e($rule) ?></span></li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="info-card">
            <h3>Documents Required</h3>
            <ul class="doc-list">
              <?php foreach ($data['documents'] as $doc): ?>
                <li>
                  <?= solar_icon('file-text', 'icon-sm text-amber') ?>
                  <div>
                    <strong><?= e($doc['title']) ?></strong>
                    <p><?= e($doc['detail']) ?></p>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>

        <?php if (!$compact): ?>
          <div class="info-card mt-8">
            <h3>Official Application &amp; DBT Process</h3>
            <ol class="steps-grid mt-6">
              <?php foreach ($data['steps'] as $step): ?>
                <li class="step-box">
                  <span class="step-box__num">STEP <?= e($step['step']) ?></span>
                  <h4><?= e($step['title']) ?></h4>
                  <p><?= e($step['description']) ?></p>
                </li>
              <?php endforeach; ?>
            </ol>
          </div>
        <?php endif; ?>

        <div class="disclaimer-banner mt-6">
          <div class="disclaimer-banner__text">
            <?= solar_icon('alert-triangle', 'icon-md text-amber-dark') ?>
            <p><strong>Important Subsidy Disclaimer:</strong> <?= e($data['disclaimer'] ?? 'Government subsidies are subject to prevailing MNRE, UPNEDA, and DISCOM (MVVNL) scheme guidelines.') ?></p>
          </div>
          <?php if ($compact): ?>
            <a href="<?= e(solar_url('/government-subsidy')) ?>" class="disclaimer-banner__link">Read Full Subsidy Guide →</a>
          <?php endif; ?>
        </div>
      </div>
    </section>
    <?php
}

function solar_render_why_choose(): void
{
    $reasons = solar_get_why_choose();
    ?>
    <section aria-labelledby="why-choose-heading" class="section section--tint-light">
      <div class="container">
        <div class="section-header">
          <span class="eyebrow">The SOLAR LUCKNOW Standard</span>
          <h2 id="why-choose-heading">Why Choose Solar Lucknow?</h2>
          <p>Built on honest engineering, local MVVNL familiarity, and long-term after-sales accountability rather than aggressive sales promises.</p>
        </div>

        <div class="cards-grid cards-grid--4 mt-10">
          <?php foreach ($reasons as $item): ?>
            <div class="feature-card reveal-on-scroll">
              <span class="icon-box icon-box--mint"><?= solar_icon($item['icon'], 'icon-md') ?></span>
              <h3><?= e($item['title']) ?></h3>
              <p><?= e($item['description']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

function solar_render_project_gallery(string $sourcePage = '/projects'): void
{
    $projects = solar_get_projects();
    $hasPlaceholders = false;
    foreach ($projects as $proj) {
        if (!empty($proj['is_placeholder'])) {
            $hasPlaceholders = true;
            break;
        }
    }
    ?>
    <div class="gallery-wrapper" data-project-gallery data-source-page="<?= e($sourcePage) ?>">
      <div class="gallery-toolbar">
        <div role="group" aria-label="Filter solar projects by property sector" class="filter-pills">
          <?php foreach (['All', 'Residential', 'Commercial', 'Industrial'] as $idx => $cat): ?>
            <button
              type="button"
              class="filter-pill <?= $idx === 0 ? 'is-active' : '' ?>"
              data-filter-cat="<?= e($cat) ?>"
              aria-pressed="<?= $idx === 0 ? 'true' : 'false' ?>"
            ><?= e($cat) ?></button>
          <?php endforeach; ?>
        </div>
        <?php if ($hasPlaceholders): ?>
          <span class="placeholder-badge">
            <?= solar_icon('info', 'icon-sm') ?>
            Sample visuals shown as design placeholders pending real site photography
          </span>
        <?php endif; ?>
      </div>

      <div class="cards-grid cards-grid--3 mt-8">
        <?php foreach ($projects as $p):
          $payload = [
              'title' => $p['title'],
              'category' => $p['category'],
              'location' => $p['location'],
              'capacityLabel' => $p['capacity_label'],
              'systemType' => $p['system_type'],
              'highlights' => $p['highlights'],
              'summary' => $p['summary'],
              'image' => solar_asset($p['image']),
              'imageAlt' => $p['image_alt'],
          ];
          ?>
          <article class="project-card reveal-on-scroll" data-project-card data-category="<?= e($p['category']) ?>">
            <div class="project-card__media">
              <img
                src="<?= e(solar_asset($p['image'])) ?>"
                alt="<?= e($p['image_alt']) ?>"
                width="800"
                height="600"
                loading="lazy"
              >
              <div class="project-card__badges">
                <span class="chip chip--navy"><?= e($p['capacity_label']) ?></span>
                <?php if (!empty($p['is_placeholder'])): ?>
                  <span class="chip chip--white">Sample Placeholder</span>
                <?php endif; ?>
              </div>
              <button
                type="button"
                class="zoom-btn"
                aria-label="Inspect project details for <?= e($p['title']) ?>"
                data-open-project="<?= e(json_encode($payload, JSON_UNESCAPED_SLASHES)) ?>"
              >
                <?= solar_icon('maximize', 'icon-sm') ?>
              </button>
            </div>
            <div class="project-card__body">
              <div>
                <p class="project-card__loc"><?= solar_icon('map-pin', 'icon-xs') ?> <?= e($p['location']) ?></p>
                <h3><?= e($p['title']) ?></h3>
                <p><?= e($p['summary']) ?></p>
              </div>
              <div class="project-card__footer">
                <button
                  type="button"
                  class="text-link-btn"
                  data-open-project="<?= e(json_encode($payload, JSON_UNESCAPED_SLASHES)) ?>"
                >
                  View Configuration Specs →
                </button>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
    <?php
}

function solar_render_how_it_works(): void
{
    $steps = solar_get_how_it_works();
    ?>
    <section aria-labelledby="how-it-works-heading" class="section">
      <div class="container">
        <div class="section-header section-header--center">
          <span class="eyebrow">Simple 5-Step Journey</span>
          <h2 id="how-it-works-heading">How Going Solar Works in Lucknow</h2>
          <p>From your first electricity bill check to net-meter commissioning and ongoing rooftop care.</p>
        </div>

        <ol class="cards-grid cards-grid--5 mt-12">
          <?php foreach ($steps as $step): ?>
            <li class="process-card reveal-on-scroll">
              <div class="process-card__top">
                <span class="icon-box icon-box--navy"><?= solar_icon($step['icon'], 'icon-md') ?></span>
                <span class="process-card__num"><?= e($step['num']) ?></span>
              </div>
              <h3><?= e($step['title']) ?></h3>
              <p><?= e($step['description']) ?></p>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
    </section>
    <?php
}

function solar_render_testimonials(): void
{
    $items = solar_get_testimonials();
    $hasPlaceholders = false;
    foreach ($items as $t) {
        if (!empty($t['is_placeholder'])) {
            $hasPlaceholders = true;
            break;
        }
    }
    ?>
    <section aria-labelledby="testimonials-heading" class="section section--navy">
      <div class="container">
        <div class="section-header-row">
          <div class="section-header section-header--inverted">
            <span class="eyebrow eyebrow--solar">Customer Experience</span>
            <h2 id="testimonials-heading">Stories From Solar Adopters</h2>
            <p>Hear from Lucknow homeowners, institutions, and commercial teams running rooftop solar installations.</p>
          </div>
          <?php if ($hasPlaceholders): ?>
            <span class="pill-badge pill-badge--dark">
              <?= solar_icon('info', 'icon-sm') ?> Clearly marked sample testimonials (design placeholders)
            </span>
          <?php endif; ?>
        </div>

        <div class="cards-grid cards-grid--3 mt-10">
          <?php foreach ($items as $item): ?>
            <article class="testimonial-card reveal-on-scroll">
              <div>
                <div class="testimonial-card__top">
                  <div class="stars" aria-label="Rating <?= (int) $item['rating'] ?> out of 5">
                    <?php for ($i = 0; $i < (int) $item['rating']; $i++): ?>
                      <?= solar_icon('star', 'star-icon') ?>
                    <?php endfor; ?>
                  </div>
                  <?php if (!empty($item['is_placeholder'])): ?>
                    <span class="chip chip--dark-pill">Sample Placeholder</span>
                  <?php endif; ?>
                </div>
                <blockquote>“<?= e($item['quote']) ?>”</blockquote>
              </div>
              <div class="testimonial-card__author">
                <img
                  src="<?= e(solar_asset($item['avatar'])) ?>"
                  alt="<?= e($item['avatar_alt']) ?>"
                  width="56"
                  height="56"
                  loading="lazy"
                >
                <div>
                  <p class="author-name"><?= e($item['name']) ?></p>
                  <p class="author-meta"><?= e($item['role_or_locality']) ?></p>
                  <span class="author-badge"><?= e($item['system_badge']) ?></span>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

function solar_render_faq_accordion(array $items, string $title = 'Frequently Asked Questions', bool $showFilter = true, string $headingId = 'faq-section-heading'): void
{
    ?>
    <section aria-labelledby="<?= e($headingId) ?>" class="faq-section" data-faq-accordion>
      <div class="section-header-row">
        <div>
          <span class="eyebrow">Clear Answers</span>
          <h2 id="<?= e($headingId) ?>"><?= e($title) ?></h2>
        </div>

        <?php if ($showFilter): ?>
          <div role="group" aria-label="Filter questions by topic" class="filter-pills">
            <?php foreach (['All', 'General', 'Subsidy', 'Technical'] as $idx => $cat): ?>
              <button
                type="button"
                class="filter-pill filter-pill--sm <?= $idx === 0 ? 'is-active' : '' ?>"
                data-faq-filter="<?= e($cat) ?>"
                aria-pressed="<?= $idx === 0 ? 'true' : 'false' ?>"
              ><?= e($cat) ?></button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="accordion-list mt-6">
        <?php foreach ($items as $item): ?>
          <details class="solar-accordion-item" data-faq-category="<?= e($item['category']) ?>">
            <summary>
              <span class="summary-left">
                <?= solar_icon('chevron-down', 'accordion-chevron') ?>
                <span><?= e($item['question']) ?></span>
              </span>
              <span class="faq-cat-pill"><?= e($item['category']) ?></span>
            </summary>
            <div class="accordion-body">
              <p><?= e($item['answer']) ?></p>
            </div>
          </details>
        <?php endforeach; ?>
      </div>
    </section>
    <?php
}

function solar_render_enquiry_form(array $config, array $opts = []): void
{
    static $formCount = 0;
    $formCount++;
    $fid = 'enquiry-form-' . $formCount;

    $defaultService = $opts['default_service'] ?? 'Residential Rooftop Solar';
    $defaultProperty = $opts['default_property'] ?? 'Residential';
    $defaultBill = $opts['default_bill'] ?? '';
    $sourcePage = $opts['source_page'] ?? solar_current_route();
    $compact = !empty($opts['compact']);
    $title = $opts['title'] ?? '';
    $subtitle = $opts['subtitle'] ?? '';
    ?>
    <form
      id="<?= e($fid) ?>"
      action="<?= e(solar_url('/api/enquiries.php')) ?>"
      method="POST"
      novalidate
      data-enquiry-form
      data-whatsapp-number="<?= e($config['contact']['whatsapp_number']) ?>"
      <?= $title ? 'aria-labelledby="' . e($fid) . '-title"' : '' ?>
      class="enquiry-form"
    >
      <?php if ($title): ?>
        <div class="form-intro">
          <h3 id="<?= e($fid) ?>-title"><?= e($title) ?></h3>
          <?php if ($subtitle): ?><p><?= e($subtitle) ?></p><?php endif; ?>
        </div>
      <?php endif; ?>

      <div class="form-alert form-alert--error" role="alert" data-form-server-error hidden></div>
      <div class="form-success-box" role="status" aria-live="polite" data-form-success hidden></div>

      <!-- Anti-spam honeypot hidden from users and screen readers -->
      <div class="visually-hidden" aria-hidden="true">
        <label for="<?= e($fid) ?>-website">Website</label>
        <input id="<?= e($fid) ?>-website" name="website" type="text" tabindex="-1" autocomplete="off" value="">
      </div>

      <input type="hidden" name="sourcePage" value="<?= e($sourcePage) ?>">

      <div class="form-grid <?= $compact ? 'form-grid--compact' : '' ?>">
        <div class="field-group">
          <label for="<?= e($fid) ?>-fullName">Full Name <span aria-hidden="true" class="req">*</span></label>
          <input
            id="<?= e($fid) ?>-fullName"
            name="fullName"
            type="text"
            required
            minlength="2"
            maxlength="100"
            autocomplete="name"
            enterkeyhint="next"
            placeholder="e.g. Rajesh Verma"
            data-error="<?= e($fid) ?>-fullName-err"
            class="solar-input"
          >
          <span id="<?= e($fid) ?>-fullName-err" class="field-error" hidden></span>
        </div>

        <div class="field-group">
          <label for="<?= e($fid) ?>-mobileNumber">Mobile Number <span aria-hidden="true" class="req">*</span></label>
          <span id="<?= e($fid) ?>-mobile-hint" class="field-hint">10-digit Indian mobile number</span>
          <input
            id="<?= e($fid) ?>-mobileNumber"
            name="mobileNumber"
            type="tel"
            required
            inputmode="tel"
            autocomplete="tel-national"
            enterkeyhint="next"
            placeholder="e.g. 98390 12345"
            aria-describedby="<?= e($fid) ?>-mobile-hint"
            data-error="<?= e($fid) ?>-mobileNumber-err"
            class="solar-input"
          >
          <span id="<?= e($fid) ?>-mobileNumber-err" class="field-error" hidden></span>
        </div>

        <div class="field-group">
          <label for="<?= e($fid) ?>-email">Email Address <span aria-hidden="true" class="req">*</span></label>
          <input
            id="<?= e($fid) ?>-email"
            name="email"
            type="email"
            required
            autocomplete="email"
            autocorrect="off"
            autocapitalize="none"
            spellcheck="false"
            enterkeyhint="next"
            placeholder="you@example.com"
            data-error="<?= e($fid) ?>-email-err"
            class="solar-input"
          >
          <span id="<?= e($fid) ?>-email-err" class="field-error" hidden></span>
        </div>

        <div class="field-group">
          <label for="<?= e($fid) ?>-cityOrPincode">City / PIN Code <span aria-hidden="true" class="req">*</span></label>
          <input
            id="<?= e($fid) ?>-cityOrPincode"
            name="cityOrPincode"
            type="text"
            list="<?= e($fid) ?>-areas-list"
            required
            autocomplete="postal-code"
            enterkeyhint="next"
            value="<?= e($config['city']) ?>"
            placeholder="e.g. Gomti Nagar, 226010"
            data-error="<?= e($fid) ?>-cityOrPincode-err"
            class="solar-input"
          >
          <datalist id="<?= e($fid) ?>-areas-list">
            <?php foreach ($config['service_areas'] as $area): ?>
              <option value="<?= e($area . ', ' . $config['city']) ?>">
            <?php endforeach; ?>
          </datalist>
          <span id="<?= e($fid) ?>-cityOrPincode-err" class="field-error" hidden></span>
        </div>

        <div class="field-group">
          <label for="<?= e($fid) ?>-propertyType">Property Type <span aria-hidden="true" class="req">*</span></label>
          <select id="<?= e($fid) ?>-propertyType" name="propertyType" required class="solar-select">
            <?php foreach (SOLAR_PROPERTY_TYPES as $pt): ?>
              <option value="<?= e($pt) ?>" <?= $pt === $defaultProperty ? 'selected' : '' ?>><?= e($pt) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field-group">
          <label for="<?= e($fid) ?>-monthlyBill">Average Monthly Electricity Bill (₹) <span aria-hidden="true" class="req">*</span></label>
          <input
            id="<?= e($fid) ?>-monthlyBill"
            name="monthlyBill"
            type="text"
            required
            inputmode="numeric"
            enterkeyhint="next"
            value="<?= e($defaultBill) ?>"
            placeholder="e.g. ₹4,500 / month"
            data-error="<?= e($fid) ?>-monthlyBill-err"
            class="solar-input"
          >
          <span id="<?= e($fid) ?>-monthlyBill-err" class="field-error" hidden></span>
        </div>
      </div>

      <div class="field-group">
        <label for="<?= e($fid) ?>-serviceRequired">Solar Service Required <span aria-hidden="true" class="req">*</span></label>
        <select id="<?= e($fid) ?>-serviceRequired" name="serviceRequired" required class="solar-select">
          <?php foreach (solar_get_allowed_services() as $srv): ?>
            <option value="<?= e($srv) ?>" <?= $srv === $defaultService ? 'selected' : '' ?>><?= e($srv) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="field-group">
        <label for="<?= e($fid) ?>-message">Additional Message (Roof Area, DISCOM, Backup Needs)</label>
        <textarea
          id="<?= e($fid) ?>-message"
          name="message"
          rows="<?= $compact ? 3 : 4 ?>"
          maxlength="1500"
          placeholder="Tell us about your roof size, power backup requirement, or preferred consultation time..."
          class="solar-textarea"
        ></textarea>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn--solar" data-submit-btn>
          <?= solar_icon('send', 'icon-sm') ?>
          <span data-submit-label>Request Free Solar Consultation</span>
        </button>

        <a href="<?= e($config['contact']['phone_href']) ?>" class="inline-phone-link">
          <?= solar_icon('phone', 'icon-sm') ?> Or call <?= e($config['contact']['phone_display']) ?>
        </a>
      </div>

      <p class="form-privacy-note">
        <?= solar_icon('shield-check', 'icon-sm text-green') ?>
        Your details are stored securely for solar site-assessment coordination. No spam calls.
      </p>
    </form>
    <?php
}

function solar_render_cta_banner(array $config, array $opts = []): void
{
    $title = $opts['title'] ?? 'Ready to Power Your Home or Business with Solar?';
    $subtitle = $opts['subtitle'] ?? 'Schedule a free site visit anywhere in Lucknow or calculate your estimated solar savings in under a minute.';
    $sourcePage = $opts['source_page'] ?? solar_current_route();
    $primaryLabel = $opts['primary_label'] ?? 'Get Free Solar Consultation';
    $defaultService = $opts['default_service'] ?? 'Residential Rooftop Solar';
    ?>
    <section class="container cta-section">
      <div class="cta-banner">
        <div class="cta-banner__glow" aria-hidden="true"></div>
        <div class="cta-banner__inner">
          <div class="cta-banner__copy">
            <p class="eyebrow eyebrow--solar">SOLAR LUCKNOW Advisory Desk</p>
            <h2><?= e($title) ?></h2>
            <p><?= e($subtitle) ?></p>
          </div>
          <div class="cta-banner__actions">
            <button
              type="button"
              class="btn btn--solar"
              data-open-consultation
              data-service="<?= e($defaultService) ?>"
              data-source="<?= e($sourcePage) ?>"
              data-heading="<?= e($primaryLabel) ?>"
            >
              <?= e($primaryLabel) ?> <?= solar_icon('arrow-right', 'icon-sm') ?>
            </button>
            <a href="<?= e(solar_url('/solar-calculator')) ?>" class="btn btn--glass">
              <?= solar_icon('calculator', 'icon-sm text-solar') ?> Calculate Savings
            </a>
            <a href="<?= e(solar_whatsapp_url($config)) ?>" target="_blank" rel="noopener noreferrer" class="btn btn--green">
              <?= solar_icon('message-circle', 'icon-sm') ?> WhatsApp
            </a>
          </div>
        </div>
      </div>
    </section>
    <?php
}

function solar_render_solution_detail(array $solution, array $config): void
{
    $allSolutions = solar_get_solutions();
    $related = array_slice(
        array_values(array_filter($allSolutions, fn ($s) => $s['slug'] !== $solution['slug'])),
        0,
        3
    );

    $defaultProp = 'Residential';
    if (str_contains($solution['slug'], 'commercial')) {
        $defaultProp = 'Commercial';
    } elseif (str_contains($solution['slug'], 'industrial')) {
        $defaultProp = 'Industrial';
    }

    $actionsHtml = sprintf(
        '<button type="button" class="btn btn--solar" data-open-consultation data-service="%s" data-property="%s" data-source="%s" data-heading="Get Free Quote for %s">Get Free Quote for %s %s</button>'
        . '<a href="%s" class="btn btn--glass">Estimate Capacity &amp; Savings</a>',
        e($solution['title']),
        e($defaultProp),
        e($solution['dedicated_route']),
        e($solution['short_title']),
        e($solution['short_title']),
        solar_icon('arrow-right', 'icon-sm'),
        e(solar_url('/solar-calculator'))
    );

    solar_render_page_hero([
        'badge' => $solution['category'] . ' · ' . $solution['badge'],
        'title' => $solution['title'],
        'subtitle' => $solution['tagline'],
        'image' => $solution['image'],
        'image_alt' => $solution['image_alt'],
        'breadcrumbs' => [
            ['label' => 'Home', 'href' => '/'],
            ['label' => 'Solar Solutions', 'href' => '/#solutions'],
            ['label' => $solution['short_title']],
        ],
        'actions_html' => $actionsHtml,
    ]);
    ?>
    <section class="section">
      <div class="container solution-detail-grid">
        <div class="solution-detail-main">
          <div>
            <h2>Overview &amp; Ideal Applications in Lucknow</h2>
            <p class="lead-p"><?= e($solution['summary']) ?></p>
            <ul class="check-list mt-5">
              <?php foreach ($solution['ideal_for'] as $item): ?>
                <li><?= solar_icon('check-circle', 'icon-sm text-green') ?><span><?= e($item) ?></span></li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="mt-10">
            <h2>Engineering &amp; Performance Highlights</h2>
            <div class="cards-grid cards-grid--3 mt-5">
              <?php foreach ($solution['key_benefits'] as $b): ?>
                <div class="mini-card">
                  <h3><?= e($b['title']) ?></h3>
                  <p><?= e($b['detail']) ?></p>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="mt-10">
            <h2>Execution Workflow</h2>
            <ol class="workflow-grid mt-4">
              <?php foreach ($solution['process_steps'] as $i => $step): ?>
                <li>
                  <span class="workflow-num">0<?= $i + 1 ?></span>
                  <span><?= e($step) ?></span>
                </li>
              <?php endforeach; ?>
            </ol>
          </div>
        </div>

        <aside class="solution-detail-aside">
          <div class="spec-card">
            <img
              src="<?= e(solar_asset($solution['image'])) ?>"
              alt="<?= e($solution['image_alt']) ?>"
              width="800"
              height="600"
              loading="lazy"
              class="spec-card__img"
            >
            <div class="spec-card__body">
              <h3>Technical &amp; System Profile</h3>
              <dl class="spec-list">
                <div>
                  <dt>Capacity Scale</dt>
                  <dd class="text-green"><?= e($solution['capacity_range']) ?></dd>
                </div>
                <?php foreach ($solution['specs'] as $spec): ?>
                  <div>
                    <dt><?= e($spec['label']) ?></dt>
                    <dd><?= e($spec['value']) ?></dd>
                  </div>
                <?php endforeach; ?>
              </dl>
              <div class="mint-callout mt-6">
                <p class="mint-callout__title"><?= solar_icon('shield-check', 'icon-sm') ?> Site-Specific Engineering</p>
                <p>Final bill of materials and structure height are finalized after an on-site Lucknow roof &amp; shading check.</p>
              </div>
            </div>
          </div>
        </aside>
      </div>
    </section>

    <section class="section section--tint-light border-top">
      <div class="container">
        <h2>Explore Other Solar Solutions</h2>
        <div class="cards-grid cards-grid--3 mt-6">
          <?php foreach ($related as $item): ?>
            <a href="<?= e(solar_url($item['dedicated_route'])) ?>" class="related-card">
              <span class="eyebrow"><?= e($item['category']) ?></span>
              <h3><?= e($item['title']) ?></h3>
              <p><?= e($item['tagline']) ?></p>
              <span class="link-arrow mt-4">Learn More <?= solar_icon('arrow-right', 'icon-sm') ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <div class="container section">
      <?php solar_render_faq_accordion(solar_get_faqs(), 'Frequently Asked Questions', false); ?>
    </div>

    <?php
    solar_render_cta_banner($config, [
        'source_page' => $solution['dedicated_route'],
        'default_service' => $solution['title'],
        'title' => 'Plan Your ' . $solution['title'] . ' Project in Lucknow',
    ]);
}
