const LastQuery = new Map(); // key: tableName, value: URLSearchParams

class DOMMutationBinder {
  static componentRegistry = null;
  static csrfTokenProvider = null;
  static requestState = null;
  static fragmentUpdater = null;
  static ajaxFormBinding = null;
  static modalBinding = null;
  static dependentFieldBinding = null;
  static validationFocusBinding = null;
  static conflictRecoveryBinding = null;
  static collectionRefreshBinding = null;
  static compatibilityWarningsSeen = new Set();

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

    /* preview audio play button */
    '.play-sound': (button) => {
      button.addEventListener('click', (e) => {
        const url = button.dataset.soundUrl;
        if (!url) return;

        // Stop other playing audios if any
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
    /* data-table-row-action handlers */
    // '.data-table-row-actions [data-action]': (button) => {
    //   button.addEventListener('click', (e) => {
    //     // e.preventDefault();
    //     const action = button.dataset.action;
    //     const url = button.dataset.url;
    //     const row = button.closest('tr');
    //     const rowId = row?.dataset.rowId;
    //   // Only prevent default for actions handled manually
    //   // if (action !== 'edit' || action !== 'view_modal') {
    //   //   e.preventDefault();
    //   // }
    //   if (action !== 'edit' && action !== 'view_modal') {
    //     e.preventDefault();
    //   }

    //     document.dispatchEvent(new CustomEvent(`lemon:rowAction`, {
    //       detail: { action, rowId, url, row },
    //       bubbles: true
    //     }));
    //   });
    // }
    '.data-table-row-actions [data-action]': (button) => {
      DOMMutationBinder.warnCompatibilityOnce(
        'legacy-selector:data-table-row-actions',
        'Legacy selector .data-table-row-actions [data-action] is in use; prefer canonical binding paths where available.',
        { selector: '.data-table-row-actions [data-action]' }
      );

      // ✅ Run dependency checks before binding the click
      const { ok, unmet } = DOMMutationBinder.checkDependencies(button);

      if (!ok) {
        const fallback = button.dataset.fallbackAction;
        console.info(
          'Row action suppressed due to unmet deps:',
          unmet.join(', '),
          { action: button.dataset.action, button }
        );

        if (fallback) {
          // morph this button into the fallback action
          button.dataset.action = fallback;
          // (optional) adjust icon/label/class here if you emit data-fallback-* attributes
        } else {
          // quietly remove the unusable action and stop here
          button.remove();
          return;
        }
      }

      // ✅ Normal binding continues
      button.addEventListener('click', (e) => {
        const action = button.dataset.action;
        const rawUrl = button.dataset.url || '';
        const row = button.closest('tr');
        const rowId = row?.dataset.rowId;

        // Build a real URL from :id/:model/:context tokens
        const ctx = {
          id: rowId,
          model: button.dataset.model || '',
          context: button.dataset.context || button.dataset.contextDomain || button.dataset.context_domain || ''
        };
        const url = DOMMutationBinder.resolveUrlTemplate(rawUrl, ctx);

        // Only prevent default for actions we handle manually
        if (action !== 'edit' && action !== 'view_modal') {
          e.preventDefault();
        }

        document.dispatchEvent(new CustomEvent('lemon:rowAction', {
          detail: { action, rowId, url, row, button },
          bubbles: true
        }));
      });
    },
  //   '.pagination-container a.page-link': (link) => {
  //   const href = link.getAttribute('href');
  //   const query = window.location.search;

  //   if (!href || href === '#' || href.startsWith('javascript:') || !query.includes('=')) return;

  //   try {
  //     const baseUrl = new URL(href, window.location.origin);
  //     const currentParams = new URLSearchParams(query);

  //     for (const [key, value] of currentParams.entries()) {
  //       if (!baseUrl.searchParams.has(key)) {
  //         baseUrl.searchParams.set(key, value);
  //       }
  //     }

  //     link.setAttribute('href', baseUrl.pathname + '?' + baseUrl.searchParams.toString());
  //   } catch (err) {
  //     console.warn('Could not parse pagination link href:', href);
  //   }
  // },
  '.pagination-container a.page-link': (link) => {
    const container = link.closest('.pagination-container');
    const tableName = container?.dataset.dataTableName;
    if (!tableName) return;

    // Determine the page the user clicked
    let pageClicked = '1';
    try {
      const url = new URL(link.getAttribute('href'), window.location.origin);
      pageClicked = url.searchParams.get('page') || link.dataset.page || '1';
    } catch {}

    // Compose href from SNAPSHOT (fallback to current form if no snapshot yet)
    const form = DOMMutationBinder.findSearchForm(tableName);
    const snap = new URLSearchParams(LastQuery.get(tableName) || DOMMutationBinder.buildParamsFromForm(form));
    snap.set('page', pageClicked);

    // Update href for graceful middle-click / copy
    const base = new URL(form.action, window.location.origin);
    base.search = snap.toString();
    link.setAttribute('href', base.pathname + '?' + base.searchParams.toString());

    // Intercept click → submit via AJAX using the SNAPSHOT, not the live form
    link.addEventListener('click', (e) => {
      e.preventDefault();
      form.dataset.submissionSource = 'pagination'; // tell submit listener to use LastQuery
      // also store the target page into LastQuery clone
      const latest = new URLSearchParams(LastQuery.get(tableName) || DOMMutationBinder.buildParamsFromForm(form));
      latest.set('page', pageClicked);
      LastQuery.set(tableName, latest);

      form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    }, { passive: false });
  },
  '[data-bs-toggle="tab"]': (tab) => {
    tab.addEventListener('shown.bs.tab', (e) => {
      const hash = e.target.getAttribute('href');
      if (hash?.startsWith('#')) {
        history.replaceState(null, '', hash);
      }
    });

    // On load, activate tab if URL hash matches
    const currentHash = window.location.hash;
    if (currentHash && tab.getAttribute('href') === currentHash) {
      const tabInstance = bootstrap.Tab.getOrCreateInstance(tab);
      tabInstance.show();
    }
  }


};

  static init() {
    this.initializeCoreModules();
    this.registerComponentBindings();
    this.setupValidationFocusBinding();
    this.setupObservers();
    this.setupModalUtilities();
    this.setupBulkActionListener();
    this.setupRowActionListener(); // ← ADD THIS
    this.setupAjaxFormSubmitListener();
    this.setupDependentSelects();
    this.hydrateSelectedValues(document);
    this.scanDocument();
  }

  static initializeCoreModules() {
    if (!this.componentRegistry && window.ComponentRegistry) {
      this.componentRegistry = new window.ComponentRegistry();
    }
    if (!this.csrfTokenProvider && window.CsrfTokenProvider) {
      this.csrfTokenProvider = new window.CsrfTokenProvider();
    }
    if (!this.requestState && window.RequestState) {
      this.requestState = new window.RequestState();
    }
    if (!this.fragmentUpdater && window.FragmentUpdater) {
      this.fragmentUpdater = new window.FragmentUpdater({
        onAfterApply: (root) => this.processElement(root),
      });
    }
    if (!this.ajaxFormBinding && window.AjaxFormBinding) {
      this.ajaxFormBinding = new window.AjaxFormBinding({
        csrfTokenProvider: this.csrfTokenProvider,
        requestState: this.requestState,
        fragmentUpdater: this.fragmentUpdater,
        lastQuery: LastQuery,
        buildParamsFromForm: (form) => this.buildParamsFromForm(form),
        processElement: (el) => this.processElement(el),
        logger: console,
      });
    }
    if (!this.modalBinding && window.ModalBinding) {
      this.modalBinding = new window.ModalBinding({
        resolveUrlTemplate: (url, ctx) => this.resolveUrlTemplate(url, ctx),
        hydrateSelectedValues: (root) => this.hydrateSelectedValues(root),
        processElement: (el) => this.processElement(el),
        onCompatibilityWarning: (key, message, metadata) => this.warnCompatibilityOnce(key, message, metadata),
        logger: console,
      });
    }
    if (!this.dependentFieldBinding && window.DependentFieldBinding) {
      this.dependentFieldBinding = new window.DependentFieldBinding({
        csrfTokenProvider: this.csrfTokenProvider,
        logger: console,
      });
    }
    if (!this.validationFocusBinding && window.ValidationFocusBinding) {
      this.validationFocusBinding = new window.ValidationFocusBinding({
        logger: console,
      });
    }
    if (!this.conflictRecoveryBinding && window.ConflictRecoveryBinding && this.modalBinding) {
      this.conflictRecoveryBinding = new window.ConflictRecoveryBinding({
        modalBinding: this.modalBinding,
        logger: console,
      });
    }
    if (!this.collectionRefreshBinding && window.CollectionRefreshBinding) {
      this.collectionRefreshBinding = new window.CollectionRefreshBinding({
        logger: console,
      });
    }
  }

  static setupValidationFocusBinding() {
    if (this.validationFocusBinding) {
      this.validationFocusBinding.attach(document);
    }
    if (this.conflictRecoveryBinding) {
      this.conflictRecoveryBinding.attach(document);
    }
    if (this.collectionRefreshBinding) {
      this.collectionRefreshBinding.attach(document);
    }
  }

  static registerComponentBindings() {
    if (!this.componentRegistry) {
      return;
    }

    this.componentRegistry.bindings = [];
    Object.entries(this.handlers).forEach(([selector, handler]) => {
      this.componentRegistry.registerBinding({
        key: selector,
        selector,
        bind: handler,
      });
    });
  }

static resolveUrlTemplate(url, ctx = {}) {
  if (!url) return url;
  return url
    .replace(/:id\b/g, ctx.id ?? '')
    .replace(/:model\b/g, ctx.model ?? '')
    .replace(/:context\b/g, ctx.context ?? '')
    .replace(/:value\b/g, ctx.value ?? ''); // handy for dependent selects
}
// --- Dependency checks and helper ---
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

static warnCompatibilityOnce(key, message, metadata = {}) {
  if (this.compatibilityWarningsSeen.has(key)) {
    return;
  }

  this.compatibilityWarningsSeen.add(key);
  console.warn(`[LemonTools compatibility] ${message}`, metadata);
}

static resolveModalTriggerRequest(el, options = {}) {
  if (this.modalBinding && typeof this.modalBinding.resolveTriggerRequest === 'function') {
    return this.modalBinding.resolveTriggerRequest(el, options);
  }

  const contextResolver =
    window.ModalBinding && typeof window.ModalBinding.resolveCompatibilityContextValue === 'function'
      ? window.ModalBinding.resolveCompatibilityContextValue
      : (trigger) => {
          const canonical = String(trigger?.dataset?.context || '').trim();
          if (canonical !== '') {
            return { context: canonical, usedLegacyAlias: false };
          }

          const legacy = String(trigger?.dataset?.contextDomain || trigger?.dataset?.context_domain || '').trim();
          return { context: legacy, usedLegacyAlias: legacy !== '' };
        };
  const resolvedContext = contextResolver(el);
  if (resolvedContext.usedLegacyAlias) {
    this.warnCompatibilityOnce(
      'legacy-attr:data-context-domain',
      'Legacy data-context-domain alias is in use; prefer data-context.',
      { element: el }
    );
  }
  const context = resolvedContext.context;

  const canonicalUrl = el?.dataset?.url || '';
  const legacyModalUrl = el?.dataset?.modalUrl || '';
  if (!canonicalUrl && legacyModalUrl && options.allowLegacyModalUrl === true) {
    this.warnCompatibilityOnce(
      'legacy-attr:data-modal-url',
      'Legacy data-modal-url alias is in use; prefer data-url.',
      { element: el }
    );
  }
  const raw = canonicalUrl || legacyModalUrl || el?.getAttribute?.('href') || '';
  const ctx = {
    id: el?.closest?.('tr')?.dataset?.rowId || el?.dataset?.id || '',
    model: el?.dataset?.model || '',
    context,
  };

  let url = this.resolveUrlTemplate(raw, ctx);
  if (ctx.context && !/:context\b/.test(raw)) {
    url += '/' + encodeURIComponent(ctx.context);
  }

  return { raw, ctx, url };
}

// === Replace existing handleAddRowClick with this ===
static handleAddRowClick(event, button) {
  event.preventDefault();

  const request = this.resolveModalTriggerRequest(button, { allowLegacyModalUrl: true });
  const url = request.url;

  const mode = button.dataset.modalMode || 'form';

  this.loadModalContent(url, mode, (responseData) => {
    if (mode === 'form') {
      this.bindModalFormSubmit(button.closest('[data-datatable]'), responseData.modal);
    }
  });
}
// Find the search form tied to a table by data-data-table-name
static findSearchForm(tableName) {
  // Prefer an explicitly matched form
  let form = document.querySelector(`form[data-ajax-submit="true"][data-data-table-name="${tableName}"]`);
  if (form) return form;
  // Fallback: the first AJAX form on the page
  return document.querySelector('form[data-ajax-submit="true"]');
}

static buildParamsFromForm(form) {
  const fd = new FormData(form);
  // Ensure page exists so we can update it on click
  if (!fd.has('page')) fd.set('page', form.querySelector('[name="page"]')?.value || '1');
  return new URLSearchParams(fd);
}

//   static handleAddRowClick(event, button) {
//   event.preventDefault();

//   // Get modal URL & mode from button attributes
//   // const url = button.dataset.modalUrl;

//   // Gather context from DOM
//   const row = button.closest('tr');
//   const ctx = {
//     id: row?.dataset.rowId || button.dataset.id || '',
//     model: button.dataset.model || '',
//     context: button.dataset.context || button.dataset.contextDomain || ''
//   };

//   // Accept either data-modal-url or data-url
//   const raw = button.dataset.modalUrl || button.dataset.url || '';
//   let url = this.resolveUrlTemplate(raw, ctx);

//   // If the template didn’t include :context but we have one, append it
//   if (ctx.context && !/:context\b/.test(raw)) {
//     url += '/' + encodeURIComponent(ctx.context);
//   }

//   const mode = button.dataset.modalMode || 'form';

//   // Launch modal loader (reuse existing modal code)
//   this.loadModalContent(url, mode, (responseData) => {
//     if (mode === 'form') {
//       this.bindModalFormSubmit(button.closest('[data-datatable]'), responseData.modal);
//     }
//   });
// }

static loadModalContent(url, mode, callback) {
  if (this.modalBinding) {
    this.modalBinding.loadModalContent(url, mode, callback);

    return;
  }

  const $modal = $('#dynamicModal');
  const $body = $('#dynamicModalBody');
  const $title = $('#dynamicModalLabel');

  $title.text('Loading...');
  $body.html('<div class="text-center p-4"><div class="spinner-border"></div></div>');
  $modal.modal('show');
  // $.get(url)
    // .done((html) => {
    //   $body.html(html);
    //   this.hydrateSelectedValues($body[0]);
    //   $title.text(mode === 'form' ? 'Add New Row' : 'Details');
    //   callback({ modal: $body.find('form, .modal-content') }); // pass form container
    // })
    // .fail(() => {
    //   $body.html("<div class='alert alert-danger'>Failed to load content.</div>");
    // });
  $.get(url)
    .done((html) => {
      $body.html(html);
      $title.text(mode === 'form' ? 'Add New Row' : 'Details');

      // ✅ Re-hydrate after content is in the DOM
      this.hydrateSelectedValues($body[0]);

      // keep your callback
      callback({ modal: $body.find('form, .modal-content') });
    })
    .fail(() => {
      $body.html("<div class='alert alert-danger'>Failed to load content.</div>");
    });
}

static bindModalFormSubmit(table, modalContent) {
  if (this.modalBinding) {
    this.modalBinding.bindModalFormSubmit(table, modalContent, {
      onSuccess: (targetTable, response) => {
        if (response && response.row) {
          this.prependNewRow(targetTable, response.row);
        }
      },
    });

    return;
  }

  const $form = modalContent.find('form');
  if (!$form.length) return;

  $form.on('submit', (e) => {
    e.preventDefault();
    const formData = $form.serialize();

    $.post($form.attr('action'), formData)
      .done((response) => {
        if (response.success) {
          this.prependNewRow(table, response.row);
          $('#dynamicModal').modal('hide');
          Toastify({ text: 'Saved successfully', className: 'success', duration: 3000 }).showToast();
        } else {
          Toastify({ text: response.message || 'Save failed', className: 'error', duration: 3000 }).showToast();
        }
      })
      .fail(() => {
        Toastify({ text: 'AJAX failed', className: 'error', duration: 3000 }).showToast();
      });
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
  this.processElement(row); // rebind event handlers
}

// static setupAjaxFormSubmitListener() {
//   document.body.addEventListener('submit', async (e) => {
//     const form = e.target.closest('form[data-ajax-submit="true"]');
//     if (!form) return; // not our target form

//     e.preventDefault();

//     const url = form.action;
//     const method = form.method || 'POST';

//     // Build form data
//     const formData = new FormData(form);

//     // Append CSRF token
//     const csrfToken = document.querySelector('meta[name="csrfToken"]')?.content;
//     if (csrfToken) {
//       formData.append('_csrfToken', csrfToken);
//     }

//     // Optional: show loading spinner
//     const tableName = form.dataset.dataTableName;
//     const table = document.querySelector(`table[data-data-table-name="${tableName}"]`);
//     if (table) {
//       table.classList.add('loading');
//     }

//     try {
//       // const response = await fetch(url, {
//       //   method: method,
//       //   body: formData
//       // });
//       const response = await fetch(url, {
//         method: method,
//         body: formData,
//         headers: { 'X-Requested-With': 'XMLHttpRequest' },   // ← add this
//         credentials: 'same-origin'                           // ← safe & explicit
//       });


//       if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

//       const html = await response.text();

//       // Parse the new HTML response
//       const parser = new DOMParser();
//       const doc = parser.parseFromString(html, 'text/html');

//       // Update table body
//       const newTableBody = doc.querySelector(`table[data-data-table-name="${tableName}"] tbody`);
//       if (newTableBody && table) {
//         table.querySelector('tbody').replaceWith(newTableBody);
//       }

//       // Update all pagination containers
//       const paginationSelector = form.dataset.paginationContainer;
//       if (paginationSelector) {
//         const newPaginations = doc.querySelectorAll(paginationSelector);
//         const oldPaginations = document.querySelectorAll(paginationSelector);

//         newPaginations.forEach((newEl, index) => {
//           const oldEl = oldPaginations[index];
//           if (oldEl && newEl) {
//             oldEl.innerHTML = newEl.innerHTML;
//             // ⬇️ Re-run binder on the updated container so pagination handlers attach
//             DOMMutationBinder.processElement(oldEl);
//           }
//         });
//       }

//       // Optional: update filter tokens panel
//       const tokenContainerSelector = form.dataset.tokenContainer;
//       if (tokenContainerSelector) {
//         const newTokens = doc.querySelector(tokenContainerSelector);
//         const tokensPanel = document.querySelector(tokenContainerSelector);
//         if (newTokens && tokensPanel) {
//           tokensPanel.innerHTML = newTokens.innerHTML;
//         }
//       }

//     } catch (err) {
//       console.error('AJAX form submit failed:', err);
//       Toastify({
//         text: 'Failed to load results.',
//         className: 'error',
//         duration: 3000
//       }).showToast();
//     } finally {
//       // Remove loading spinner
//       if (table) {
//         table.classList.remove('loading');
//       }
//     }
//   });
// }

static setupAjaxFormSubmitListener() {
  if (this.ajaxFormBinding) {
    this.ajaxFormBinding.attach(document.body);

    return;
  }

  document.body.addEventListener('submit', async (e) => {
    const form = e.target.closest('form[data-ajax-submit="true"]');
    if (!form) return;
    e.preventDefault();

    const tableName = form.dataset.dataTableName;
    const table = document.querySelector(`table[data-data-table-name="${tableName}"]`);

    // Decide where to build params from:
    // - Normal search: build from live form, reset page=1
    // - Pagination-driven submit: build from SNAPSHOT, only update page
    let params;
    if (form.dataset.submissionSource === 'pagination' && LastQuery.has(tableName)) {
      params = new URLSearchParams(LastQuery.get(tableName)); // snapshot
      // page was set by the click handler (see below)
    } else {
      // fresh search => use live form values
      params = DOMMutationBinder.buildParamsFromForm(form);
      params.set('page', '1'); // reset page on new search
    }

    // send as POST like before
    const url = form.action;
    const body = new FormData();
    for (const [k, v] of params.entries()) body.append(k, v);

    const csrfToken = DOMMutationBinder.csrfTokenProvider
      ? DOMMutationBinder.csrfTokenProvider.getToken()
      : document.querySelector('meta[name="csrfToken"]')?.content;
    if (csrfToken) {
      body.append('_csrfToken', csrfToken);
    }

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

      // replace tbody
      const newBody = doc.querySelector(`table[data-data-table-name="${tableName}"] tbody`);
      if (newBody && table) table.querySelector('tbody').replaceWith(newBody);

      // replace paginations and rebind handlers
      const sel = form.dataset.paginationContainer;
      if (sel) {
        const newEls = doc.querySelectorAll(sel);
        const oldEls = document.querySelectorAll(sel);
        newEls.forEach((fresh, i) => {
          const old = oldEls[i];
          if (!old) return;
          old.innerHTML = fresh.innerHTML;
          DOMMutationBinder.processElement(old); // rebind page-link handler
        });
      }

      // ✅ persist the committed params used for THIS result set
      LastQuery.set(tableName, new URLSearchParams(params));

    } catch (err) {
      console.error('AJAX form submit failed:', err);
      Toastify({ text: 'Failed to load results.', className: 'error', duration: 3000 }).showToast();
    } finally {
      table?.classList.remove('loading');
      delete form.dataset.submissionSource; // clear source flag
    }
  });
}

static setupRowActionListener() {
  document.addEventListener('lemon:rowAction', async (e) => {
    const { action, rowId, url, row } = e.detail;

    if (!action || !rowId || !url || !row) {
      console.error('Row action missing parameters', e.detail);
      return;
    }

    if (action === 'delete') {
      const confirmationMessage = DOMMutationBinder.resolveRowDeleteConfirmationMessage({
        rowId,
        url,
        row,
        detail: e.detail,
      });

      if (!confirm(confirmationMessage)) {
        return;
      }

      const csrfToken = DOMMutationBinder.csrfTokenProvider
        ? DOMMutationBinder.csrfTokenProvider.getToken()
        : document.querySelector('meta[name="csrfToken"]')?.content;

      try {
        const response = await fetch(url, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken
          }
        });

        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

        const data = await response.json();
        const thisrow = document.querySelector(`tr[data-row-id="${rowId}"]`);

        if (data.success) {
          if(thisrow) {
            thisrow.remove();
          }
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

static resolveRowDeleteConfirmationMessage(context = {}) {
  if (window.RowActionMessageResolver && typeof window.RowActionMessageResolver.resolveDeleteConfirmationMessage === 'function') {
    return window.RowActionMessageResolver.resolveDeleteConfirmationMessage(context);
  }

  return `Are you sure you want to delete lexical entry id#: ${context.rowId ?? ''}?`;
}

  static setupBulkActionListener() {
    document.addEventListener('lemon:bulkAction', async (e) => {
      const { action, ids, url } = e.detail;

      if (!action || !ids || !url) {
        console.error('Bulk action missing parameters', e.detail);
        return;
      }

      if (action === 'delete') {
        if (!confirm(`Are you sure you want to delete ${ids.length} item(s)?`)) {
          return;
        }

        const csrfToken = DOMMutationBinder.csrfTokenProvider
          ? DOMMutationBinder.csrfTokenProvider.getToken()
          : document.querySelector('meta[name="csrfToken"]')?.content;

        try {
          const response = await fetch(url, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-Token': csrfToken,
            },
            body: JSON.stringify({ ids }),
          });

          if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
          }

          const data = await response.json();

          // Successful deletes: remove rows from DOM
          if (Array.isArray(data.success)) {
            data.success.forEach(id => {
              const row = document.querySelector(`[data-row-id="${id}"]`);
              if (row) row.remove();
            });
          }

          // Failed deletes: gray out rows and disable checkboxes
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

          // Summary reporting
          const successCount = data.success?.length || 0;
          const failedCount = data.failed?.length || 0;
          alert(`Deleted: ${successCount} item(s)\nFailed: ${failedCount} item(s)`);

          // Optional callback hook for further handling (if defined)
          if (typeof window.onBulkDeleteComplete === 'function') {
            window.onBulkDeleteComplete(data.success, data.failed);
          }

          // Toggle bulk panel visibility after update
          const table = document.querySelector('[data-datatable][data-dt-instance]');
          if (table) {
            const anyChecked = table.querySelectorAll('.row-selector:checked').length > 0;
            const panel = table.closest('.table-container')?.querySelector('.bulk-actions-panel');
            if (panel) panel.style.display = anyChecked ? 'flex' : 'none';
          }

        } catch (error) {
          console.error('Bulk delete failed', error);
          alert('Failed to perform bulk delete.');
        }
      }

      // Add more bulk actions here if needed
    });
  }

  static setupDependentSelects() {
    if (this.dependentFieldBinding) {
      this.dependentFieldBinding.attach(document);
    }
  }

  static hydrateSelectedValues(root = document) {
    // If a <select> had a data-selected but options arrived later, re-apply
    root.querySelectorAll('select[data-selected]').forEach(sel => {
      const selected = sel.getAttribute('data-selected');
      if (!selected) return;
      const opt = sel.querySelector(`option[value="${CSS.escape(selected)}"]`);
      if (opt) opt.selected = true;
    });
  }

  // In your init() method (or wherever you bootstrap):
  // static init() {
  //   DOMMutationBinder.setupModalTriggers();
  //   DOMMutationBinder.setupAjaxFormSubmitListener();
  //   DOMMutationBinder.setupDependentSelects();         // 👈 add this
  //   DOMMutationBinder.hydrateSelectedValues(document); // 👈 add this
  // }

  // And after modal content loads, make sure you re-hydrate (inside loadModalContent success):
  // after $body.html(html);

  /* Core Observation System */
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

  /* Element Processing */
  static processElement(el) {
    if (this.componentRegistry) {
      this.componentRegistry.scan(el);
      if (this.dependentFieldBinding) {
        this.dependentFieldBinding.scan(el);
      }

      return;
    }

    if (this.dependentFieldBinding) {
      this.dependentFieldBinding.scan(el);
    }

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
  /* Feature Implementations */
  /* ==================== */

  // 1. DataTable System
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
        const url = btn.dataset.url;
        const rowId = btn.closest('tr').dataset.rowId;

        if (btn.dataset.confirm && !confirm(btn.dataset.confirm)) return;

        this.handleAction(action, rowId);
      });
    }

    handleAction(action, url, rowId) {
      const event = new CustomEvent(`datatable:${action}`, {
        detail: { rowId },
        bubbles: true
      });
      this.table.dispatchEvent(event);
    }

    dispatchEvent(type, detail) {
      this.table.dispatchEvent(new CustomEvent(`datatable:${type}`, {
        detail,
        bubbles: true
      }));
    }

    // Add these methods:
    getSelectedIds() {
      return Array.from(this.table.querySelectorAll('.row-selector:checked'))
                 .map(el => el.value);
    }

    initFilters() {
      // Implement your filter logic
    }

    refresh() {
      // Add refresh logic
    }
  };

  // 2. Bulk Actions System
  static setupBulkActions(table) {
    // Select All checkbox
    console.log('Setting up bulk actions for:', table);
console.log('Select All exists:', !!table.querySelector('.select-all'));
console.log('Panel:', table.closest('.table-container')?.querySelector('.bulk-actions-panel'));

    const selectAll = table.querySelector('.select-all');
    if (selectAll) {
      selectAll.addEventListener('change', (e) => {
        table.querySelectorAll('.row-selector').forEach(checkbox => {
          checkbox.checked = e.target.checked;
        });
        this.toggleBulkPanel(table);
      });
    }

    // Individual row checkboxes
    table.addEventListener('change', (e) => {
      if (e.target.classList.contains('row-selector')) {
        this.toggleBulkPanel(table);
      }
    });

    // Bulk action buttons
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

          console.group('🔥 Bulk Action Triggered');
          console.log('Action:', action);
          console.log('URL:', url);
          console.log('Selected IDs:', selectedIds);
          console.groupEnd();

          if (selectedIds.length === 0) {
            alert('Please select at least one item');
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

  // static handleBulkAction(action, ids, url) {
  // const csrfToken = document.querySelector('meta[name="csrfToken"]')?.content;
  //   const event = new CustomEvent('lemon:bulkAction', {
  //     detail: { action, ids, url }
  //   });
  //   document.dispatchEvent(event);
  // }
static handleBulkAction(action, ids, url) {
  console.log('🔥 Handling bulk action', { action, ids, url });

  const csrfToken = document.querySelector('meta[name="csrfToken"]')?.content;

  const event = new CustomEvent('lemon:bulkAction', {
    detail: { action, ids, url },
    bubbles: true
  });

  document.dispatchEvent(event);
}

    // Modals
    // static handleModalTrigger(e, trigger) {
    //   e.preventDefault();
    //   if(  trigger.hasAttribute('data-context-domain') )
    //   {
    //     const url = trigger.dataset.url + '/' + trigger.dataset.contextDomain;
    //   }
    //   else
    //   {
    //     const url = trigger.dataset.url;
    //   }
    //   const mode = trigger.dataset.mode || 'form';

    //   // ... your existing modal-loader.js logic ...
    //   $(document).on("click", ".modal-trigger", function (e) {
    //       e.preventDefault();

    //       const $button = $(this);
    //       const url = $button.data("url");
    //       const mode = $button.data("mode") || 'form';

    //       const $modal = $("#dynamicModal");
    //       const $body = $("#dynamicModalBody");
    //       const $title = $("#dynamicModalLabel");

    //       $title.text("Loading...");
    //       $body.html('<div class="text-center p-4"><div class="spinner-border"></div></div>');
    //       $modal.modal("show");

    //       $.get(url, function (html) {
    //         $body.html(html);

    //         if (mode === "filebrowser") {
    //           if (typeof initFileBrowserScripts === "function") {
    //             initFileBrowserScripts();
    //           }
    //         } else if (mode === "form") {
    //           $("#modalForm").on("submit", function (e) {
    //             e.preventDefault();
    //             const $form = $(this);
    //             $.post($form.attr("action"), $form.serialize())
    //               .done(function () {
    //                 Toastify({ text: "Saved!", className: "success", duration: 3000 }).showToast();
    //                 $modal.modal("hide");
    //               })
    //               .fail(function () {
    //                 Toastify({ text: "Error saving form", className: "error", duration: 3000 }).showToast();
    //               });
    //           });
    //         }
    //       }).fail(function () {
    //         $body.html("<div class='alert alert-danger'>Failed to load modal content.</div>");
    //       });
    //     });

    // }
  static handleModalTrigger(e, trigger) {
    if (this.modalBinding) {
      this.modalBinding.handleModalTrigger(e, trigger, {
        onFormLoaded: (responseData) => {
          this.bindModalFormSubmit(trigger.closest('[data-datatable]'), responseData.modal);
        },
      });

      return;
    }

    e.preventDefault();

    const request = this.resolveModalTriggerRequest(trigger, { allowLegacyModalUrl: true });
    const url = request.url;

    const mode = trigger.dataset.mode || 'form';

    this.loadModalContent(url, mode, (responseData) => {
      if (mode === 'form') {
        this.bindModalFormSubmit(trigger.closest('[data-datatable]'), responseData.modal);
      }
    });
  }
    static handleFileBrowserLaunch(e, button) {
      e.preventDefault();
      const target = button.dataset.target || '#fileBrowserModal';
      // ... your existing modal-launcher.js logic ...
          // 🍋 Universal Modal Launcher
            $(document).ready(function() {
              $(document).on('click', '.launch-filebrowser', function (e) {
                e.preventDefault();
                const target = $(this).data('target') || '#fileBrowserModal';
                const modalElement = document.querySelector(target);

                if (modalElement && modalElement.classList.contains('modal')) {
                  const modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
                  modalInstance.show();
                } else {
                  console.error('⚠️ Modal target not found or invalid:', target);
                }
              });
            });

        }
      // Assets
      static handleAssetAttach(e, button) {
        e.preventDefault();
        const assetId = button.dataset.assetId;
        // ... your existing asset-attach.js logic ...
        $(document).on('click', '.attach-asset-button', function (e) {
        e.preventDefault();

        const $btn = $(this);
        const assetId = $btn.data('asset-id');
        const model = $btn.data('attach-model');
        const foreignKey = $btn.data('attach-foreign-key');
        const csrfToken = $('meta[name="csrfToken"]').attr('content');
        const table = $btn.data('attach-table') || 'Attachments';

        if (!assetId || !model || !foreignKey) {
            console.error('Missing parameters for attachment.');
            showErrorToast?.('Missing parameters');
            return;
        }

        $.ajax({
            url: `/attach/record/${table}`,
            type: 'POST',
            headers: {
                'X-CSRF-Token': csrfToken
            },
            data: {
                model: model,
                foreign_key: foreignKey,
                asset_id: assetId
            },
            success: function (res) {
                showSuccessToast?.('Asset attached!');
            },
            error: function (xhr) {
                console.error('Attach failed', xhr.responseText);
                showErrorToast?.('Attachment failed');
            }
        });
    });

  }

  static handleAssetDetach(e, button) {
    e.preventDefault();
    if (confirm('Are you sure?')) {
      // ... your existing asset-detach.js logic ...
        $(document).ready(function() {
          $(document).on('click', '.detach-button', function (e) {
            e.preventDefault();
            const csrfToken = $('meta[name="csrfToken"]').attr('content');
            const button = $(this);
            const attachmentId = button.data('attachment-id');
            const joinTable = button.data('join-table-name') || 'Attachments';

            if (!attachmentId) {
              console.error('Missing attachment ID!');
              return;
            }

            if (confirm('Are you sure you want to detach this media?')) {
              $.ajax({
                url: `/detach/record/${joinTable}/${attachmentId}`,
                type: 'POST',
                headers: { 'X-CSRF-Token': csrfToken },
                success: function(response) {
                  button.closest('.col').fadeOut(300, function() { $(this).remove(); });
                  showSuccessToast();
                },
                error: function(xhr) {
                  showErrorToast();
                }
              });
            }
          });
        });

    }
  }

  // Utilities
  static setupModalUtilities() {
    // ... your modal-utils.js logic ...
      // 🍋 Modal Focus Sanity Patch
      (function () {
          function defocusModalBeforeHide(modalEl) {
              const active = document.activeElement;
              if (modalEl && modalEl.contains(active)) {
                  active.blur(); // remove focus from inside the modal
              }
          }

          // jQuery-powered patch (Bootstrap 5.x)
          if (window.jQuery) {
              $(document).on('hide.bs.modal', '.modal', function () {
                  defocusModalBeforeHide(this);
              });
          } else {
              // Vanilla JS fallback if jQuery is not loaded
              document.querySelectorAll('.modal').forEach(modal => {
                  modal.addEventListener('hide.bs.modal', function () {
                      defocusModalBeforeHide(modal);
                  });
              });
          }
      })();
  }

  /* Document Scanning */
  static scanDocument() {
    if (this.componentRegistry) {
      this.componentRegistry.scan(document);

      return;
    }

    const selectors = Object.keys(this.handlers).join(',');
    document.querySelectorAll(selectors).forEach(el => {
      if (!el.dataset.binderAttached) this.matchElement(el);
    });
  }

  static async handleStenAjaxFormSubmit(form) {
    if (this.ajaxFormBinding) {
      return this.ajaxFormBinding.handleStenAjaxFormSubmit(form);
    }

    return null;
  }

  static resolveAllowedTargets(form) {
    if (this.ajaxFormBinding) {
      return this.ajaxFormBinding.resolveAllowedTargets(form);
    }

    return [];
  }
}

// Prevent double initialization
// if (window.DOMMutationBinderInitialized) return;
// window.DOMMutationBinderInitialized = true;
// Initialize on DOM ready
// document.addEventListener('DOMContentLoaded', () => DOMMutationBinder.init());
document.addEventListener('DOMContentLoaded', () => {
  DOMMutationBinder.init();
  DOMMutationBinder.scanDocument(); // Safety net
});
