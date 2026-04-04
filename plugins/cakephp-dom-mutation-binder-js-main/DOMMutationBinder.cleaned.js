// Used by setupDependentSelects to cancel in-flight requests per trigger
const _fetchControllers = new WeakMap();
const LastQuery = new Map(); // key: tableName, value: URLSearchParams

class DOMMutationBinder {
  static handlers = {
    /* DataTables */
    '[data-datatable]': (table) => {
      table.dataset.dtInstance = true;
      new this.DataTableManager(table);
      this.setupBulkActions(table);
    },
    '[data-datatable-add-row]': (button) => {
      button.addEventListener('click', (e) => this.handleAddRowClick(e, button));
    },

    /* Modals */
    '.modal-trigger': (trigger) => {
      trigger.addEventListener('click', (e) => this.handleModalTrigger(e, trigger));
    },
    '.launch-filebrowser': (button) => {
      button.addEventListener('click', (e) => this.handleFileBrowserLaunch(e, button));
    },

    /* Asset Management */
    '.attach-asset-button': (button) => {
      button.addEventListener('click', (e) => this.handleAssetAttach(e, button));
    },
    '.detach-button': (button) => {
      button.addEventListener('click', (e) => this.handleAssetDetach(e, button));
    },

    /* Preview audio play button */
    '.play-sound': (button) => {
      button.addEventListener('click', (e) => {
        const url = button.dataset.soundUrl;
        if (!url) return;

        document.querySelectorAll('audio.lemon-preview-audio').forEach(audio => audio.pause());

        let audio = button._lemonAudio;
        if (!audio) {
          audio = new Audio(url);
          audio.classList.add('lemon-preview-audio');
          button._lemonAudio = audio;
        }
        audio.currentTime = 0;
        audio.play();
      });
    },

    /* Row action handlers */
    '.data-table-row-actions [data-action]': (button) => {
      const { ok, unmet } = DOMMutationBinder.checkDependencies(button);

      if (!ok) {
        const fallback = button.dataset.fallbackAction;
        if (fallback) {
          button.dataset.action = fallback;
        } else {
          button.remove();
          return;
        }
      }

      button.addEventListener('click', (e) => {
        const action = button.dataset.action;
        const rawUrl = button.dataset.url || '';
        const row = button.closest('tr');
        const rowId = row?.dataset.rowId;

        const ctx = {
          id: rowId,
          model: button.dataset.model || '',
          context: button.dataset.context || button.dataset.contextDomain || ''
        };
        const url = DOMMutationBinder.resolveUrlTemplate(rawUrl, ctx);

        if (action !== 'edit' && action !== 'view_modal') {
          e.preventDefault();
        }

        document.dispatchEvent(new CustomEvent('lemon:rowAction', {
          detail: { action, rowId, url, row, button },
          bubbles: true
        }));
      });
    },

    /* Pagination */
    '.pagination-container a.page-link': (link) => {
      const container = link.closest('.pagination-container');
      const tableName = container?.dataset.dataTableName;
      if (!tableName) return;

      let pageClicked = '1';
      try {
        const url = new URL(link.getAttribute('href'), window.location.origin);
        pageClicked = url.searchParams.get('page') || link.dataset.page || '1';
      } catch {}

      const form = DOMMutationBinder.findSearchForm(tableName);
      const snap = new URLSearchParams(LastQuery.get(tableName) || DOMMutationBinder.buildParamsFromForm(form));
      snap.set('page', pageClicked);

      const base = new URL(form.action, window.location.origin);
      base.search = snap.toString();
      link.setAttribute('href', base.pathname + '?' + base.searchParams.toString());

      link.addEventListener('click', (e) => {
        e.preventDefault();
        form.dataset.submissionSource = 'pagination';
        const latest = new URLSearchParams(LastQuery.get(tableName) || DOMMutationBinder.buildParamsFromForm(form));
        latest.set('page', pageClicked);
        LastQuery.set(tableName, latest);

        form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
      }, { passive: false });
    },

    /* Tab hash sync */
    '[data-bs-toggle="tab"]': (tab) => {
      tab.addEventListener('shown.bs.tab', (e) => {
        const hash = e.target.getAttribute('href');
        if (hash?.startsWith('#')) {
          history.replaceState(null, '', hash);
        }
      });

      const currentHash = window.location.hash;
      if (currentHash && tab.getAttribute('href') === currentHash) {
        const tabInstance = bootstrap.Tab.getOrCreateInstance(tab);
        tabInstance.show();
      }
    }
  };

  static init() {
    this.setupObservers();
    this.setupModalUtilities();
    this.scanDocument();
    this.setupBulkActionListener();
    this.setupRowActionListener();
    this.setupAjaxFormSubmitListener();
    this.setupDependentSelects();
    this.hydrateSelectedValues(document);
  }

  /* ==================== */
  /* URL & Dependency Utilities */
  /* ==================== */

  static resolveUrlTemplate(url, ctx = {}) {
    if (!url) return url;
    return url
      .replace(/:id\b/g, ctx.id ?? '')
      .replace(/:model\b/g, ctx.model ?? '')
      .replace(/:context\b/g, ctx.context ?? '')
      .replace(/:value\b/g, ctx.value ?? '');
  }

  static dependencyChecks = {
    modalPresent: () => !!document.querySelector('#dynamicModal'),
    iconsPresent: () =>
      !!document.querySelector('link[href*="bootstrap-icons"]') || !!document.querySelector('.bi'),
    urlPresent: (el) => !!(el.dataset.url || el.getAttribute('href')),
  };

  static checkDependencies(el) {
    const deps = (el.dataset.deps || '')
      .split(',')
      .map(s => s.trim())
      .filter(Boolean);

    const unmet = deps.filter(d => {
      const check = this.dependencyChecks[d];
      try { return check ? !check(el) : false; } catch { return true; }
    });

    return { ok: unmet.length === 0, unmet };
  }

  static getCsrfToken() {
    return document.querySelector('meta[name="csrfToken"]')?.content;
  }

  /* ==================== */
  /* Add Row / Modal Form */
  /* ==================== */

  static handleAddRowClick(event, button) {
    event.preventDefault();

    const row = button.closest('tr');
    const ctx = {
      id: row?.dataset.rowId || button.dataset.id || '',
      model: button.dataset.model || '',
      context: button.dataset.context || button.dataset.contextDomain || ''
    };

    const raw = button.dataset.modalUrl || button.dataset.url || '';
    let url = this.resolveUrlTemplate(raw, ctx);

    if (ctx.context && !/:context\b/.test(raw)) {
      url += '/' + encodeURIComponent(ctx.context);
    }

    const mode = button.dataset.modalMode || 'form';

    this.loadModalContent(url, mode, (responseData) => {
      if (mode === 'form') {
        this.bindModalFormSubmit(button.closest('[data-datatable]'), responseData.formEl);
      }
    });
  }

  /* ==================== */
  /* Search Form Helpers */
  /* ==================== */

  static findSearchForm(tableName) {
    let form = document.querySelector(`form[data-ajax-submit="true"][data-data-table-name="${tableName}"]`);
    if (form) return form;
    return document.querySelector('form[data-ajax-submit="true"]');
  }

  static buildParamsFromForm(form) {
    const fd = new FormData(form);
    if (!fd.has('page')) fd.set('page', form.querySelector('[name="page"]')?.value || '1');
    return new URLSearchParams(fd);
  }

  /* ==================== */
  /* Modal Content Loading */
  /* ==================== */

  static async loadModalContent(url, mode, callback) {
    const modalEl = document.querySelector('#dynamicModal');
    const bodyEl = document.querySelector('#dynamicModalBody');
    const titleEl = document.querySelector('#dynamicModalLabel');

    if (!modalEl || !bodyEl) return;

    if (titleEl) titleEl.textContent = 'Loading...';
    bodyEl.innerHTML = '<div class="text-center p-4"><div class="spinner-border"></div></div>';
    bootstrap.Modal.getOrCreateInstance(modalEl).show();

    try {
      const response = await fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
      });
      if (!response.ok) throw new Error(`HTTP ${response.status}`);

      const html = await response.text();
      bodyEl.innerHTML = html;
      if (titleEl) titleEl.textContent = mode === 'form' ? 'Add New Row' : 'Details';

      this.hydrateSelectedValues(bodyEl);

      const formEl = bodyEl.querySelector('form') || bodyEl.querySelector('.modal-content');
      callback({ formEl });
    } catch {
      bodyEl.innerHTML = "<div class='alert alert-danger'>Failed to load content.</div>";
    }
  }

  static bindModalFormSubmit(table, formEl) {
    if (!formEl || formEl.tagName !== 'FORM') {
      formEl = formEl?.querySelector?.('form');
    }
    if (!formEl) return;

    formEl.addEventListener('submit', async (e) => {
      e.preventDefault();

      const csrfToken = this.getCsrfToken();
      const body = new URLSearchParams(new FormData(formEl));
      if (csrfToken) body.append('_csrfToken', csrfToken);

      try {
        const response = await fetch(formEl.action, {
          method: 'POST',
          body,
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/x-www-form-urlencoded'
          },
          credentials: 'same-origin'
        });
        if (!response.ok) throw new Error(`HTTP ${response.status}`);

        const data = await response.json();
        if (data.success) {
          this.prependNewRow(table, data.row);
          bootstrap.Modal.getInstance(document.querySelector('#dynamicModal'))?.hide();
          Toastify({ text: 'Saved successfully', className: 'success', duration: 3000 }).showToast();
        } else {
          Toastify({ text: data.message || 'Save failed', className: 'error', duration: 3000 }).showToast();
        }
      } catch {
        Toastify({ text: 'Request failed', className: 'error', duration: 3000 }).showToast();
      }
    });
  }

  static prependNewRow(table, rowData) {
    const row = document.createElement('tr');
    row.dataset.rowId = rowData.id;

    row.innerHTML = `
      <td><input type="checkbox" class="row-selector" value="${rowData.id}"></td>
      <td>${rowData.type}</td>
      <td>${rowData.value}</td>
      <td>${rowData.created}</td>
      <td>
        <button class="btn btn-sm btn-primary" data-row-action="edit">Edit</button>
        <button class="btn btn-sm btn-danger" data-row-action="delete">Delete</button>
      </td>
    `;

    table.querySelector('tbody').prepend(row);
    this.processElement(row);
  }

  /* ==================== */
  /* AJAX Form Submit */
  /* ==================== */

  static setupAjaxFormSubmitListener() {
    document.body.addEventListener('submit', async (e) => {
      const form = e.target.closest('form[data-ajax-submit="true"]');
      if (!form) return;
      e.preventDefault();

      const tableName = form.dataset.dataTableName;
      const table = document.querySelector(`table[data-data-table-name="${tableName}"]`);

      let params;
      if (form.dataset.submissionSource === 'pagination' && LastQuery.has(tableName)) {
        params = new URLSearchParams(LastQuery.get(tableName));
      } else {
        params = DOMMutationBinder.buildParamsFromForm(form);
        params.set('page', '1');
      }

      const url = form.action;
      const body = new FormData();
      for (const [k, v] of params.entries()) body.append(k, v);

      const csrfToken = this.getCsrfToken();
      if (csrfToken) body.append('_csrfToken', csrfToken);

      table?.classList.add('loading');

      try {
        const response = await fetch(url, {
          method: 'POST',
          body,
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          credentials: 'same-origin'
        });
        if (!response.ok) throw new Error(`HTTP ${response.status}`);

        const html = await response.text();
        const doc = new DOMParser().parseFromString(html, 'text/html');

        const newBody = doc.querySelector(`table[data-data-table-name="${tableName}"] tbody`);
        if (newBody && table) table.querySelector('tbody').replaceWith(newBody);

        const sel = form.dataset.paginationContainer;
        if (sel) {
          const newEls = doc.querySelectorAll(sel);
          const oldEls = document.querySelectorAll(sel);
          newEls.forEach((fresh, i) => {
            const old = oldEls[i];
            if (!old) return;
            old.innerHTML = fresh.innerHTML;
            DOMMutationBinder.processElement(old);
          });
        }

        LastQuery.set(tableName, new URLSearchParams(params));
      } catch (err) {
        console.error('AJAX form submit failed:', err);
        Toastify({ text: 'Failed to load results.', className: 'error', duration: 3000 }).showToast();
      } finally {
        table?.classList.remove('loading');
        delete form.dataset.submissionSource;
      }
    });
  }

  /* ==================== */
  /* Row Actions */
  /* ==================== */

  static setupRowActionListener() {
    document.addEventListener('lemon:rowAction', async (e) => {
      const { action, rowId, url, row } = e.detail;

      if (!action || !rowId || !url || !row) {
        console.error('Row action missing parameters', e.detail);
        return;
      }

      if (action === 'delete') {
        if (!confirm(`Are you sure you want to delete entry #${rowId}?`)) return;

        const csrfToken = this.getCsrfToken();

        try {
          const response = await fetch(url, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-Token': csrfToken
            }
          });
          if (!response.ok) throw new Error(`HTTP ${response.status}`);

          const data = await response.json();
          const thisrow = document.querySelector(`tr[data-row-id="${rowId}"]`);

          if (data.success) {
            thisrow?.remove();
            Toastify({ text: 'Deleted successfully.', className: 'success', duration: 3000 }).showToast();
          } else {
            Toastify({ text: data.error || 'Delete failed.', className: 'error', duration: 3000 }).showToast();
          }
        } catch (error) {
          console.error('Row delete failed:', error);
          Toastify({ text: 'Delete failed.', className: 'error', duration: 3000 }).showToast();
        }
      }
    });
  }

  /* ==================== */
  /* Bulk Actions */
  /* ==================== */

  static setupBulkActionListener() {
    document.addEventListener('lemon:bulkAction', async (e) => {
      const { action, ids, url } = e.detail;

      if (!action || !ids || !url) return;

      if (action === 'delete') {
        if (!confirm(`Are you sure you want to delete ${ids.length} item(s)?`)) return;

        const csrfToken = this.getCsrfToken();

        try {
          const response = await fetch(url, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-Token': csrfToken,
            },
            body: JSON.stringify({ ids }),
          });
          if (!response.ok) throw new Error(`HTTP ${response.status}`);

          const data = await response.json();

          if (Array.isArray(data.success)) {
            data.success.forEach(id => {
              document.querySelector(`[data-row-id="${id}"]`)?.remove();
            });
          }

          if (Array.isArray(data.failed)) {
            data.failed.forEach(id => {
              const row = document.querySelector(`[data-row-id="${id}"]`);
              if (row) {
                row.style.opacity = '0.5';
                const checkbox = row.querySelector('.row-selector');
                if (checkbox) {
                  checkbox.disabled = true;
                  checkbox.checked = false;
                }
              }
            });
          }

          const successCount = data.success?.length || 0;
          const failedCount = data.failed?.length || 0;
          Toastify({
            text: `Deleted: ${successCount}, Failed: ${failedCount}`,
            className: failedCount ? 'warning' : 'success',
            duration: 4000
          }).showToast();

          if (typeof window.onBulkDeleteComplete === 'function') {
            window.onBulkDeleteComplete(data.success, data.failed);
          }

          const table = document.querySelector('[data-datatable][data-dt-instance]');
          if (table) {
            const anyChecked = table.querySelectorAll('.row-selector:checked').length > 0;
            const panel = table.closest('.table-container')?.querySelector('.bulk-actions-panel');
            if (panel) panel.style.display = anyChecked ? 'flex' : 'none';
          }
        } catch (error) {
          console.error('Bulk delete failed', error);
          Toastify({ text: 'Bulk action failed.', className: 'error', duration: 3000 }).showToast();
        }
      }
    });
  }

  /* ==================== */
  /* Dependent Selects */
  /* ==================== */

  static setupDependentSelects() {
    document.body.addEventListener('change', async (e) => {
      const trigger = e.target?.closest?.('[data-options-target][data-options-url]');
      if (!trigger) return;

      const container = trigger.closest('.modal, form') || document;
      const targetSelectors = trigger.getAttribute('data-options-target')?.split(',')
        .map(s => s.trim())
        .filter(Boolean) || [];
      const targets = targetSelectors
        .map(sel => container.querySelector(sel))
        .filter(Boolean);

      if (!targets.length) return;

      const urlTemplate = trigger.getAttribute('data-options-url') || '';
      const value = trigger.value ?? '';
      let url = urlTemplate.replace(':value', encodeURIComponent(value));

      const method = (trigger.getAttribute('data-options-method') || 'GET').toUpperCase();

      let extraParams = {};
      const paramsRaw = trigger.getAttribute('data-options-params');
      if (paramsRaw) {
        try { extraParams = JSON.parse(paramsRaw) || {}; } catch { /* ignore */ }
      }

      const passthrough = (trigger.getAttribute('data-options-pass') || '')
        .split(',').map(s => s.trim()).filter(Boolean);
      if (passthrough.length) {
        const fd = new FormData(container.closest('form') || container);
        passthrough.forEach(name => {
          if (fd.has(name)) extraParams[name] = fd.getAll(name).length > 1 ? fd.getAll(name) : fd.get(name);
        });
      }

      const headers = {};
      const csrf = this.getCsrfToken();
      if (csrf) headers['X-CSRF-Token'] = csrf;

      let body;
      const bodyRaw = trigger.getAttribute('data-options-body');
      if (bodyRaw && method !== 'GET' && method !== 'HEAD') {
        try {
          body = JSON.stringify(JSON.parse(bodyRaw));
          headers['Content-Type'] = 'application/json';
        } catch { /* invalid JSON */ }
      }

      if (method === 'GET' || method === 'HEAD') {
        const qs = new URLSearchParams(extraParams).toString();
        if (qs) url = `${url}${url.includes('?') ? '&' : '?'}${qs}`;
      }

      try {
        _fetchControllers.get(trigger)?.abort();
      } catch {}
      const controller = new AbortController();
      _fetchControllers.set(trigger, controller);

      targets.forEach(t => {
        t.setAttribute('disabled', 'disabled');
        t.classList.add('is-loading');
      });

      trigger.dispatchEvent(new CustomEvent('dependent:beforeLoad', {
        bubbles: true,
        detail: { trigger, targets, url, method, extraParams }
      }));

      try {
        const res = await fetch(url, {
          method,
          headers,
          body: (method !== 'GET' && method !== 'HEAD') ? (body ?? JSON.stringify(extraParams)) : undefined,
          signal: controller.signal,
          credentials: 'same-origin',
        });

        if (!res.ok) throw new Error(`HTTP ${res.status}`);

        const ct = res.headers.get('content-type') || '';
        let data;
        if (ct.includes('application/json')) {
          data = await res.json();
        } else {
          const text = await res.text();
          data = { type: 'text', value: text ?? '' };
        }

        if (Array.isArray(data)) {
          data.forEach(item => {
            if (!item || !item.spec) return;
            let t = null;
            if (item.target) {
              t = container.querySelector(item.target) ||
                  targets.find(x => x.name === item.target || x.id === item.target) || null;
            }
            (t || targets[0]) && DOMMutationBinder.populateWidget(t || targets[0], item.spec);
          });
        } else {
          targets.forEach(t => DOMMutationBinder.populateWidget(t, data));
        }

        trigger.dispatchEvent(new CustomEvent('dependent:afterLoad', {
          bubbles: true,
          detail: { trigger, targets, url, method, data }
        }));
      } catch (err) {
        if (err?.name === 'AbortError') return;
        console.error('Failed loading dependent options:', err);
        targets.forEach(t => DOMMutationBinder.populateWidget(t, { type: 'text', value: '' }));
        trigger.dispatchEvent(new CustomEvent('dependent:error', {
          bubbles: true,
          detail: { trigger, targets, error: err }
        }));
      } finally {
        targets.forEach(t => {
          t.removeAttribute('disabled');
          t.classList.remove('is-loading');
        });
      }
    });
  }

  static populateWidget(target, payload) {
    const { type = 'text', options = null, value = null, empty = 'Choose…' } = payload;

    const name = target.getAttribute('name');
    const id = target.getAttribute('id') || `auto_${Math.random().toString(36).slice(2)}`;
    const label = (target.closest('.mb-3')?.querySelector('label')?.textContent) || '';

    const wrapper = target.closest('.mb-3') || target.parentElement;
    let html = '';

    if (type === 'select') {
      const opts = options || {};
      const selected = (value ?? target.getAttribute('data-selected') ?? '').toString();
      const optionsHtml = [
        `<option value="">${empty}</option>`,
        ...Object.entries(opts).map(([k, v]) =>
          `<option value="${String(k)}"${String(k) === selected ? ' selected' : ''}>${String(v)}</option>`
        )
      ].join('');
      html = `
        <div class="mb-3 select">
          ${label ? `<label class="form-label" for="${id}">${label}</label>` : ''}
          <select name="${name}" id="${id}" class="form-select" data-selected="${selected}">${optionsHtml}</select>
        </div>`;
    } else if (type === 'checkbox') {
      const checked = (value === true || value === '1' || target.getAttribute('data-selected') === '1') ? 'checked' : '';
      html = `
        <div class="mb-3 form-check">
          <input type="checkbox" name="${name}" id="${id}" class="form-check-input" ${checked} value="1">
          ${label ? `<label class="form-check-label" for="${id}">${label}</label>` : ''}
        </div>`;
    } else {
      const val = (value ?? target.getAttribute('data-selected') ?? '').toString().replace(/"/g, '&quot;');
      const inputType = (['text', 'number', 'email'].includes(type)) ? type : 'text';
      html = `
        <div class="mb-3">
          ${label ? `<label class="form-label" for="${id}">${label}</label>` : ''}
          <input type="${inputType}" name="${name}" id="${id}" class="form-control" value="${val}">
        </div>`;
    }

    wrapper.insertAdjacentHTML('beforebegin', html);
    wrapper.remove();
  }

  static hydrateSelectedValues(root = document) {
    root.querySelectorAll('select[data-selected]').forEach(sel => {
      const selected = sel.getAttribute('data-selected');
      if (!selected) return;
      const opt = sel.querySelector(`option[value="${CSS.escape(selected)}"]`);
      if (opt) opt.selected = true;
    });
  }

  /* ==================== */
  /* Core Observation System */
  /* ==================== */

  static setupObservers() {
    new MutationObserver((mutations) => {
      mutations.forEach((mutation) => {
        mutation.addedNodes.forEach((node) => {
          if (node.nodeType === Node.ELEMENT_NODE) {
            this.processElement(node);
          }
        });
      });
    }).observe(document.body, {
      childList: true,
      subtree: true
    });
  }

  static processElement(el) {
    this.matchElement(el);
    if (el.querySelectorAll) {
      const selectors = Object.keys(this.handlers).join(',');
      el.querySelectorAll(selectors).forEach(child => this.matchElement(child));
    }
  }

  static matchElement(el) {
    for (const [selector, handler] of Object.entries(this.handlers)) {
      if (el.matches(selector) && !el.dataset.binderAttached) {
        handler(el);
        el.dataset.binderAttached = true;
      }
    }
  }

  /* ==================== */
  /* DataTable Manager */
  /* ==================== */

  static DataTableManager = class {
    constructor(table) {
      this.table = table;
      this.init();
    }

    init() {
      this.initSorting();
      this.initRowActions();
    }

    initSorting() {
      this.table.querySelectorAll('th[data-sortable="true"]').forEach(header => {
        header.addEventListener('click', () => {
          const field = header.dataset.field;
          const direction = header.dataset.sortDirection === 'asc' ? 'desc' : 'asc';
          header.dataset.sortDirection = direction;
          this.dispatchEvent('sort', { field, direction });
        });
      });
    }

    initRowActions() {
      this.table.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-row-action]');
        if (!btn) return;

        const action = btn.dataset.rowAction;
        const rowId = btn.closest('tr').dataset.rowId;

        if (btn.dataset.confirm && !confirm(btn.dataset.confirm)) return;

        this.handleAction(action, rowId);
      });
    }

    handleAction(action, rowId) {
      this.table.dispatchEvent(new CustomEvent(`datatable:${action}`, {
        detail: { rowId },
        bubbles: true
      }));
    }

    dispatchEvent(type, detail) {
      this.table.dispatchEvent(new CustomEvent(`datatable:${type}`, {
        detail,
        bubbles: true
      }));
    }

    getSelectedIds() {
      return Array.from(this.table.querySelectorAll('.row-selector:checked'))
                   .map(el => el.value);
    }
  };

  /* ==================== */
  /* Bulk Actions Setup */
  /* ==================== */

  static setupBulkActions(table) {
    const selectAll = table.querySelector('.select-all');
    if (selectAll) {
      selectAll.addEventListener('change', (e) => {
        table.querySelectorAll('.row-selector').forEach(checkbox => {
          checkbox.checked = e.target.checked;
        });
        this.toggleBulkPanel(table);
      });
    }

    table.addEventListener('change', (e) => {
      if (e.target.classList.contains('row-selector')) {
        this.toggleBulkPanel(table);
      }
    });

    const panel = table.closest('.table-container')?.querySelector('.bulk-actions-panel');
    if (panel) {
      panel.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-bulk-action]');
        if (!btn) return;

        const action = btn.dataset.bulkAction;
        const url = btn.dataset.url;
        const selectedIds = Array.from(
          table.querySelectorAll('.row-selector:checked')
        ).map(el => el.value);

        if (selectedIds.length === 0) {
          Toastify({ text: 'Please select at least one item', className: 'warning', duration: 3000 }).showToast();
          return;
        }

        this.handleBulkAction(action, selectedIds, url);
      });
    }
  }

  static toggleBulkPanel(table) {
    const panel = table.closest('.table-container')?.querySelector('.bulk-actions-panel');
    if (panel) {
      const anyChecked = table.querySelectorAll('.row-selector:checked').length > 0;
      panel.style.display = anyChecked ? 'flex' : 'none';
    }
  }

  static handleBulkAction(action, ids, url) {
    document.dispatchEvent(new CustomEvent('lemon:bulkAction', {
      detail: { action, ids, url },
      bubbles: true
    }));
  }

  /* ==================== */
  /* Modal Trigger */
  /* ==================== */

  static handleModalTrigger(e, trigger) {
    e.preventDefault();

    const raw = trigger.dataset.url || '';
    const ctx = {
      id: trigger.closest('tr')?.dataset.rowId || trigger.dataset.id || '',
      context: trigger.dataset.context || trigger.dataset.contextDomain || '',
      model: trigger.dataset.model || ''
    };

    let url = DOMMutationBinder.resolveUrlTemplate(raw, ctx);
    if (ctx.context && !/:context\b/.test(raw)) {
      url += '/' + encodeURIComponent(ctx.context);
    }

    const mode = trigger.dataset.mode || 'form';

    this.loadModalContent(url, mode, (responseData) => {
      if (mode === 'form') {
        this.bindModalFormSubmit(trigger.closest('[data-datatable]'), responseData.formEl);
      }
    });
  }

  /* ==================== */
  /* File Browser Launch */
  /* ==================== */

  static handleFileBrowserLaunch(e, button) {
    e.preventDefault();
    const target = button.dataset.target || '#fileBrowserModal';
    const modalElement = document.querySelector(target);

    if (modalElement && modalElement.classList.contains('modal')) {
      bootstrap.Modal.getOrCreateInstance(modalElement).show();
    }
  }

  /* ==================== */
  /* Asset Attach / Detach */
  /* ==================== */

  static async handleAssetAttach(e, button) {
    e.preventDefault();

    const assetId = button.dataset.assetId;
    const model = button.dataset.attachModel;
    const foreignKey = button.dataset.attachForeignKey;
    const table = button.dataset.attachTable || 'Attachments';
    const csrfToken = this.getCsrfToken();

    if (!assetId || !model || !foreignKey) return;

    try {
      const response = await fetch(`/attach/record/${encodeURIComponent(table)}`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-Token': csrfToken
        },
        body: JSON.stringify({ model, foreign_key: foreignKey, asset_id: assetId }),
        credentials: 'same-origin'
      });
      if (!response.ok) throw new Error(`HTTP ${response.status}`);

      Toastify({ text: 'Asset attached!', className: 'success', duration: 3000 }).showToast();
    } catch {
      Toastify({ text: 'Attachment failed', className: 'error', duration: 3000 }).showToast();
    }
  }

  static async handleAssetDetach(e, button) {
    e.preventDefault();

    const attachmentId = button.dataset.attachmentId;
    const joinTable = button.dataset.joinTableName || 'Attachments';
    const csrfToken = this.getCsrfToken();

    if (!attachmentId) return;
    if (!confirm('Are you sure you want to detach this media?')) return;

    try {
      const response = await fetch(`/detach/record/${encodeURIComponent(joinTable)}/${encodeURIComponent(attachmentId)}`, {
        method: 'POST',
        headers: { 'X-CSRF-Token': csrfToken },
        credentials: 'same-origin'
      });
      if (!response.ok) throw new Error(`HTTP ${response.status}`);

      const col = button.closest('.col');
      if (col) {
        col.style.transition = 'opacity 0.3s';
        col.style.opacity = '0';
        setTimeout(() => col.remove(), 300);
      }
      Toastify({ text: 'Media detached', className: 'success', duration: 3000 }).showToast();
    } catch {
      Toastify({ text: 'Detach failed', className: 'error', duration: 3000 }).showToast();
    }
  }

  /* ==================== */
  /* Modal Utilities */
  /* ==================== */

  static setupModalUtilities() {
    document.addEventListener('hide.bs.modal', (e) => {
      const active = document.activeElement;
      if (e.target.contains(active)) {
        active.blur();
      }
    });
  }

  /* ==================== */
  /* Document Scanning */
  /* ==================== */

  static scanDocument() {
    const selectors = Object.keys(this.handlers).join(',');
    document.querySelectorAll(selectors).forEach(el => {
      if (!el.dataset.binderAttached) this.matchElement(el);
    });
  }
}

document.addEventListener('DOMContentLoaded', () => {
  DOMMutationBinder.init();
});
