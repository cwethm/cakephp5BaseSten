<?php
/**
 * @var \App\View\AppView $this
 * @var list<\Cake\Datasource\EntityInterface> $assetTypes
 */
$this->assign('title', __('Media Explorer'));
?>
<div class="container py-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3 class="mb-0"><?= __('Media Explorer') ?></h3>
        <a class="btn btn-outline-secondary btn-sm" href="/digital-asset-manager/metadata/template-builder"><?= __('Template Builder') ?></a>
    </div>
    <p class="text-muted mb-3">
        <?= __('Search and inspect assets with list/grid views, attachment-status filtering, and a details panel.') ?>
    </p>

    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" for="dam-explorer-query"><?= __('Search') ?></label>
                    <input id="dam-explorer-query" class="form-control" type="search" placeholder="<?= h(__('Name, description, metadata...')) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="dam-explorer-type"><?= __('Type') ?></label>
                    <select id="dam-explorer-type" class="form-select">
                        <option value=""><?= __('All types') ?></option>
                        <?php foreach ($assetTypes as $assetType): ?>
                            <option value="<?= (int)$assetType->get('id') ?>"><?= h((string)$assetType->get('name')) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="dam-explorer-attached"><?= __('Attachment status') ?></label>
                    <select id="dam-explorer-attached" class="form-select">
                        <option value="any"><?= __('Any') ?></option>
                        <option value="attached"><?= __('Attached') ?></option>
                        <option value="unattached"><?= __('Unattached') ?></option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="dam-explorer-sort"><?= __('Sort') ?></label>
                    <select id="dam-explorer-sort" class="form-select">
                        <option value="modified_desc"><?= __('Recently changed') ?></option>
                        <option value="created_desc"><?= __('Recently uploaded') ?></option>
                        <option value="name_asc"><?= __('Name A–Z') ?></option>
                        <option value="name_desc"><?= __('Name Z–A') ?></option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button id="dam-explorer-search" class="btn btn-primary w-100" type="button"><?= __('Search') ?></button>
                </div>
            </div>
            <div class="row g-2 align-items-end mt-1">
                <div class="col-md-2">
                    <label class="form-label" for="dam-explorer-owner"><?= __('Owner ID') ?></label>
                    <input id="dam-explorer-owner" class="form-control" type="number" min="1" step="1" placeholder="<?= h(__('Any')) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="dam-explorer-extension"><?= __('Extension') ?></label>
                    <input id="dam-explorer-extension" class="form-control" type="text" placeholder="mp3">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="dam-explorer-mime"><?= __('MIME contains') ?></label>
                    <input id="dam-explorer-mime" class="form-control" type="text" placeholder="audio/">
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="dam-explorer-created-from"><?= __('Created from') ?></label>
                    <input id="dam-explorer-created-from" class="form-control" type="date">
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="dam-explorer-created-to"><?= __('Created to') ?></label>
                    <input id="dam-explorer-created-to" class="form-control" type="date">
                </div>
            </div>
            <div class="d-flex gap-2 mt-3">
                <button id="dam-explorer-view-list" class="btn btn-outline-secondary btn-sm" type="button" aria-pressed="true"><?= __('List') ?></button>
                <button id="dam-explorer-view-grid" class="btn btn-outline-secondary btn-sm" type="button" aria-pressed="false"><?= __('Grid') ?></button>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div id="dam-explorer-feedback" class="alert alert-warning d-none" role="status" aria-live="polite"></div>
            <div id="dam-explorer-results" class="list-group" role="listbox" aria-label="<?= h(__('Asset search results')) ?>"></div>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <button id="dam-explorer-prev" class="btn btn-outline-secondary btn-sm" type="button"><?= __('Previous') ?></button>
                <small id="dam-explorer-pagination" class="text-muted"></small>
                <button id="dam-explorer-next" class="btn btn-outline-secondary btn-sm" type="button"><?= __('Next') ?></button>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><?= __('Details') ?></div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-4"><?= __('Name') ?></dt>
                        <dd class="col-8" id="dam-explorer-detail-name">—</dd>
                        <dt class="col-4"><?= __('Type') ?></dt>
                        <dd class="col-8" id="dam-explorer-detail-type">—</dd>
                        <dt class="col-4"><?= __('Asset ID') ?></dt>
                        <dd class="col-8" id="dam-explorer-detail-id">—</dd>
                        <dt class="col-4"><?= __('Owner') ?></dt>
                        <dd class="col-8" id="dam-explorer-detail-owner">—</dd>
                        <dt class="col-4"><?= __('Links') ?></dt>
                        <dd class="col-8">
                            <a id="dam-explorer-detail-download" href="#" class="d-none"><?= __('Download original') ?></a>
                            <a id="dam-explorer-detail-preview" href="#" class="d-none d-block"><?= __('Open preview') ?></a>
                        </dd>
                        <dt class="col-4"><?= __('Description') ?></dt>
                        <dd class="col-8" id="dam-explorer-detail-description">—</dd>
                        <dt class="col-4"><?= __('Attachments') ?></dt>
                        <dd class="col-8" id="dam-explorer-detail-attachments">—</dd>
                        <dt class="col-4"><?= __('Audio') ?></dt>
                        <dd class="col-8">
                            <audio id="dam-explorer-detail-audio" controls preload="none" class="w-100 d-none"></audio>
                            <span id="dam-explorer-detail-audio-none">—</span>
                        </dd>
                        <dt class="col-4"><?= __('Where used') ?></dt>
                        <dd class="col-8">
                            <ul id="dam-explorer-detail-usage" class="mb-0 ps-3">
                                <li>—</li>
                            </ul>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    #dam-explorer-results.dam-grid-mode {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 0.5rem;
    }

    #dam-explorer-results.dam-grid-mode .list-group-item {
        border-radius: 0.375rem;
        border: 1px solid rgba(0, 0, 0, 0.125);
    }
</style>

<script>
(() => {
    const state = {
        q: '',
        assetTypeId: '',
        ownerId: '',
        extension: '',
        mimeType: '',
        createdFrom: '',
        createdTo: '',
        attached: 'any',
        sort: 'modified_desc',
        page: 1,
        limit: 25,
        view: 'list',
        selectedAssetId: null
    };

    const queryEl = document.getElementById('dam-explorer-query');
    const typeEl = document.getElementById('dam-explorer-type');
    const ownerEl = document.getElementById('dam-explorer-owner');
    const extensionEl = document.getElementById('dam-explorer-extension');
    const mimeEl = document.getElementById('dam-explorer-mime');
    const createdFromEl = document.getElementById('dam-explorer-created-from');
    const createdToEl = document.getElementById('dam-explorer-created-to');
    const attachedEl = document.getElementById('dam-explorer-attached');
    const sortEl = document.getElementById('dam-explorer-sort');
    const resultsEl = document.getElementById('dam-explorer-results');
    const feedbackEl = document.getElementById('dam-explorer-feedback');
    const paginationEl = document.getElementById('dam-explorer-pagination');
    const prevEl = document.getElementById('dam-explorer-prev');
    const nextEl = document.getElementById('dam-explorer-next');
    const listViewEl = document.getElementById('dam-explorer-view-list');
    const gridViewEl = document.getElementById('dam-explorer-view-grid');

    let rows = [];
    let pagination = { total: 0, page: 1, total_pages: 0, has_previous: false, has_next: false };

    const detailName = document.getElementById('dam-explorer-detail-name');
    const detailType = document.getElementById('dam-explorer-detail-type');
    const detailId = document.getElementById('dam-explorer-detail-id');
    const detailOwner = document.getElementById('dam-explorer-detail-owner');
    const detailDescription = document.getElementById('dam-explorer-detail-description');
    const detailAttachments = document.getElementById('dam-explorer-detail-attachments');
    const detailDownload = document.getElementById('dam-explorer-detail-download');
    const detailPreview = document.getElementById('dam-explorer-detail-preview');
    const detailAudio = document.getElementById('dam-explorer-detail-audio');
    const detailAudioNone = document.getElementById('dam-explorer-detail-audio-none');
    const detailUsage = document.getElementById('dam-explorer-detail-usage');

    let usageRequestToken = 0;

    const renderUsage = (items) => {
        detailUsage.innerHTML = '';
        if (!Array.isArray(items) || items.length === 0) {
            detailUsage.innerHTML = '<li>Not attached to any records.</li>';
            return;
        }
        for (const item of items) {
            const li = document.createElement('li');
            const roleText = item.type ? (' • ' + item.type) : '';
            li.textContent = String(item.model || 'Unknown') + ' #' + String(item.foreign_key || '0') + roleText;
            detailUsage.appendChild(li);
        }
    };

    const loadUsage = async (assetId) => {
        const requestToken = ++usageRequestToken;
        try {
            const response = await fetch('/digital-asset-manager/assets/' + encodeURIComponent(String(assetId)) + '/usage', {
                credentials: 'same-origin'
            });
            if (!response.ok) {
                throw new Error('Usage lookup failed: ' + response.status);
            }
            const body = await response.json();
            if (requestToken !== usageRequestToken) {
                return;
            }
            renderUsage(Array.isArray(body.usage) ? body.usage : []);
        } catch (_error) {
            if (requestToken !== usageRequestToken) {
                return;
            }
            detailUsage.innerHTML = '<li>Unable to load usage data.</li>';
        }
    };

    const setFeedback = (message) => {
        if (!message) {
            feedbackEl.classList.add('d-none');
            feedbackEl.textContent = '';
            return;
        }
        feedbackEl.classList.remove('d-none');
        feedbackEl.textContent = message;
    };

    const setButtonPressedState = () => {
        const isList = state.view === 'list';
        listViewEl.setAttribute('aria-pressed', isList ? 'true' : 'false');
        gridViewEl.setAttribute('aria-pressed', isList ? 'false' : 'true');
    };

    const setDetails = (row) => {
        if (!row) {
            detailName.textContent = '—';
            detailType.textContent = '—';
            detailId.textContent = '—';
            detailOwner.textContent = '—';
            detailDescription.textContent = '—';
            detailAttachments.textContent = '—';
            detailDownload.classList.add('d-none');
            detailDownload.removeAttribute('href');
            detailPreview.classList.add('d-none');
            detailPreview.removeAttribute('href');
            detailAudio.classList.add('d-none');
            detailAudio.removeAttribute('src');
            detailAudio.load();
            detailAudioNone.classList.remove('d-none');
            detailUsage.innerHTML = '<li>—</li>';
            return;
        }

        detailName.textContent = row.name || ('Asset #' + row.id);
        detailType.textContent = row.asset_type_name || '—';
        detailId.textContent = String(row.id);
        detailOwner.textContent = row.user_id ? String(row.user_id) : '—';
        detailDescription.textContent = row.description || '—';
        detailAttachments.textContent = String(row.attachment_count || 0);

        if (row.download_url) {
            detailDownload.classList.remove('d-none');
            detailDownload.setAttribute('href', row.download_url);
        } else {
            detailDownload.classList.add('d-none');
            detailDownload.removeAttribute('href');
        }

        if (row.preview_url) {
            detailPreview.classList.remove('d-none');
            detailPreview.setAttribute('href', row.preview_url);
        } else {
            detailPreview.classList.add('d-none');
            detailPreview.removeAttribute('href');
        }

        const typeName = String(row.asset_type_name || '').toLowerCase();
        const isAudio = typeName.includes('audio');
        if (isAudio && row.preview_url) {
            detailAudio.classList.remove('d-none');
            detailAudio.setAttribute('src', row.preview_url);
            detailAudioNone.classList.add('d-none');
        } else {
            detailAudio.classList.add('d-none');
            detailAudio.removeAttribute('src');
            detailAudio.load();
            detailAudioNone.classList.remove('d-none');
        }

        loadUsage(row.id);
    };

    const selectAsset = (assetId) => {
        state.selectedAssetId = Number(assetId);
        const selected = rows.find((row) => Number(row.id) === state.selectedAssetId) || null;
        setDetails(selected);

        const options = resultsEl.querySelectorAll('[data-asset-id]');
        for (const option of options) {
            const isSelected = Number(option.getAttribute('data-asset-id')) === state.selectedAssetId;
            option.classList.toggle('active', isSelected);
            option.setAttribute('aria-selected', isSelected ? 'true' : 'false');
        }
    };

    const createResultButton = (row) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = state.view === 'grid'
            ? 'list-group-item list-group-item-action'
            : 'list-group-item list-group-item-action text-start';
        button.setAttribute('role', 'option');
        button.setAttribute('aria-selected', 'false');
        button.setAttribute('data-asset-id', String(row.id));

        const title = document.createElement('div');
        title.className = 'fw-semibold';
        title.textContent = row.name || ('Asset #' + row.id);

        const meta = document.createElement('div');
        meta.className = 'small text-muted';
        const typeText = row.asset_type_name ? row.asset_type_name : '—';
        meta.textContent = 'ID ' + row.id + ' • ' + typeText + ' • ' + (row.attachment_count || 0) + ' attachments';

        button.appendChild(title);
        button.appendChild(meta);

        if (row.description) {
            const description = document.createElement('div');
            description.className = 'small mt-1';
            description.textContent = row.description;
            button.appendChild(description);
        }

        button.addEventListener('click', () => selectAsset(row.id));
        button.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                selectAsset(row.id);
            }
        });

        return button;
    };

    const renderRows = () => {
        resultsEl.innerHTML = '';
        resultsEl.classList.toggle('dam-grid-mode', state.view === 'grid');

        if (!Array.isArray(rows) || rows.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'list-group-item text-muted';
            empty.textContent = 'No assets found for the current filters.';
            resultsEl.appendChild(empty);
            setDetails(null);
            return;
        }

        for (const row of rows) {
            resultsEl.appendChild(createResultButton(row));
        }

        if (state.selectedAssetId !== null) {
            const current = rows.find((row) => Number(row.id) === state.selectedAssetId);
            if (current) {
                selectAsset(current.id);
                return;
            }
        }

        selectAsset(rows[0].id);
    };

    const renderPagination = () => {
        const total = Number(pagination.total || 0);
        const page = Number(pagination.page || 1);
        const totalPages = Number(pagination.total_pages || 0);
        const shownPages = totalPages > 0 ? totalPages : 1;
        paginationEl.textContent = total + ' assets • page ' + page + ' of ' + shownPages;
        prevEl.disabled = !pagination.has_previous;
        nextEl.disabled = !pagination.has_next;
    };

    const buildQuery = () => {
        const params = new URLSearchParams();
        if (state.q) {
            params.set('q', state.q);
        }
        if (state.assetTypeId) {
            params.set('asset_type_id', state.assetTypeId);
        }
        if (state.ownerId) {
            params.set('owner_id', state.ownerId);
        }
        if (state.extension) {
            params.set('extension', state.extension);
        }
        if (state.mimeType) {
            params.set('mime_type', state.mimeType);
        }
        if (state.createdFrom) {
            params.set('created_from', state.createdFrom);
        }
        if (state.createdTo) {
            params.set('created_to', state.createdTo);
        }
        params.set('attached', state.attached);
        params.set('sort', state.sort);
        params.set('page', String(state.page));
        params.set('limit', String(state.limit));

        return params;
    };

    const load = async () => {
        setFeedback('');
        const url = '/digital-asset-manager/assets/explorer-search?' + buildQuery().toString();
        const response = await fetch(url, { credentials: 'same-origin' });
        if (!response.ok) {
            throw new Error('Search failed: ' + response.status);
        }
        const body = await response.json();
        rows = Array.isArray(body.results) ? body.results : [];
        pagination = body.pagination || pagination;
        renderRows();
        renderPagination();
    };

    const submitSearch = () => {
        state.q = queryEl.value.trim();
        state.assetTypeId = typeEl.value;
        state.ownerId = ownerEl.value.trim();
        state.extension = extensionEl.value.trim();
        state.mimeType = mimeEl.value.trim();
        state.createdFrom = createdFromEl.value;
        state.createdTo = createdToEl.value;
        state.attached = attachedEl.value || 'any';
        state.sort = sortEl.value || 'modified_desc';
        state.page = 1;

        load().catch((error) => setFeedback(String(error)));
    };

    document.getElementById('dam-explorer-search').addEventListener('click', submitSearch);
    queryEl.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            submitSearch();
        }
    });

    prevEl.addEventListener('click', () => {
        if (!pagination.has_previous) {
            return;
        }
        state.page = Math.max(1, state.page - 1);
        load().catch((error) => setFeedback(String(error)));
    });
    nextEl.addEventListener('click', () => {
        if (!pagination.has_next) {
            return;
        }
        state.page += 1;
        load().catch((error) => setFeedback(String(error)));
    });

    listViewEl.addEventListener('click', () => {
        state.view = 'list';
        setButtonPressedState();
        renderRows();
    });
    gridViewEl.addEventListener('click', () => {
        state.view = 'grid';
        setButtonPressedState();
        renderRows();
    });

    setButtonPressedState();
    load().catch((error) => setFeedback(String(error)));
})();
</script>
