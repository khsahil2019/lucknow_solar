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
})();
