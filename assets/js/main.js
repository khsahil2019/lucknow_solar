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
     6. Project Gallery Filters & Native Lightbox Modal
     ========================================================= */
  const lightbox = document.getElementById('project-lightbox');
  enableLightDismissFallback(lightbox);
  let activeProjectCategory = 'Residential';

  document.querySelectorAll('[data-project-gallery]').forEach((gallery) => {
    const pills = gallery.querySelectorAll('[data-filter-cat]');
    const cards = gallery.querySelectorAll('[data-project-card]');

    pills.forEach((pill) => {
      pill.addEventListener('click', () => {
        const cat = pill.getAttribute('data-filter-cat') || 'All';
        pills.forEach((p) => {
          const active = p === pill;
          p.classList.toggle('is-active', active);
          p.setAttribute('aria-pressed', String(active));
        });
        cards.forEach((card) => {
          const cardCat = card.getAttribute('data-category');
          card.hidden = cat !== 'All' && cardCat !== cat;
        });
      });
    });

    gallery.querySelectorAll('[data-open-project]').forEach((trigger) => {
      trigger.addEventListener('click', () => {
        if (!lightbox) return;
        let data;
        try {
          data = JSON.parse(trigger.getAttribute('data-open-project') || '{}');
        } catch {
          return;
        }
        activeProjectCategory = data.category || 'Residential';

        const img = document.getElementById('lightbox-img');
        if (img) {
          img.src = data.image || '';
          img.alt = data.imageAlt || '';
        }
        const badge = document.getElementById('lightbox-badge');
        if (badge) badge.textContent = `${data.category} · ${data.capacityLabel}`;

        const typeEl = document.getElementById('lightbox-type');
        if (typeEl) typeEl.textContent = data.systemType || '';

        const titleEl = document.getElementById('lightbox-title');
        if (titleEl) titleEl.textContent = data.title || '';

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

        const quoteBtn = document.getElementById('lightbox-quote-btn');
        if (quoteBtn) {
          quoteBtn.onclick = () => {
            lightbox.close();
            openConsultationModal({
              property: activeProjectCategory,
              source: gallery.getAttribute('data-source-page') || '/projects',
              heading: `Request Proposal Like ${data.capacityLabel || 'Sample Project'}`,
            });
          };
        }

        lightbox.showModal();
      });
    });
  });

  document.querySelectorAll('[data-close-lightbox]').forEach((btn) => {
    btn.addEventListener('click', () => lightbox?.close());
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
            `Hello Solar Lucknow, I submitted enquiry reference ${data.referenceCode} for ${payload.serviceRequired}.`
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
