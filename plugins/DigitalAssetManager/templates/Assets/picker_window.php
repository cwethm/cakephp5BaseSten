<?php
/**
 * @var \App\View\AppView $this
 * @var string $requestId
 * @var string $targetOrigin
 * @var bool $allowMultiple
 * @var string $targetModel
 * @var int $targetId
 * @var string $role
 */
$this->assign('title', __('Media Picker'));
?>
<div class="container py-3">
    <h3><?= __('Media Picker') ?></h3>
    <p class="text-muted mb-3">
        <?= __('Target: {0} #{1}', h($targetModel ?: 'unknown'), h((string)$targetId)) ?>
    </p>

    <div class="mb-3 d-flex gap-2">
        <input id="dam-picker-query" class="form-control" type="search" placeholder="<?= h(__('Search filename/title/description')) ?>">
        <button id="dam-picker-search-btn" class="btn btn-primary" type="button"><?= __('Search') ?></button>
    </div>

    <div class="mb-2">
        <small class="text-muted"><?= __('Selected') ?>: <span id="dam-picker-selected-count">0</span></small>
    </div>

    <div id="dam-picker-results" class="list-group mb-3" aria-live="polite"></div>

    <div class="d-flex gap-2">
        <button id="dam-picker-confirm" class="btn btn-success" type="button"><?= __('Use selection') ?></button>
        <button id="dam-picker-cancel" class="btn btn-outline-secondary" type="button"><?= __('Cancel') ?></button>
    </div>

    <div id="dam-picker-fallback" class="alert alert-warning mt-3 d-none"></div>
</div>

<script>
(() => {
    const requestId = <?= json_encode($requestId) ?>;
    const targetOrigin = <?= json_encode($targetOrigin) ?>;
    const allowMultiple = <?= $allowMultiple ? 'true' : 'false' ?>;
    const role = <?= json_encode($role) ?>;
    const isEmbedded = window.self !== window.top;

    const queryEl = document.getElementById('dam-picker-query');
    const resultsEl = document.getElementById('dam-picker-results');
    const selectedCountEl = document.getElementById('dam-picker-selected-count');
    const fallbackEl = document.getElementById('dam-picker-fallback');
    const selectedIds = new Set();

    const updateSelectedCount = () => {
        selectedCountEl.textContent = String(selectedIds.size);
    };

    const renderRows = (rows) => {
        resultsEl.innerHTML = '';
        if (!Array.isArray(rows) || rows.length === 0) {
            resultsEl.innerHTML = '<div class="list-group-item text-muted"><?= h(__('No results')) ?></div>';
            return;
        }

        for (const row of rows) {
            const id = Number(row.id);
            if (!Number.isInteger(id) || id <= 0) {
                continue;
            }

            const item = document.createElement('label');
            item.className = 'list-group-item d-flex gap-2 align-items-start';
            const checkbox = document.createElement('input');
            checkbox.type = allowMultiple ? 'checkbox' : 'radio';
            checkbox.name = 'dam-picker-selection';
            checkbox.value = String(id);
            checkbox.checked = selectedIds.has(id);
            checkbox.addEventListener('change', () => {
                if (!allowMultiple) {
                    selectedIds.clear();
                }
                if (checkbox.checked) {
                    selectedIds.add(id);
                } else {
                    selectedIds.delete(id);
                }
                if (!allowMultiple) {
                    const others = resultsEl.querySelectorAll('input[type=\"radio\"]');
                    for (const other of others) {
                        if (other !== checkbox) {
                            other.checked = false;
                        }
                    }
                }
                updateSelectedCount();
            });

            const text = document.createElement('div');
            text.innerHTML = '<strong>' + (row.name || ('Asset #' + id)) + '</strong>'
                + '<div class=\"small text-muted\">ID: ' + id
                + (role ? (' • role: ' + role) : '')
                + '</div>';

            item.appendChild(checkbox);
            item.appendChild(text);
            resultsEl.appendChild(item);
        }
    };

    const search = async () => {
        const q = queryEl.value.trim();
        const url = '/digital-asset-manager/assets/picker-search?q=' + encodeURIComponent(q) + '&limit=100';
        const res = await fetch(url, { credentials: 'same-origin' });
        if (!res.ok) {
            throw new Error('Search failed: ' + res.status);
        }
        const body = await res.json();
        renderRows(Array.isArray(body.results) ? body.results : []);
    };

    const showFallback = (message) => {
        fallbackEl.classList.remove('d-none');
        fallbackEl.textContent = message;
    };

    const postSelection = (type, assetIds) => {
        const payload = {
            version: 1,
            requestId,
            type,
            assetIds
        };

        if (window.opener && !window.opener.closed) {
            window.opener.postMessage(payload, targetOrigin);
            window.close();
            return;
        }

        if (isEmbedded && window.parent && window.parent !== window) {
            window.parent.postMessage(payload, targetOrigin);
            showFallback('Selection sent to parent window.');
            return;
        }

        showFallback('Unable to reach opener window. Payload: ' + JSON.stringify(payload));
    };

    document.getElementById('dam-picker-search-btn').addEventListener('click', () => {
        search().catch((err) => showFallback(String(err)));
    });

    document.getElementById('dam-picker-confirm').addEventListener('click', () => {
        const ids = Array.from(selectedIds.values());
        postSelection('assets.selected', ids);
    });

    document.getElementById('dam-picker-cancel').addEventListener('click', () => {
        postSelection('assets.cancelled', []);
    });

    queryEl.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            search().catch((err) => showFallback(String(err)));
        }
    });

    search().catch((err) => showFallback(String(err)));
})();
</script>
