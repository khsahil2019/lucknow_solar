(() => {
  'use strict';

  /* =========================================================
     1. Preset Dropdown + Custom Input Toggle
     ========================================================= */
  document.querySelectorAll('[data-preset-wrap]').forEach((wrap) => {
    const select = wrap.querySelector('[data-preset-select]');
    const customInput = wrap.querySelector('[data-preset-custom]');
    const hiddenValue = wrap.querySelector('[data-preset-value]');
    if (!select || !customInput || !hiddenValue) return;

    const sync = () => {
      if (select.value === '__custom__') {
        customInput.hidden = false;
        hiddenValue.value = customInput.value;
      } else {
        customInput.hidden = true;
        hiddenValue.value = select.value;
      }
    };

    select.addEventListener('change', () => {
      sync();
      if (select.value === '__custom__') {
        customInput.focus();
      }
    });
    customInput.addEventListener('input', () => {
      if (select.value === '__custom__') {
        hiddenValue.value = customInput.value;
      }
    });
    sync();
  });

  /* =========================================================
     2. Live Image Picker Preview & Visual Gallery Modal
     ========================================================= */
  const mediaModal = document.getElementById('admin-media-modal');
  let activeImageTargetSelect = null;
  let activeImageTargetPreview = null;

  document.querySelectorAll('[data-image-picker]').forEach((picker) => {
    const select = picker.querySelector('[data-image-select]');
    const preview = picker.querySelector('[data-image-preview]');
    const fileInput = picker.querySelector('[data-image-upload]');
    const browseBtn = picker.querySelector('[data-open-media-picker]');
    const assetBase = picker.getAttribute('data-asset-base') || '/assets/';

    if (select && preview) {
      select.addEventListener('change', () => {
        if (select.value) {
          preview.src = assetBase + select.value.replace(/^\/+/, '');
        }
      });
    }

    if (fileInput && preview) {
      fileInput.addEventListener('change', () => {
        const file = fileInput.files?.[0];
        if (file) {
          preview.src = URL.createObjectURL(file);
        }
      });
    }

    if (browseBtn && mediaModal) {
      browseBtn.addEventListener('click', () => {
        activeImageTargetSelect = select;
        activeImageTargetPreview = preview;
        mediaModal.showModal();
      });
    }
  });

  if (mediaModal) {
    mediaModal.querySelectorAll('[data-pick-media]').forEach((tile) => {
      tile.addEventListener('click', () => {
        const path = tile.getAttribute('data-pick-media') || '';
        const previewSrc = tile.getAttribute('data-pick-src') || '';
        if (activeImageTargetSelect && path) {
          let exists = false;
          for (const opt of activeImageTargetSelect.options) {
            if (opt.value === path) {
              exists = true;
              break;
            }
          }
          if (!exists) {
            const opt = document.createElement('option');
            opt.value = path;
            opt.textContent = path;
            activeImageTargetSelect.appendChild(opt);
          }
          activeImageTargetSelect.value = path;
          activeImageTargetSelect.dispatchEvent(new Event('change', { bubbles: true }));
        }
        if (activeImageTargetPreview && previewSrc) {
          activeImageTargetPreview.src = previewSrc;
        }
        mediaModal.close();
      });
    });

    mediaModal.querySelectorAll('[data-close-media-modal]').forEach((btn) => {
      btn.addEventListener('click', () => mediaModal.close());
    });

    mediaModal.addEventListener('click', (e) => {
      if (e.target === mediaModal) mediaModal.close();
    });
  }

  /* =========================================================
     3. Dynamic Repeater Row Builders
     ========================================================= */
  document.querySelectorAll('[data-repeater]').forEach((repeater) => {
    const list = repeater.querySelector('[data-repeater-list]');
    const template = repeater.querySelector('template[data-repeater-template]');
    const addBtn = repeater.querySelector('[data-repeater-add]');
    if (!list || !template || !addBtn) return;

    const bindRemove = (row) => {
      const rem = row.querySelector('[data-repeater-remove]');
      if (rem) {
        rem.addEventListener('click', () => {
          row.remove();
        });
      }
    };

    list.querySelectorAll('[data-repeater-row]').forEach(bindRemove);

    addBtn.addEventListener('click', () => {
      const frag = template.content.cloneNode(true);
      const newRow = frag.querySelector('[data-repeater-row]');
      list.appendChild(frag);
      if (newRow) {
        bindRemove(newRow);
        const firstInput = newRow.querySelector('input, textarea, select');
        firstInput?.focus();
      }
    });
  });

  /* =========================================================
     4. Mobile / WhatsApp & Map Auto-Sync Helpers
     ========================================================= */
  const brandForm = document.querySelector('[data-brand-sync-form]');
  if (brandForm) {
    const phoneInput = brandForm.querySelector('#c-phone');
    const telHrefInput = brandForm.querySelector('#c-phone-href');
    const autoPhoneChk = brandForm.querySelector('#c-auto-phone');
    const waInput = brandForm.querySelector('#c-wa');
    const waSameChk = brandForm.querySelector('#c-wa-same');

    const normalizeDigits = (raw) => raw.replace(/[^0-9+]/g, '');
    const normalizeWa = (raw) => {
      const digits = raw.replace(/\D/g, '');
      if (digits.length === 10) return '91' + digits;
      if (digits.length === 11 && digits.startsWith('0')) return '91' + digits.slice(1);
      return digits;
    };

    const syncPhone = () => {
      if (!phoneInput) return;
      if (autoPhoneChk?.checked && telHrefInput) {
        const clean = normalizeDigits(phoneInput.value);
        if (clean && !clean.startsWith('+') && clean.length === 10) {
          telHrefInput.value = 'tel:+91' + clean;
        } else {
          telHrefInput.value = clean ? 'tel:' + clean : '';
        }
      }
      if (waSameChk?.checked && waInput) {
        waInput.value = normalizeWa(phoneInput.value);
      }
    };

    phoneInput?.addEventListener('input', syncPhone);
    autoPhoneChk?.addEventListener('change', syncPhone);
    waSameChk?.addEventListener('change', syncPhone);

    const addr1 = brandForm.querySelector('#c-addr1');
    const addr2 = brandForm.querySelector('#c-addr2');
    const postal = brandForm.querySelector('#c-postal');
    const mapUrl = brandForm.querySelector('#c-map-url');
    const mapEmbed = brandForm.querySelector('#c-map-embed');
    const autoMapsChk = brandForm.querySelector('#c-auto-maps');

    const syncMaps = () => {
      if (!autoMapsChk?.checked) return;
      const cityVal = brandForm.querySelector('[name="city"]')?.value || '';
      const stateVal = brandForm.querySelector('[name="state"]')?.value || '';
      const fullAddr = [addr1?.value, addr2?.value, cityVal, stateVal, postal?.value]
        .map((v) => (v || '').trim())
        .filter(Boolean)
        .join(', ');
      if (!fullAddr) return;
      const encoded = encodeURIComponent(fullAddr);
      if (mapUrl) mapUrl.value = 'https://www.google.com/maps/search/?api=1&query=' + encoded;
      if (mapEmbed) mapEmbed.value = 'https://www.google.com/maps?q=' + encoded + '&output=embed';
    };

    [addr1, addr2, postal].forEach((el) => el?.addEventListener('input', syncMaps));
    autoMapsChk?.addEventListener('change', syncMaps);
  }

  /* =========================================================
     5. Calculator Preset Dropdown
     ========================================================= */
  const calcPresetSelect = document.querySelector('[data-calc-preset]');
  if (calcPresetSelect) {
    const presets = {
      standard: { resMin: 55000, resMax: 68000, comMin: 48000, comMax: 58000, indMin: 42000, indMax: 52000, yield: 4.1, tRes: 7.2, tCom: 9.2, tInd: 8.5 },
      economy: { resMin: 48000, resMax: 58000, comMin: 43000, comMax: 52000, indMin: 38000, indMax: 46000, yield: 4.1, tRes: 7.0, tCom: 8.8, tInd: 8.0 },
      premium: { resMin: 64000, resMax: 82000, comMin: 55000, comMax: 68000, indMin: 48000, indMax: 58000, yield: 4.3, tRes: 7.5, tCom: 9.5, tInd: 8.8 },
    };

    calcPresetSelect.addEventListener('change', () => {
      const p = presets[calcPresetSelect.value];
      if (!p) return;
      const form = calcPresetSelect.closest('form');
      if (!form) return;
      const setVal = (name, val) => {
        const el = form.querySelector(`[name="${name}"]`);
        if (el) el.value = String(val);
      };
      setVal('res_min', p.resMin);
      setVal('res_max', p.resMax);
      setVal('com_min', p.comMin);
      setVal('com_max', p.comMax);
      setVal('ind_min', p.indMin);
      setVal('ind_max', p.indMax);
      setVal('daily_yield', p.yield);
      setVal('tariff_res', p.tRes);
      setVal('tariff_com', p.tCom);
      setVal('tariff_ind', p.tInd);
    });
  }

  /* =========================================================
     6. Quick Add Enquiry Dialog
     ========================================================= */
  const addLeadDialog = document.getElementById('admin-add-lead-dialog');
  if (addLeadDialog) {
    document.querySelectorAll('[data-open-add-lead]').forEach((btn) => {
      btn.addEventListener('click', () => addLeadDialog.showModal());
    });
    addLeadDialog.querySelectorAll('[data-close-add-lead]').forEach((btn) => {
      btn.addEventListener('click', () => addLeadDialog.close());
    });
    addLeadDialog.addEventListener('click', (e) => {
      if (e.target === addLeadDialog) addLeadDialog.close();
    });
  }

  /* =========================================================
     7. Project GPS Coordinate Paste Helper
     ========================================================= */
  const geoPasteInput = document.querySelector('[data-geo-paste]');
  if (geoPasteInput) {
    const latInput = document.querySelector('[data-geo-lat]');
    const lngInput = document.querySelector('[data-geo-lng]');
    geoPasteInput.addEventListener('input', () => {
      const raw = geoPasteInput.value || '';
      const nums = raw.match(/-?\d{1,3}\.\d{3,}/g);
      if (nums && nums.length >= 2) {
        const lat = Number(nums[0]);
        const lng = Number(nums[1]);
        if (lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
          if (latInput) {
            latInput.value = String(lat);
            latInput.dispatchEvent(new Event('input', { bubbles: true }));
          }
          if (lngInput) {
            lngInput.value = String(lng);
            lngInput.dispatchEvent(new Event('input', { bubbles: true }));
          }
        }
      }
    });
  }

  /* =========================================================
     8. Sticky Side-by-Side Live Website Preview Sync
     ========================================================= */
  const previewPanel = document.querySelector('[data-live-preview-panel]');
  const editorContainer = document.querySelector('.adm-split-editor');
  if (previewPanel && editorContainer) {
    const pulseTarget = (el) => {
      el.classList.remove('is-just-changed');
      void el.offsetWidth;
      el.classList.add('is-just-changed');
    };

    const syncFieldToPreview = (control, animate = true) => {
      const name = control.getAttribute('name');
      if (!name) return;

      // Update text targets
      previewPanel.querySelectorAll(`[data-live-bind="${CSS.escape(name)}"]`).forEach((target) => {
        let nextVal = control.value || '';
        if (target.textContent !== nextVal) {
          target.textContent = nextVal || '—';
          if (animate) pulseTarget(target);
        }
      });

      // Update image targets from image picker select or upload
      const picker = control.closest('[data-image-picker]');
      if (picker) {
        const selectEl = picker.querySelector('[data-image-select]');
        const fieldName = selectEl?.getAttribute('name');
        const previewImg = picker.querySelector('[data-image-preview]');
        if (fieldName && previewImg?.src) {
          previewPanel.querySelectorAll(`[data-live-img="${CSS.escape(fieldName)}"]`).forEach((imgEl) => {
            if (imgEl.src !== previewImg.src) {
              imgEl.src = previewImg.src;
              if (animate) pulseTarget(imgEl);
            }
          });
        }
      }
    };

    const syncCalcPreview = () => {
      const calcBox = previewPanel.querySelector('[data-live-calc-preview]');
      if (!calcBox) return;
      const num = (n, fallback) => Number(editorContainer.querySelector(`[name="${n}"]`)?.value) || fallback;
      const resMin = num('res_min', 55000);
      const resMax = num('res_max', 68000);
      const dailyYield = Math.max(1, num('daily_yield', 4.1));
      const tariff = Math.max(1, num('tariff_res', 7.2));
      const sampleBill = 4500;
      const units = Math.round(sampleBill / tariff);
      const kw = Math.max(1, Math.round(units / (dailyYield * 30)));
      const costMin = kw * resMin;
      const costMax = kw * resMax;
      const monthlySavings = Math.round(Math.min(kw * dailyYield * 30, units * 0.95) * tariff);
      const annual = monthlySavings * 12;
      const payback = annual > 0 ? Math.max(1.5, ((costMin + costMax) / 2) / annual).toFixed(1) : '4.0';

      const setCalc = (key, text) => {
        const el = calcBox.querySelector(`[data-calc-out="${key}"]`);
        if (el) el.textContent = text;
      };
      const fmt = (n) => new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', maximumFractionDigits: 0 }).format(n);
      setCalc('kw', `${kw} kW`);
      setCalc('cost', `${fmt(costMin)} – ${fmt(costMax)}`);
      setCalc('monthly', `~${fmt(monthlySavings)}/mo`);
      setCalc('payback', `~${payback} yrs`);
    };

    editorContainer.addEventListener('input', (e) => {
      const target = e.target;
      if (!(target instanceof HTMLElement)) return;
      syncFieldToPreview(target, true);
      if (target.closest('#c-phone, #c-auto-phone, #c-wa-same')) {
        const hrefEl = editorContainer.querySelector('#c-phone-href');
        const waEl = editorContainer.querySelector('#c-wa');
        if (hrefEl) syncFieldToPreview(hrefEl, true);
        if (waEl) syncFieldToPreview(waEl, true);
      }
      if (target.closest('[data-preset-wrap]')) {
        const hiddenVal = target.closest('[data-preset-wrap]')?.querySelector('[data-preset-value]');
        if (hiddenVal) syncFieldToPreview(hiddenVal, true);
      }
      syncCalcPreview();
    });

    editorContainer.addEventListener('change', (e) => {
      const target = e.target;
      if (!(target instanceof HTMLElement)) return;
      if (target.closest('[data-preset-wrap]')) {
        const hiddenVal = target.closest('[data-preset-wrap]')?.querySelector('[data-preset-value]');
        if (hiddenVal) syncFieldToPreview(hiddenVal, true);
      } else {
        syncFieldToPreview(target, true);
      }
      if (target.closest('#c-phone, #c-auto-phone, #c-wa-same')) {
        const hrefEl = editorContainer.querySelector('#c-phone-href');
        const waEl = editorContainer.querySelector('#c-wa');
        if (hrefEl) syncFieldToPreview(hrefEl, true);
        if (waEl) syncFieldToPreview(waEl, true);
      }
      syncCalcPreview();
    });

    // Initial hydrate on load without pulse animation
    setTimeout(() => {
      editorContainer.querySelectorAll('input, select, textarea').forEach((el) => {
        syncFieldToPreview(el, false);
      });
      syncCalcPreview();
    }, 30);

    // Live Preview Tabs (Instant Spot vs Live Website Iframe)
    const lpTabs = previewPanel.querySelectorAll('[data-lp-switch]');
    const lpPanes = previewPanel.querySelectorAll('[data-lp-pane]');
    const frameShell = previewPanel.querySelector('[data-lp-frame-shell]');
    const iframeEl = previewPanel.querySelector('[data-lp-iframe]');

    lpTabs.forEach((btn) => {
      btn.addEventListener('click', () => {
        const mode = btn.getAttribute('data-lp-switch');
        lpTabs.forEach((b) => {
          const act = b === btn;
          b.classList.toggle('is-active', act);
          b.setAttribute('aria-selected', String(act));
        });
        lpPanes.forEach((p) => {
          p.hidden = p.getAttribute('data-lp-pane') !== mode;
        });
        if (mobileCollapseBtn) {
          mobileCollapseBtn.setAttribute('aria-expanded', 'true');
          mobileCollapseBtn.textContent = 'Hide ▴';
        }
      });
    });

    previewPanel.querySelectorAll('[data-lp-viewport]').forEach((btn) => {
      btn.addEventListener('click', () => {
        frameShell?.classList.toggle('is-mobile', btn.getAttribute('data-lp-viewport') === 'mobile');
      });
    });

    previewPanel.querySelector('[data-lp-reload]')?.addEventListener('click', () => {
      if (iframeEl) iframeEl.src = iframeEl.src;
    });

    const mobileCollapseBtn = previewPanel.querySelector('[data-lp-mobile-toggle]');
    mobileCollapseBtn?.addEventListener('click', () => {
      const expanded = mobileCollapseBtn.getAttribute('aria-expanded') === 'true';
      const nextExpanded = !expanded;
      mobileCollapseBtn.setAttribute('aria-expanded', String(nextExpanded));
      mobileCollapseBtn.textContent = nextExpanded ? 'Hide ▴' : 'Show Preview ▾';
      const activeMode = previewPanel.querySelector('.lp-tab-btn.is-active')?.getAttribute('data-lp-switch') || 'spot';
      lpPanes.forEach((p) => {
        p.hidden = !nextExpanded || p.getAttribute('data-lp-pane') !== activeMode;
      });
    });
  }
})();
