(() => {
  'use strict';

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function formatInr(amount) {
    return new Intl.NumberFormat('en-IN', {
      style: 'currency',
      currency: 'INR',
      maximumFractionDigits: 0,
    }).format(Math.round(amount));
  }

  /* =========================================================
     1. Accessible Live Region & Dialog Fallback Helpers
     ========================================================= */
  const announcer = document.createElement('div');
  announcer.setAttribute('aria-live', 'polite');
  announcer.className = 'visually-hidden';
  document.body.appendChild(announcer);
  let announceTimer = null;

  function announcePolite(message) {
    clearTimeout(announceTimer);
    announcer.textContent = '';
    announceTimer = setTimeout(() => {
      announcer.textContent = message;
    }, 350);
  }

  function enableLightDismissFallback(dialog) {
    if (!dialog || 'closedBy' in HTMLDialogElement.prototype) return;
    let pressedOutside = false;
    const isOutside = (e) => {
      const r = dialog.getBoundingClientRect();
      return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
    };
    dialog.addEventListener('pointerdown', (e) => {
      pressedOutside = isOutside(e);
    });
    dialog.addEventListener('pointerup', (e) => {
      if (pressedOutside && isOutside(e)) dialog.close();
    });
  }

  /* =========================================================
     2. Sticky Header Dropdown & Mobile Drawer
     ========================================================= */
  const navDropdown = document.querySelector('[data-nav-dropdown]');
  if (navDropdown) {
    const trigger = navDropdown.querySelector('[data-dropdown-trigger]');
    const menu = navDropdown.querySelector('.nav-dropdown__menu');
    let hoverTimer = null;

    const setDropdown = (open) => {
      if (!menu || !trigger) return;
      menu.hidden = !open;
      trigger.setAttribute('aria-expanded', String(open));
    };

    trigger?.addEventListener('click', () => {
      setDropdown(menu?.hidden ?? false);
    });

    navDropdown.addEventListener('pointerenter', (e) => {
      if (e.pointerType === 'touch') return;
      clearTimeout(hoverTimer);
      setDropdown(true);
    });

    navDropdown.addEventListener('pointerleave', (e) => {
      if (e.pointerType === 'touch') return;
      hoverTimer = setTimeout(() => setDropdown(false), 120);
    });

    navDropdown.addEventListener('focusout', (e) => {
      if (e.relatedTarget && !navDropdown.contains(e.relatedTarget)) {
        setDropdown(false);
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') setDropdown(false);
    });
  }

  const mobileDrawer = document.getElementById('mobile-nav-drawer');
  const openDrawerBtn = document.querySelector('[data-open-drawer]');
  const closeDrawerBtn = document.querySelector('[data-close-drawer]');
  if (mobileDrawer) {
    enableLightDismissFallback(mobileDrawer);
    openDrawerBtn?.addEventListener('click', () => {
      mobileDrawer.showModal();
      openDrawerBtn.setAttribute('aria-expanded', 'true');
    });
    closeDrawerBtn?.addEventListener('click', () => mobileDrawer.close());
    mobileDrawer.addEventListener('close', () => {
      openDrawerBtn?.setAttribute('aria-expanded', 'false');
    });
  }

  /* =========================================================
     3. Consultation Modal Dialog
     ========================================================= */
  const consultDialog = document.getElementById('consultation-dialog');
  enableLightDismissFallback(consultDialog);

  function openConsultationModal(opts = {}) {
    if (!consultDialog) return;

    const headingEl = document.getElementById('consultation-dialog-title');
    if (headingEl) {
      headingEl.textContent = opts.heading || 'Book Your Free Solar Consultation';
    }

    const form = consultDialog.querySelector('[data-enquiry-form]');
    if (form) {
      const successBox = form.querySelector('[data-form-success]');
      const errBox = form.querySelector('[data-form-server-error]');
      if (successBox) successBox.hidden = true;
      if (errBox) errBox.hidden = true;

      const formGrid = form.querySelector('.form-grid');
      form.querySelectorAll('.form-grid, .field-group, .form-actions, .form-privacy-note').forEach((el) => {
        el.hidden = false;
      });
      if (formGrid) formGrid.hidden = false;

      if (opts.service) {
        const srvSelect = form.querySelector('[name="serviceRequired"]');
        if (srvSelect) {
          for (const opt of srvSelect.options) {
            if (opt.value === opts.service) {
              srvSelect.value = opts.service;
              break;
            }
          }
        }
      }
      if (opts.property) {
        const propSelect = form.querySelector('[name="propertyType"]');
        if (propSelect) propSelect.value = opts.property;
      }
      if (opts.city) {
        const cityInputEl = form.querySelector('[name="cityOrPincode"]');
        if (cityInputEl) cityInputEl.value = opts.city;
      }
      if (opts.bill) {
        const billInput = form.querySelector('[name="monthlyBill"]');
        if (billInput) billInput.value = opts.bill;
      }
      if (opts.source) {
        const srcInput = form.querySelector('[name="sourcePage"]');
        if (srcInput) srcInput.value = opts.source;
      }
    }

    if (!consultDialog.open) {
      consultDialog.showModal();
    }
  }

  document.querySelectorAll('[data-open-consultation]').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (btn.hasAttribute('data-close-drawer-first') && mobileDrawer?.open) {
        mobileDrawer.close();
      }
      openConsultationModal({
        service: btn.getAttribute('data-service') || '',
        property: btn.getAttribute('data-property') || '',
        city: btn.getAttribute('data-city') || '',
        bill: btn.getAttribute('data-bill') || '',
        source: btn.getAttribute('data-source') || '',
        heading: btn.getAttribute('data-heading') || '',
      });
    });
  });

  document.querySelectorAll('[data-close-consultation]').forEach((btn) => {
    btn.addEventListener('click', () => consultDialog?.close());
  });

  /* =========================================================
     4. Animated Trust Counters
     ========================================================= */
  const counters = document.querySelectorAll('[data-counter]');
  if (counters.length > 0 && !prefersReducedMotion && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
      (entries) => {
        for (const entry of entries) {
          if (!entry.isIntersecting) continue;
          const el = entry.target;
          observer.unobserve(el);

          const target = Number(el.getAttribute('data-target') || '0');
          const prefix = el.getAttribute('data-prefix') || '';
          const suffix = el.getAttribute('data-suffix') || '';
          const duration = 1050;
          const start = performance.now();

          const tick = (now) => {
            const p = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = prefix + Math.round(target * eased).toLocaleString('en-IN') + suffix;
            if (p < 1) requestAnimationFrame(tick);
          };
          requestAnimationFrame(tick);
        }
      },
      { threshold: 0.3 }
    );
    counters.forEach((c) => observer.observe(c));
  }

  /* =========================================================
     5. Interactive Solar Savings Calculator
     ========================================================= */
  document.querySelectorAll('[data-solar-calculator]').forEach((calcRoot) => {
    let config;
    try {
      config = JSON.parse(calcRoot.getAttribute('data-config') || '{}');
    } catch {
      config = {};
    }

    const defaultsByProp = {
      residential: { bill: 4500, units: 625, billMax: 25000, unitsMax: 3200 },
      commercial: { bill: 25000, units: 2700, billMax: 200000, unitsMax: 22000 },
      industrial: { bill: 95000, units: 11200, billMax: 600000, unitsMax: 70000 },
    };

    const state = {
      propertyType: 'residential',
      mode: 'bill',
      bill: 4500,
      units: 625,
      city: 'Lucknow (226010)',
    };

    const propBtns = calcRoot.querySelectorAll('[data-prop]');
    const modeBtns = calcRoot.querySelectorAll('[data-mode]');
    const billPanel = calcRoot.querySelector('[data-panel="bill"]');
    const unitsPanel = calcRoot.querySelector('[data-panel="units"]');
    const billInput = calcRoot.querySelector('#calc-bill-input');
    const billRange = calcRoot.querySelector('#calc-bill-range');
    const unitsInput = calcRoot.querySelector('#calc-units-input');
    const unitsRange = calcRoot.querySelector('#calc-units-range');
    const cityInput = calcRoot.querySelector('#calc-city-input');
    const billMaxLabel = calcRoot.querySelector('[data-bill-max-label]');
    const unitsMaxLabel = calcRoot.querySelector('[data-units-max-label]');
    const ctaBtn = calcRoot.querySelector('[data-calc-cta]');

    let lastSuggestedKw = 5;

    function computeAndRender() {
      const tariff = (config.tariffs && config.tariffs[state.propertyType]) || 7.2;
      const dailyYield = config.dailyYieldPerKw || 4.1;
      const monthlyYield = dailyYield * 30;

      const estUnits =
        state.mode === 'units'
          ? Math.max(50, state.units)
          : Math.max(50, Math.round(state.bill / tariff));

      const rawKw = estUnits / monthlyYield;
      let kw = Math.max(1, Math.round(rawKw));
      if (state.propertyType === 'residential') {
        kw = Math.min(25, Math.max(1, Math.round(rawKw)));
      } else if (state.propertyType === 'commercial') {
        kw = Math.min(250, Math.max(3, Math.round(rawKw)));
      } else {
        kw = Math.min(1000, Math.max(10, Math.round(rawKw / 5) * 5 || 10));
      }
      lastSuggestedKw = kw;

      const rateRange =
        state.propertyType === 'residential'
          ? config.residentialPerKw || { min: 55000, max: 68000 }
          : state.propertyType === 'commercial'
            ? config.commercialPerKw || { min: 48000, max: 58000 }
            : config.industrialPerKw || { min: 42000, max: 52000 };

      const costMin = kw * rateRange.min;
      const costMax = kw * rateRange.max;
      const costMid = Math.round((costMin + costMax) / 2);

      let subsidyMax = 0;
      let subsidyNote =
        'Commercial and industrial systems are not eligible for residential PM Surya Ghar DBT subsidy, though eligible businesses may evaluate accelerated depreciation benefits with their tax advisor.';

      const subsidyRow = calcRoot.querySelector('[data-subsidy-row]');
      if (state.propertyType === 'residential') {
        const central = kw === 1 ? 30000 : kw === 2 ? 60000 : 78000;
        const upState = kw === 1 ? 15000 : 30000;
        subsidyMax = central + upState;
        subsidyNote = `Indicative residential on-grid subsidy potential: up to ₹${central.toLocaleString('en-IN')} (PM Surya Ghar Central CFA) + up to ₹${upState.toLocaleString('en-IN')} (UP state top-up subject to active UPNEDA terms & DCR panel compliance).`;
        if (subsidyRow) subsidyRow.hidden = false;
      } else if (subsidyRow) {
        subsidyRow.hidden = true;
      }

      const netMid = Math.max(0, costMid - subsidyMax);
      const genUnits = Math.round(kw * monthlyYield);
      const offsetUnits = Math.min(genUnits, Math.round(estUnits * 0.95));
      const monthlySavings = Math.round(offsetUnits * tariff);
      const annualSavings = monthlySavings * 12;

      const paybackBase =
        annualSavings > 0
          ? (state.propertyType === 'residential' ? netMid : costMid) / annualSavings
          : 5;
      const paybackMin = Math.max(2.2, Number((paybackBase * 0.88).toFixed(1)));
      const paybackMax = Math.max(paybackMin + 0.6, Number((paybackBase * 1.15).toFixed(1)));
      const co2 = Math.round(genUnits * 12 * 0.82);

      const setOut = (key, val) => {
        const el = calcRoot.querySelector(`[data-out="${key}"]`);
        if (el) el.textContent = val;
      };

      setOut('roof-area', `Approx. ${(kw * 90).toLocaleString('en-IN')} sq. ft. roof needed`);
      setOut('capacity', `${kw} kW`);
      setOut('units-note', `Est. consumption ~${estUnits.toLocaleString('en-IN')} units/mo`);
      setOut('annual-savings', formatInr(annualSavings));
      setOut('monthly-savings-sub', `~${formatInr(monthlySavings)} / month estimated`);
      setOut('cost-range', `${formatInr(costMin)} – ${formatInr(costMax)}`);
      setOut('subsidy-cap', `Up to ${formatInr(subsidyMax)}`);
      setOut('monthly-savings', `~${formatInr(monthlySavings)} / mo`);
      setOut('payback', `~${paybackMin} – ${paybackMax} years`);
      setOut('co2', `~${co2.toLocaleString('en-IN')} kg / yr`);
      setOut('subsidy-note', subsidyNote);

      const assumptionsEl = calcRoot.querySelector('[data-calc-assumptions]');
      if (assumptionsEl) {
        const loc = (state.city || 'Lucknow').trim() || 'Lucknow';
        assumptionsEl.textContent = `Figures shown are indicative estimates for ${loc} assuming ~${dailyYield} kWh/kW/day average solar yield and an indicative tariff of ₹${tariff.toFixed(1)}/unit. Actual generation, system price, and savings depend on site inspection, roof shading, sanctioned load, electricity tariff slab, equipment brand, and applicable MNRE/UPNEDA/DISCOM policies.`;
      }
    }

    propBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const nextProp = btn.getAttribute('data-prop');
        if (!nextProp || !defaultsByProp[nextProp]) return;
        state.propertyType = nextProp;
        propBtns.forEach((b) => {
          const active = b === btn;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-pressed', String(active));
        });

        const d = defaultsByProp[nextProp];
        state.bill = d.bill;
        state.units = d.units;
        if (billInput) billInput.value = String(d.bill);
        if (billRange) {
          billRange.max = String(d.billMax);
          billRange.value = String(d.bill);
        }
        if (billMaxLabel) billMaxLabel.textContent = `${formatInr(d.billMax)}+`;
        if (unitsInput) unitsInput.value = String(d.units);
        if (unitsRange) {
          unitsRange.max = String(d.unitsMax);
          unitsRange.value = String(d.units);
        }
        if (unitsMaxLabel) unitsMaxLabel.textContent = `${d.unitsMax.toLocaleString('en-IN')}+ units`;

        computeAndRender();
      });
    });

    modeBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const nextMode = btn.getAttribute('data-mode');
        if (!nextMode) return;
        state.mode = nextMode;
        modeBtns.forEach((b) => {
          const active = b === btn;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-pressed', String(active));
        });
        if (billPanel) billPanel.hidden = nextMode !== 'bill';
        if (unitsPanel) unitsPanel.hidden = nextMode !== 'units';
        computeAndRender();
      });
    });

    billInput?.addEventListener('input', () => {
      state.bill = Math.max(500, Number(billInput.value) || 500);
      if (billRange) billRange.value = String(Math.min(Number(billRange.max), state.bill));
      computeAndRender();
    });

    billRange?.addEventListener('input', () => {
      state.bill = Number(billRange.value);
      if (billInput) billInput.value = String(state.bill);
      computeAndRender();
    });

    unitsInput?.addEventListener('input', () => {
      state.units = Math.max(50, Number(unitsInput.value) || 50);
      if (unitsRange) unitsRange.value = String(Math.min(Number(unitsRange.max), state.units));
      computeAndRender();
    });

    unitsRange?.addEventListener('input', () => {
      state.units = Number(unitsRange.value);
      if (unitsInput) unitsInput.value = String(state.units);
      computeAndRender();
    });

    cityInput?.addEventListener('input', () => {
      state.city = cityInput.value;
      computeAndRender();
    });

    ctaBtn?.addEventListener('click', () => {
      const propLabel =
        state.propertyType === 'residential'
          ? 'Residential'
          : state.propertyType === 'commercial'
            ? 'Commercial'
            : 'Industrial';
      const srvLabel =
        state.propertyType === 'residential'
          ? 'Residential Rooftop Solar'
          : state.propertyType === 'commercial'
            ? 'Commercial Solar Systems'
            : 'Industrial Solar Solutions';

      openConsultationModal({
        property: propLabel,
        service: srvLabel,
        bill: `₹${state.bill.toLocaleString('en-IN')} / month (~${lastSuggestedKw} kW est.)`,
        source: calcRoot.getAttribute('data-source-page') || '/solar-calculator',
        heading: `Book Free Site Survey for ~${lastSuggestedKw} kW Solar`,
      });
    });

    computeAndRender();
  });

  /* =========================================================
     6. Geographical Project Map, Gallery Filters & Lightbox
     ========================================================= */
  const lightbox = document.getElementById('project-lightbox');
  enableLightDismissFallback(lightbox);
  let activeLightboxData = null;
  let activeLightboxSource = '/projects';

  function openProjectLightbox(data, sourcePage = '/projects') {
    if (!lightbox || !data) return;
    activeLightboxData = data;
    activeLightboxSource = sourcePage;

    const img = document.getElementById('lightbox-img');
    if (img) {
      img.src = data.image || '';
      img.alt = data.imageAlt || data.title || '';
    }
    const badge = document.getElementById('lightbox-badge');
    if (badge) {
      badge.textContent = data.zoneName
        ? `${data.zoneName} · ${data.capacityLabel || data.category}`
        : `${data.category} · ${data.capacityLabel || ''}`;
    }

    const typeEl = document.getElementById('lightbox-type');
    if (typeEl) typeEl.textContent = data.systemType || '';

    const verWrap = document.getElementById('lightbox-verified-badge');
    const verText = document.getElementById('lightbox-verified-text');
    if (verWrap && verText) {
      verWrap.classList.toggle('verified-geo-badge--placeholder', Boolean(data.isPlaceholder));
      verText.textContent = data.isPlaceholder
        ? 'Sample Design Placeholder'
        : 'GPS-Verified Field Site';
    }

    const titleEl = document.getElementById('lightbox-title');
    if (titleEl) titleEl.textContent = data.title || '';

    const locChip = document.getElementById('lightbox-location-chip');
    if (locChip) {
      const span = locChip.querySelector('span');
      if (span) span.textContent = data.location || '';
      locChip.hidden = !data.location;
    }

    const coordsChip = document.getElementById('lightbox-coords-chip');
    const lat = data.latitude ?? data.lat;
    const lng = data.longitude ?? data.lng;
    const hasCoords = lat !== null && lat !== undefined && lng !== null && lng !== undefined && !Number.isNaN(Number(lat));
    if (coordsChip) {
      const span = coordsChip.querySelector('span');
      if (hasCoords && span) {
        span.textContent = `${Number(lat).toFixed(5)}°N, ${Number(lng).toFixed(5)}°E`;
        coordsChip.hidden = false;
      } else {
        coordsChip.hidden = true;
      }
    }

    const dateChip = document.getElementById('lightbox-date-chip');
    if (dateChip) {
      const span = dateChip.querySelector('span');
      if (data.installedDate && span) {
        span.textContent = `Captured: ${data.installedDate}`;
        dateChip.hidden = false;
      } else {
        dateChip.hidden = true;
      }
    }

    const mapLink = document.getElementById('lightbox-map-link');
    const mapsUrl = data.mapsUrl || (hasCoords ? `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(`${lat},${lng}`)}` : '');
    if (mapLink) {
      if (mapsUrl) {
        mapLink.href = mapsUrl;
        mapLink.hidden = false;
      } else {
        mapLink.hidden = true;
      }
    }

    const summaryEl = document.getElementById('lightbox-summary');
    if (summaryEl) summaryEl.textContent = data.summary || '';

    const listEl = document.getElementById('lightbox-highlights');
    if (listEl) {
      listEl.innerHTML = '';
      (data.highlights || []).forEach((h) => {
        const li = document.createElement('li');
        li.innerHTML = '<svg class="icon-svg icon-sm text-green" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>';
        const span = document.createElement('span');
        span.textContent = h;
        li.appendChild(span);
        listEl.appendChild(li);
      });
    }

    lightbox.showModal();
  }

  document.getElementById('lightbox-quote-btn')?.addEventListener('click', () => {
    const data = activeLightboxData;
    lightbox?.close();
    if (!data) return;
    openConsultationModal({
      property: data.category || 'Residential',
      city: data.location || '',
      source: activeLightboxSource,
      heading: `Book Free Site Survey Near ${data.postalCode || data.zoneName || 'Lucknow'}`,
    });
  });

  document.querySelectorAll('[data-close-lightbox]').forEach((btn) => {
    btn.addEventListener('click', () => lightbox?.close());
  });

  let leafletPromise = null;
  function loadLeafletLibrary() {
    if (window.L) return Promise.resolve(window.L);
    if (leafletPromise) return leafletPromise;

    leafletPromise = new Promise((resolve, reject) => {
      const cssId = 'solar-leaflet-css';
      if (!document.getElementById(cssId)) {
        const link = document.createElement('link');
        link.id = cssId;
        link.rel = 'stylesheet';
        link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
        document.head.appendChild(link);
      }

      const script = document.createElement('script');
      script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
      script.async = true;
      const timer = setTimeout(() => {
        leafletPromise = null;
        reject(new Error('Leaflet load timed out'));
      }, 6000);
      script.onload = () => {
        clearTimeout(timer);
        if (window.L) resolve(window.L);
        else {
          leafletPromise = null;
          reject(new Error('Leaflet unavailable'));
        }
      };
      script.onerror = () => {
        clearTimeout(timer);
        leafletPromise = null;
        reject(new Error('Leaflet CDN unavailable'));
      };
      document.head.appendChild(script);
    });
    return leafletPromise;
  }

  document.querySelectorAll('[data-project-gallery]').forEach((gallery) => {
    const sourcePage = gallery.getAttribute('data-source-page') || '/projects';
    const initialLimit = Number(gallery.getAttribute('data-initial-limit') || '0');
    let geoPoints = [];
    try {
      geoPoints = JSON.parse(gallery.getAttribute('data-geo-points') || '[]');
    } catch {
      geoPoints = [];
    }

    const pills = gallery.querySelectorAll('[data-filter-cat]');
    const zoneSelect = gallery.querySelector('[data-filter-zone]');
    const searchInput = gallery.querySelector('[data-filter-search]');
    const cards = gallery.querySelectorAll('[data-project-card]');
    const countEl = gallery.querySelector('[data-gallery-count]');
    const emptyEl = gallery.querySelector('[data-gallery-empty]');
    const moreCta = gallery.querySelector('[data-gallery-more-cta]');
    const showAllBtn = gallery.querySelector('[data-show-all-projects]');
    const resetFiltersBtn = gallery.querySelector('[data-reset-gallery-filters]');

    const vectorMapEl = gallery.querySelector('[data-vector-map]');
    const leafletMapEl = gallery.querySelector('[data-leaflet-map]');
    const pinsLayer = gallery.querySelector('[data-geo-pins-layer]');
    const regionalTray = gallery.querySelector('[data-geo-regional-tray]');
    const locItems = gallery.querySelectorAll('[data-select-geo-id]');
    const mapModeBtns = gallery.querySelectorAll('[data-map-mode]');
    const spotBox = gallery.querySelector('[data-geo-active-spot]');

    let currentCat = 'All';
    let currentZone = 'All';
    let currentQuery = '';
    let userExpandedAll = initialLimit <= 0;
    let selectedGeoId = geoPoints[0]?.id || null;
    let currentMapMode = 'corridor';
    let leafletInstance = null;
    let leafletLayer = null;
    const leafletMarkers = new Map();

    // Compute collision-free radar offsets for close-proximity pins within Lucknow bounds
    const LKO_MIN_LAT = 26.67;
    const LKO_MAX_LAT = 27.155;
    const LKO_MIN_LNG = 80.82;
    const LKO_MAX_LNG = 81.055;
    const positionedGeoPoints = [];
    geoPoints.forEach((pt) => {
      const inLucknow = pt.lat >= 26.55 && pt.lat <= 27.25 && pt.lng >= 80.70 && pt.lng <= 81.20;
      if (!inLucknow) {
        positionedGeoPoints.push({ ...pt, inLucknow: false });
        return;
      }
      let baseX = ((pt.lng - LKO_MIN_LNG) / (LKO_MAX_LNG - LKO_MIN_LNG)) * 100;
      let baseY = ((LKO_MAX_LAT - pt.lat) / (LKO_MAX_LAT - LKO_MIN_LAT)) * 100;
      let collisionIdx = 0;
      for (const prev of positionedGeoPoints) {
        if (!prev.inLucknow) continue;
        if (Math.hypot(prev.xPct - baseX, prev.yPct - baseY) < 3.6) {
          collisionIdx++;
        }
      }
      if (collisionIdx > 0) {
        const angle = collisionIdx * 1.45;
        const r = 3.2 + collisionIdx * 0.8;
        baseX += Math.cos(angle) * r;
        baseY += Math.sin(angle) * r;
      }
      positionedGeoPoints.push({
        ...pt,
        inLucknow: true,
        xPct: Math.min(92, Math.max(8, baseX)),
        yPct: Math.min(86, Math.max(16, baseY)),
      });
    });

    function getGeoPoint(id) {
      return positionedGeoPoints.find((p) => p.id === id) || positionedGeoPoints[0] || null;
    }

    function updateSpotCard(pt) {
      if (!spotBox || !pt) return;
      const sImg = spotBox.querySelector('[data-spot-img]');
      const sZone = spotBox.querySelector('[data-spot-zone]');
      const sCoords = spotBox.querySelector('[data-spot-coords]');
      const sTitle = spotBox.querySelector('[data-spot-title]');
      const sLoc = spotBox.querySelector('[data-spot-loc]');
      const sGmaps = spotBox.querySelector('[data-spot-gmaps]');
      if (sImg) {
        sImg.src = pt.image;
        sImg.alt = pt.imageAlt || pt.title;
      }
      if (sZone) sZone.textContent = pt.zone || pt.category;
      if (sCoords) sCoords.textContent = `${Number(pt.lat).toFixed(4)}°N, ${Number(pt.lng).toFixed(4)}°E`;
      if (sTitle) sTitle.textContent = pt.title;
      if (sLoc) sLoc.textContent = pt.location;
      if (sGmaps) sGmaps.href = pt.mapsUrl || '#';
    }

    function selectGeoPin(id, panMap = true) {
      const pt = getGeoPoint(id);
      if (!pt) return;
      selectedGeoId = pt.id;
      updateSpotCard(pt);

      gallery.querySelectorAll('.geo-pin').forEach((pinEl) => {
        const isSel = Number(pinEl.getAttribute('data-pin-id')) === pt.id;
        pinEl.classList.toggle('is-selected', isSel);
        pinEl.setAttribute('aria-pressed', String(isSel));
      });

      locItems.forEach((btn) => {
        const isSel = Number(btn.getAttribute('data-select-geo-id')) === pt.id;
        btn.classList.toggle('is-selected', isSel);
        if (isSel && !panMap) {
          btn.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
        }
      });

      if (panMap && leafletInstance && currentMapMode === 'street') {
        const m = leafletMarkers.get(pt.id);
        if (m) {
          leafletInstance.setView([pt.lat, pt.lng], 13, { animate: true });
          m.openPopup();
        }
      }
    }

    spotBox?.querySelector('[data-spot-inspect]')?.addEventListener('click', () => {
      const pt = getGeoPoint(selectedGeoId);
      if (!pt) return;
      openProjectLightbox({
        ...pt,
        zoneName: pt.zone,
        latitude: pt.lat,
        longitude: pt.lng,
      }, sourcePage);
    });

    function pointMatchesFilters(pt) {
      const matchCat = currentCat === 'All' || pt.category === currentCat;
      const matchZone = currentZone === 'All' || pt.zone === currentZone;
      const text = `${pt.title} ${pt.location} ${pt.zone} ${pt.postalCode}`.toLowerCase();
      const matchQuery = currentQuery === '' || text.includes(currentQuery);
      return matchCat && matchZone && matchQuery;
    }

    function renderVectorPins(filteredIds) {
      if (!pinsLayer) return;
      pinsLayer.innerHTML = '';
      if (regionalTray) {
        regionalTray.innerHTML = '';
        regionalTray.hidden = true;
      }

      positionedGeoPoints.forEach((pt) => {
        if (!filteredIds.has(pt.id)) return;
        const pinBtn = document.createElement('button');
        pinBtn.type = 'button';
        pinBtn.className = 'geo-pin' + (pt.id === selectedGeoId ? ' is-selected' : '');
        pinBtn.setAttribute('data-pin-id', String(pt.id));
        pinBtn.setAttribute('aria-pressed', String(pt.id === selectedGeoId));
        pinBtn.setAttribute('aria-label', `${pt.title} in ${pt.location}`);
        pinBtn.title = `${pt.title} (${pt.postalCode || pt.zone})`;

        const numSpan = document.createElement('span');
        numSpan.textContent = String(pt.num);
        pinBtn.appendChild(numSpan);

        pinBtn.addEventListener('click', () => selectGeoPin(pt.id, false));

        if (pt.inLucknow) {
          pinBtn.style.left = `${pt.xPct.toFixed(2)}%`;
          pinBtn.style.top = `${pt.yPct.toFixed(2)}%`;
          pinsLayer.appendChild(pinBtn);
        } else if (regionalTray) {
          pinBtn.classList.add('geo-pin--regional');
          const lbl = document.createElement('small');
          lbl.textContent = pt.location.split(',')[0];
          pinBtn.appendChild(lbl);
          regionalTray.appendChild(pinBtn);
          regionalTray.hidden = false;
        }
      });
    }

    function syncLeafletMarkers(filteredIds) {
      if (!leafletInstance || !leafletLayer || !window.L) return;
      leafletLayer.clearLayers();
      leafletMarkers.clear();

      const L = window.L;
      const boundsPts = [];
      positionedGeoPoints.forEach((pt) => {
        if (!filteredIds.has(pt.id)) return;
        boundsPts.push([pt.lat, pt.lng]);

        const icon = L.divIcon({
          className: 'solar-leaflet-pin-wrap',
          html: `<div class="solar-leaflet-pin${pt.id === selectedGeoId ? ' is-selected' : ''}">${pt.num}</div>`,
          iconSize: [28, 28],
          iconAnchor: [14, 14],
        });

        const popupWrap = document.createElement('div');
        popupWrap.className = 'solar-leaflet-popup';
        const pImg = document.createElement('img');
        pImg.src = pt.image;
        pImg.alt = pt.title;
        const pTitle = document.createElement('strong');
        pTitle.textContent = pt.title;
        const pLoc = document.createElement('span');
        pLoc.textContent = `${pt.location} (${Number(pt.lat).toFixed(4)}°N, ${Number(pt.lng).toFixed(4)}°E)`;
        const pBtn = document.createElement('button');
        pBtn.type = 'button';
        pBtn.className = 'solar-leaflet-popup-btn';
        pBtn.textContent = 'Inspect Full Photo →';
        pBtn.addEventListener('click', () => {
          openProjectLightbox({
            ...pt,
            zoneName: pt.zone,
            latitude: pt.lat,
            longitude: pt.lng,
          }, sourcePage);
        });
        popupWrap.appendChild(pImg);
        popupWrap.appendChild(pTitle);
        popupWrap.appendChild(pLoc);
        popupWrap.appendChild(pBtn);

        const marker = L.marker([pt.lat, pt.lng], { icon })
          .bindPopup(popupWrap, { maxWidth: 260 })
          .on('click', () => selectGeoPin(pt.id, false));
        marker.addTo(leafletLayer);
        leafletMarkers.set(pt.id, marker);
      });

      if (boundsPts.length > 0) {
        leafletInstance.fitBounds(L.latLngBounds(boundsPts), { padding: [32, 32], maxZoom: 12 });
      }
    }

    function applyGalleryFilters() {
      const hasActiveFilter = currentCat !== 'All' || currentZone !== 'All' || currentQuery !== '';
      const filteredIds = new Set();
      positionedGeoPoints.forEach((pt) => {
        if (pointMatchesFilters(pt)) filteredIds.add(pt.id);
      });

      // Keep selection valid
      if (!filteredIds.has(selectedGeoId) && filteredIds.size > 0) {
        selectedGeoId = filteredIds.values().next().value;
      }

      // Directory list filtering
      locItems.forEach((btn) => {
        const id = Number(btn.getAttribute('data-select-geo-id'));
        const li = btn.closest('li');
        if (li) li.hidden = !filteredIds.has(id);
      });

      // Card grid filtering
      let visibleCount = 0;
      cards.forEach((card) => {
        const cardCat = card.getAttribute('data-category') || '';
        const cardZone = card.getAttribute('data-zone') || '';
        const cardSearch = card.getAttribute('data-search-text') || '';
        const isExtra = card.hasAttribute('data-initial-extra');

        const matches =
          (currentCat === 'All' || cardCat === currentCat) &&
          (currentZone === 'All' || cardZone === currentZone) &&
          (currentQuery === '' || cardSearch.includes(currentQuery));

        const showCard = matches && (hasActiveFilter || userExpandedAll || !isExtra);
        card.hidden = !showCard;
        if (showCard) visibleCount++;
      });

      if (countEl) {
        countEl.innerHTML = `Showing <strong>${visibleCount}</strong> of <strong>${cards.length}</strong> geotagged field sites`;
      }
      if (emptyEl) {
        emptyEl.hidden = filteredIds.size > 0;
      }
      if (moreCta) {
        moreCta.hidden = hasActiveFilter || userExpandedAll;
      }

      renderVectorPins(filteredIds);
      updateSpotCard(getGeoPoint(selectedGeoId));
      syncLeafletMarkers(filteredIds);
    }

    mapModeBtns.forEach((btn) => {
      btn.addEventListener('click', async () => {
        const nextMode = btn.getAttribute('data-map-mode') || 'corridor';
        if (nextMode === currentMapMode) return;
        currentMapMode = nextMode;

        mapModeBtns.forEach((b) => {
          const isAct = b === btn;
          b.classList.toggle('is-active', isAct);
          b.setAttribute('aria-pressed', String(isAct));
        });

        if (nextMode === 'corridor') {
          if (vectorMapEl) vectorMapEl.hidden = false;
          if (leafletMapEl) leafletMapEl.hidden = true;
          return;
        }

        if (leafletMapEl) leafletMapEl.hidden = false;
        if (vectorMapEl) vectorMapEl.hidden = true;

        try {
          const L = await loadLeafletLibrary();
          if (!leafletInstance && leafletMapEl) {
            leafletInstance = L.map(leafletMapEl, { scrollWheelZoom: false }).setView([26.885, 80.935], 11);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
              attribution: '&copy; OpenStreetMap contributors',
              maxZoom: 18,
            }).addTo(leafletInstance);
            leafletLayer = L.layerGroup().addTo(leafletInstance);
          }
          setTimeout(() => {
            leafletInstance?.invalidateSize();
            applyGalleryFilters();
          }, 80);
        } catch {
          // Graceful offline/CDN fallback back to built-in Lucknow Geo Radar
          currentMapMode = 'corridor';
          mapModeBtns.forEach((b) => {
            const isRad = b.getAttribute('data-map-mode') === 'corridor';
            b.classList.toggle('is-active', isRad);
            b.setAttribute('aria-pressed', String(isRad));
          });
          if (vectorMapEl) vectorMapEl.hidden = false;
          if (leafletMapEl) leafletMapEl.hidden = true;
          announcePolite('Loaded offline Lucknow Geo Radar map view.');
        }
      });
    });

    locItems.forEach((btn) => {
      btn.addEventListener('click', () => {
        const id = Number(btn.getAttribute('data-select-geo-id'));
        selectGeoPin(id, true);
      });
    });

    gallery.querySelectorAll('[data-focus-on-map]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const id = Number(btn.getAttribute('data-focus-on-map'));
        selectGeoPin(id, true);
        gallery.querySelector('.geo-explorer')?.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'center' });
      });
    });

    pills.forEach((pill) => {
      pill.addEventListener('click', () => {
        currentCat = pill.getAttribute('data-filter-cat') || 'All';
        pills.forEach((p) => {
          const active = p === pill;
          p.classList.toggle('is-active', active);
          p.setAttribute('aria-pressed', String(active));
        });
        applyGalleryFilters();
      });
    });

    zoneSelect?.addEventListener('change', () => {
      currentZone = zoneSelect.value || 'All';
      applyGalleryFilters();
    });

    searchInput?.addEventListener('input', () => {
      currentQuery = searchInput.value.trim().toLowerCase();
      applyGalleryFilters();
    });

    showAllBtn?.addEventListener('click', () => {
      userExpandedAll = true;
      applyGalleryFilters();
    });

    resetFiltersBtn?.addEventListener('click', () => {
      currentCat = 'All';
      currentZone = 'All';
      currentQuery = '';
      pills.forEach((p, idx) => {
        p.classList.toggle('is-active', idx === 0);
        p.setAttribute('aria-pressed', String(idx === 0));
      });
      if (zoneSelect) zoneSelect.value = 'All';
      if (searchInput) searchInput.value = '';
      applyGalleryFilters();
    });

    gallery.querySelectorAll('[data-open-project]').forEach((trigger) => {
      trigger.addEventListener('click', () => {
        let data;
        try {
          data = JSON.parse(trigger.getAttribute('data-open-project') || '{}');
        } catch {
          return;
        }
        openProjectLightbox(data, sourcePage);
      });
    });

    applyGalleryFilters();
  });

  /* =========================================================
     7. FAQ Topic Filter Pills
     ========================================================= */
  document.querySelectorAll('[data-faq-accordion]').forEach((faqRoot) => {
    const pills = faqRoot.querySelectorAll('[data-faq-filter]');
    const items = faqRoot.querySelectorAll('[data-faq-category]');

    pills.forEach((pill) => {
      pill.addEventListener('click', () => {
        const cat = pill.getAttribute('data-faq-filter') || 'All';
        pills.forEach((p) => {
          const active = p === pill;
          p.classList.toggle('is-active', active);
          p.setAttribute('aria-pressed', String(active));
        });
        items.forEach((item) => {
          item.hidden = cat !== 'All' && item.getAttribute('data-faq-category') !== cat;
        });
      });
    });
  });

  /* =========================================================
     8. Accessible Form Validation & Real PHP Backend Submit
     ========================================================= */
  function setFieldError(form, fieldName, message) {
    const control = form.querySelector(`[name="${fieldName}"]`);
    if (!control) return;
    const errId = control.getAttribute('data-error');
    const errEl = errId ? document.getElementById(errId) : null;

    if (message) {
      control.setAttribute('aria-invalid', 'true');
      if (errEl) {
        errEl.textContent = message;
        errEl.hidden = false;
      }
      const existingIds = (control.getAttribute('aria-describedby') || '')
        .split(/\s+/)
        .filter((id) => id && id !== errId);
      if (errId) existingIds.push(errId);
      if (existingIds.length) control.setAttribute('aria-describedby', existingIds.join(' '));
    } else {
      control.setAttribute('aria-invalid', 'false');
      if (errEl) {
        errEl.textContent = '';
        errEl.hidden = true;
      }
      const existingIds = (control.getAttribute('aria-describedby') || '')
        .split(/\s+/)
        .filter((id) => id && id !== errId);
      if (existingIds.length) control.setAttribute('aria-describedby', existingIds.join(' '));
      else control.removeAttribute('aria-describedby');
    }
  }

  function validateEnquiryValues(form) {
    const errors = {};
    const fullName = (form.querySelector('[name="fullName"]')?.value || '').trim();
    const rawMobile = (form.querySelector('[name="mobileNumber"]')?.value || '').trim();
    const cleanMobile = rawMobile.replace(/[\s\-()]/g, '').replace(/^(\+91|91|0)/, '');
    const email = (form.querySelector('[name="email"]')?.value || '').trim();
    const city = (form.querySelector('[name="cityOrPincode"]')?.value || '').trim();
    const bill = (form.querySelector('[name="monthlyBill"]')?.value || '').trim();

    if (fullName.length < 2) errors.fullName = 'Please enter your full name (at least 2 characters).';
    if (!/^[6-9]\d{9}$/.test(cleanMobile)) errors.mobileNumber = 'Enter a valid 10-digit Indian mobile number starting with 6–9.';
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.email = 'Enter an email address in the format name@example.com.';
    if (city.length < 2) errors.cityOrPincode = 'Enter your Lucknow locality, city, or 6-digit PIN code.';
    if (bill.length < 1) errors.monthlyBill = 'Enter your average monthly electricity bill in ₹.';

    return errors;
  }

  document.querySelectorAll('[data-enquiry-form]').forEach((form) => {
    const fields = form.querySelectorAll('input, select, textarea');
    fields.forEach((f) => {
      if (!f.hasAttribute('aria-invalid')) f.setAttribute('aria-invalid', 'false');

      f.addEventListener('blur', () => {
        if (!f.value.trim() && !f.hasAttribute('required')) return;
        const allErrors = validateEnquiryValues(form);
        const msg = allErrors[f.name] || '';
        setFieldError(form, f.name, msg);
        if (msg) announcePolite(msg);
      });

      f.addEventListener('input', () => {
        if (f.getAttribute('aria-invalid') === 'true') {
          const allErrors = validateEnquiryValues(form);
          if (!allErrors[f.name]) setFieldError(form, f.name, '');
        }
      });
    });

    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      const serverErrorBox = form.querySelector('[data-form-server-error]');
      const successBox = form.querySelector('[data-form-success]');
      if (serverErrorBox) {
        serverErrorBox.hidden = true;
        serverErrorBox.textContent = '';
      }

      const clientErrors = validateEnquiryValues(form);
      ['fullName', 'mobileNumber', 'email', 'cityOrPincode', 'monthlyBill'].forEach((name) => {
        setFieldError(form, name, clientErrors[name] || '');
      });

      const errorKeys = Object.keys(clientErrors);
      if (errorKeys.length > 0) {
        const firstInvalid = form.querySelector(`[name="${errorKeys[0]}"]`);
        firstInvalid?.focus();
        announcePolite(clientErrors[errorKeys[0]]);
        return;
      }

      const submitBtn = form.querySelector('[data-submit-btn]');
      const submitLabel = form.querySelector('[data-submit-label]');
      if (submitBtn) submitBtn.disabled = true;
      if (submitLabel) submitLabel.textContent = 'Saving Enquiry...';

      const payload = {
        fullName: form.querySelector('[name="fullName"]')?.value || '',
        mobileNumber: form.querySelector('[name="mobileNumber"]')?.value || '',
        email: form.querySelector('[name="email"]')?.value || '',
        cityOrPincode: form.querySelector('[name="cityOrPincode"]')?.value || '',
        propertyType: form.querySelector('[name="propertyType"]')?.value || 'Residential',
        monthlyBill: form.querySelector('[name="monthlyBill"]')?.value || '',
        serviceRequired: form.querySelector('[name="serviceRequired"]')?.value || 'Residential Rooftop Solar',
        message: form.querySelector('[name="message"]')?.value || '',
        sourcePage: form.querySelector('[name="sourcePage"]')?.value || '/',
        website: form.querySelector('[name="website"]')?.value || '',
      };

      try {
        const response = await fetch(form.getAttribute('action') || '/api/enquiries.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          body: JSON.stringify(payload),
        });
        const data = await response.json();

        if (!response.ok || !data.success) {
          if (data.fieldErrors && typeof data.fieldErrors === 'object') {
            for (const [key, msg] of Object.entries(data.fieldErrors)) {
              setFieldError(form, key, String(msg));
            }
            const firstKey = Object.keys(data.fieldErrors)[0];
            form.querySelector(`[name="${firstKey}"]`)?.focus();
          }
          if (serverErrorBox) {
            serverErrorBox.textContent =
              data.error || 'Could not save your enquiry right now. Please verify your details and try again.';
            serverErrorBox.hidden = false;
          }
          announcePolite(data.error || 'Please fix the highlighted errors.');
          return;
        }

        // Hide inputs and render database-backed confirmation cleanly
        form.querySelectorAll('.form-grid, .field-group, .form-actions, .form-privacy-note').forEach((el) => {
          el.hidden = true;
        });

        if (successBox) {
          const waNum = form.getAttribute('data-whatsapp-number') || '919800000000';
          const waText = encodeURIComponent(
            `Hello LucknowSolar team, I submitted enquiry reference ${data.referenceCode} for ${payload.serviceRequired}.`
          );

          successBox.innerHTML = '';
          const tag = document.createElement('p');
          tag.className = 'eyebrow';
          tag.textContent = 'Enquiry Recorded in Database';

          const heading = document.createElement('h3');
          heading.textContent = `Thank you, ${payload.fullName}`;

          const msg = document.createElement('p');
          msg.textContent = data.message || 'Your solar enquiry has been saved.';

          const ref = document.createElement('div');
          ref.className = 'ref-badge';
          ref.innerHTML = '<span>Reference ID:</span>';
          const code = document.createElement('code');
          code.textContent = data.referenceCode;
          ref.appendChild(code);

          const actions = document.createElement('div');
          actions.style.display = 'flex';
          actions.style.flexWrap = 'wrap';
          actions.style.gap = '0.75rem';
          actions.style.marginTop = '0.5rem';

          const resetBtn = document.createElement('button');
          resetBtn.type = 'button';
          resetBtn.className = 'btn btn--outline btn--sm';
          resetBtn.textContent = 'Submit Another Enquiry';
          resetBtn.addEventListener('click', () => {
            form.reset();
            successBox.hidden = true;
            form.querySelectorAll('.form-grid, .field-group, .form-actions, .form-privacy-note').forEach((el) => {
              el.hidden = false;
            });
          });

          const waLink = document.createElement('a');
          waLink.href = `https://wa.me/${encodeURIComponent(waNum)}?text=${waText}`;
          waLink.target = '_blank';
          waLink.rel = 'noopener noreferrer';
          waLink.className = 'btn btn--green btn--sm';
          waLink.textContent = 'Share on WhatsApp';

          actions.appendChild(resetBtn);
          actions.appendChild(waLink);

          successBox.appendChild(tag);
          successBox.appendChild(heading);
          successBox.appendChild(msg);
          successBox.appendChild(ref);
          successBox.appendChild(actions);
          successBox.hidden = false;
        }
        announcePolite(`Enquiry saved successfully. Reference ID ${data.referenceCode}`);
      } catch {
        if (serverErrorBox) {
          serverErrorBox.textContent =
            'Network or server error while saving your enquiry. Please try again or reach us via WhatsApp or phone.';
          serverErrorBox.hidden = false;
        }
      } finally {
        if (submitBtn) submitBtn.disabled = false;
        if (submitLabel) submitLabel.textContent = 'Request Free Solar Consultation';
      }
    });
  });
})();
