<?php
/**
 * @var \App\View\AppView $this
 * @var list<\Cake\Datasource\EntityInterface> $assetTypes
 */
$this->assign('title', __('Metadata Template Builder'));
?>
<div class="container py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0"><?= __('Metadata Template Builder') ?></h3>
        <a class="btn btn-outline-secondary btn-sm" href="/digital-asset-manager/assets/explorer"><?= __('Back to Explorer') ?></a>
    </div>
    <p class="text-muted">
        <?= __('Manage metadata templates, fields, and assignment rules without leaving STEN.') ?>
    </p>

    <div id="dam-template-feedback" class="alert alert-warning d-none" role="status" aria-live="polite"></div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><?= __('Templates') ?></span>
                    <div class="btn-group btn-group-sm">
                        <button id="dam-template-refresh" type="button" class="btn btn-outline-secondary"><?= __('Refresh') ?></button>
                        <button id="dam-template-new" type="button" class="btn btn-primary"><?= __('New') ?></button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="dam-template-list" class="list-group"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header"><?= __('Template') ?></div>
                <div class="card-body">
                    <form id="dam-template-form">
                        <input type="hidden" id="dam-template-id">
                        <div class="row g-2">
                            <div class="col-md-8">
                                <label class="form-label" for="dam-template-name"><?= __('Name') ?></label>
                                <input class="form-control" id="dam-template-name" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label d-block"><?= __('Status') ?></label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="dam-template-active" checked>
                                    <label class="form-check-label" for="dam-template-active"><?= __('Active') ?></label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-2">
                            <label class="form-label" for="dam-template-description"><?= __('Description') ?></label>
                            <textarea class="form-control" id="dam-template-description" rows="2"></textarea>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="mb-0"><?= __('Fields') ?></h5>
                            <button id="dam-template-add-field" type="button" class="btn btn-outline-primary btn-sm"><?= __('Add field') ?></button>
                        </div>
                        <div id="dam-template-fields" class="d-flex flex-column gap-2"></div>

                        <div class="mt-3 d-flex gap-2">
                            <button type="submit" class="btn btn-success"><?= __('Save template') ?></button>
                            <button id="dam-template-reset" type="button" class="btn btn-outline-secondary"><?= __('Reset form') ?></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><?= __('Assignment') ?></div>
                <div class="card-body">
                    <p class="text-muted small"><?= __('Assign the currently selected template by type, group, or specific asset.') ?></p>
                    <form id="dam-template-assignment-form">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label" for="dam-assignment-asset-type"><?= __('Asset type') ?></label>
                                <select id="dam-assignment-asset-type" class="form-select">
                                    <option value=""><?= __('Any') ?></option>
                                    <?php foreach ($assetTypes as $assetType): ?>
                                        <option value="<?= (int)$assetType->get('id') ?>"><?= h((string)$assetType->get('name')) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="dam-assignment-asset-id"><?= __('Asset ID') ?></label>
                                <input id="dam-assignment-asset-id" class="form-control" type="number" min="1" step="1" placeholder="<?= h(__('Optional')) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="dam-assignment-group-id"><?= __('User group ID') ?></label>
                                <input id="dam-assignment-group-id" class="form-control" type="number" min="1" step="1" placeholder="<?= h(__('Optional')) ?>">
                            </div>
                        </div>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="dam-assignment-active" checked>
                            <label class="form-check-label" for="dam-assignment-active"><?= __('Active assignment') ?></label>
                        </div>
                        <button class="btn btn-outline-primary mt-3" type="submit"><?= __('Save assignment') ?></button>
                    </form>

                    <hr>
                    <h6 class="mb-2"><?= __('Existing assignments for selected template') ?></h6>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th><?= __('Scope') ?></th>
                                    <th><?= __('Status') ?></th>
                                    <th><?= __('Updated') ?></th>
                                    <th class="text-end"><?= __('Actions') ?></th>
                                </tr>
                            </thead>
                            <tbody id="dam-template-assignment-list">
                                <tr><td colspan="4" class="text-muted"><?= __('Select a template to view assignments.') ?></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<template id="dam-field-template">
    <div class="card dam-field-row">
        <div class="card-body">
            <input type="hidden" class="dam-field-id">
            <div class="row g-2">
                <div class="col-md-4">
                    <label class="form-label"><?= __('Field name') ?></label>
                    <input class="form-control dam-field-name" placeholder="speaker">
                </div>
                <div class="col-md-4">
                    <label class="form-label"><?= __('Label') ?></label>
                    <input class="form-control dam-field-label" placeholder="<?= h(__('Speaker')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label"><?= __('Type') ?></label>
                    <select class="form-select dam-field-type">
                        <option value="short_text"><?= __('Short text') ?></option>
                        <option value="long_text"><?= __('Long text') ?></option>
                        <option value="number"><?= __('Number') ?></option>
                        <option value="yes_no"><?= __('Yes/No') ?></option>
                        <option value="date"><?= __('Date') ?></option>
                        <option value="partial_date"><?= __('Partial date') ?></option>
                        <option value="single_choice"><?= __('Single choice') ?></option>
                        <option value="multiple_choice"><?= __('Multiple choice') ?></option>
                        <option value="url"><?= __('URL') ?></option>
                        <option value="language"><?= __('Language') ?></option>
                        <option value="contributor"><?= __('Contributor') ?></option>
                        <option value="record_reference"><?= __('Record reference') ?></option>
                    </select>
                </div>
            </div>
            <div class="row g-2 mt-1">
                <div class="col-md-3">
                    <label class="form-label"><?= __('Sort order') ?></label>
                    <input class="form-control dam-field-sort" type="number" min="0" step="1">
                </div>
                <div class="col-md-9">
                    <label class="form-label"><?= __('Help text') ?></label>
                    <input class="form-control dam-field-help" placeholder="<?= h(__('Shown to editors')) ?>">
                </div>
            </div>
            <div class="row g-2 mt-1">
                <div class="col-md-8">
                    <label class="form-label"><?= __('Options (one per line: value|label)') ?></label>
                    <textarea class="form-control dam-field-options" rows="2" placeholder="northern|Northern"></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label d-block"><?= __('Flags') ?></label>
                    <div class="form-check"><input class="form-check-input dam-field-required" type="checkbox"><label class="form-check-label"><?= __('Required') ?></label></div>
                    <div class="form-check"><input class="form-check-input dam-field-repeatable" type="checkbox"><label class="form-check-label"><?= __('Repeatable') ?></label></div>
                    <div class="form-check"><input class="form-check-input dam-field-searchable" type="checkbox" checked><label class="form-check-label"><?= __('Searchable') ?></label></div>
                    <div class="form-check"><input class="form-check-input dam-field-active" type="checkbox" checked><label class="form-check-label"><?= __('Active') ?></label></div>
                </div>
            </div>
            <div class="mt-2 text-end">
                <button type="button" class="btn btn-outline-danger btn-sm dam-remove-field"><?= __('Remove') ?></button>
            </div>
        </div>
    </div>
</template>

<script>
(() => {
    const feedbackEl = document.getElementById('dam-template-feedback');
    const listEl = document.getElementById('dam-template-list');
    const fieldsEl = document.getElementById('dam-template-fields');
    const fieldTemplate = document.getElementById('dam-field-template');
    const formEl = document.getElementById('dam-template-form');
    const assignmentFormEl = document.getElementById('dam-template-assignment-form');

    const templateIdEl = document.getElementById('dam-template-id');
    const templateNameEl = document.getElementById('dam-template-name');
    const templateDescriptionEl = document.getElementById('dam-template-description');
    const templateActiveEl = document.getElementById('dam-template-active');

    const assignmentAssetTypeEl = document.getElementById('dam-assignment-asset-type');
    const assignmentAssetIdEl = document.getElementById('dam-assignment-asset-id');
    const assignmentGroupIdEl = document.getElementById('dam-assignment-group-id');
    const assignmentActiveEl = document.getElementById('dam-assignment-active');
    const assignmentListEl = document.getElementById('dam-template-assignment-list');

    let templates = [];
    let selectedTemplateId = null;
    let assignments = [];

    const setFeedback = (message) => {
        if (!message) {
            feedbackEl.classList.add('d-none');
            feedbackEl.textContent = '';
            return;
        }
        feedbackEl.classList.remove('d-none');
        feedbackEl.textContent = message;
    };

    const csrfToken = () => {
        const meta = document.querySelector('meta[name="csrfToken"]');
        return meta ? meta.getAttribute('content') : '';
    };

    const request = async (url, options = {}) => {
        const headers = Object.assign({}, options.headers || {});
        const token = csrfToken();
        if (token) {
            headers['X-CSRF-Token'] = token;
        }
        const response = await fetch(url, Object.assign({}, options, {
            credentials: 'same-origin',
            headers
        }));
        const body = await response.json().catch(() => ({}));
        if (!response.ok) {
            const message = (body && body.message) ? body.message : ('Request failed: ' + response.status);
            throw new Error(message);
        }
        return body;
    };

    const clearFields = () => {
        fieldsEl.innerHTML = '';
    };

    const parseOptionsText = (text) => {
        const lines = String(text || '').split('\n').map((line) => line.trim()).filter((line) => line !== '');
        return lines.map((line) => {
            const [value, label] = line.split('|');
            const normalizedValue = (value || '').trim();
            const normalizedLabel = (label || normalizedValue).trim();
            return { value: normalizedValue, label: normalizedLabel };
        }).filter((option) => option.value !== '');
    };

    const optionsToText = (options) => {
        if (!Array.isArray(options)) {
            return '';
        }
        return options.map((option) => {
            const value = String(option.value || '');
            const label = String(option.label || '');
            if (label && label !== value) {
                return value + '|' + label;
            }
            return value;
        }).join('\n');
    };

    const addFieldRow = (field = null) => {
        const fragment = fieldTemplate.content.cloneNode(true);
        const row = fragment.querySelector('.dam-field-row');
        const idEl = row.querySelector('.dam-field-id');
        const nameEl = row.querySelector('.dam-field-name');
        const labelEl = row.querySelector('.dam-field-label');
        const typeEl = row.querySelector('.dam-field-type');
        const sortEl = row.querySelector('.dam-field-sort');
        const helpEl = row.querySelector('.dam-field-help');
        const optionsEl = row.querySelector('.dam-field-options');
        const requiredEl = row.querySelector('.dam-field-required');
        const repeatableEl = row.querySelector('.dam-field-repeatable');
        const searchableEl = row.querySelector('.dam-field-searchable');
        const activeEl = row.querySelector('.dam-field-active');

        if (field) {
            idEl.value = field.id ? String(field.id) : '';
            nameEl.value = field.name || '';
            labelEl.value = field.label || '';
            typeEl.value = field.field_type || 'short_text';
            sortEl.value = Number.isInteger(field.sort_order) ? String(field.sort_order) : '';
            helpEl.value = field.help_text || '';
            optionsEl.value = optionsToText(field.options);
            requiredEl.checked = Boolean(field.required);
            repeatableEl.checked = Boolean(field.repeatable);
            searchableEl.checked = Boolean(field.searchable);
            activeEl.checked = Boolean(field.active);
        }

        row.querySelector('.dam-remove-field').addEventListener('click', () => {
            row.remove();
        });

        fieldsEl.appendChild(row);
    };

    const populateTemplateForm = (template) => {
        if (!template) {
            templateIdEl.value = '';
            templateNameEl.value = '';
            templateDescriptionEl.value = '';
            templateActiveEl.checked = true;
            clearFields();
            addFieldRow();
            return;
        }

        templateIdEl.value = template.id ? String(template.id) : '';
        templateNameEl.value = template.name || '';
        templateDescriptionEl.value = template.description || '';
        templateActiveEl.checked = Boolean(template.active);
        clearFields();
        if (Array.isArray(template.fields) && template.fields.length > 0) {
            for (const field of template.fields) {
                addFieldRow(field);
            }
        } else {
            addFieldRow();
        }
    };

    const selectTemplate = (templateId) => {
        selectedTemplateId = Number(templateId) || null;
        const template = templates.find((item) => Number(item.id) === selectedTemplateId) || null;
        populateTemplateForm(template);
        loadAssignments().catch((error) => setFeedback(String(error)));

        for (const button of listEl.querySelectorAll('button[data-template-id]')) {
            const isSelected = Number(button.getAttribute('data-template-id')) === selectedTemplateId;
            button.classList.toggle('active', isSelected);
            button.setAttribute('aria-selected', isSelected ? 'true' : 'false');
        }
    };

    const renderAssignments = () => {
        assignmentListEl.innerHTML = '';
        if (!selectedTemplateId) {
            assignmentListEl.innerHTML = '<tr><td colspan="4" class="text-muted">Select a template to view assignments.</td></tr>';
            return;
        }
        if (!Array.isArray(assignments) || assignments.length === 0) {
            assignmentListEl.innerHTML = '<tr><td colspan="4" class="text-muted">No assignments yet.</td></tr>';
            return;
        }

        for (const assignment of assignments) {
            const row = document.createElement('tr');
            const scope = [];
            if (assignment.asset_type_id) {
                const name = assignment.asset_type_name ? assignment.asset_type_name : ('Type #' + assignment.asset_type_id);
                scope.push('type: ' + name);
            }
            if (assignment.asset_id) {
                scope.push('asset: #' + assignment.asset_id);
            }
            if (assignment.user_group_id) {
                scope.push('group: #' + assignment.user_group_id);
            }

            const scopeCell = document.createElement('td');
            scopeCell.textContent = scope.length > 0 ? scope.join(', ') : '(none)';
            row.appendChild(scopeCell);

            const activeCell = document.createElement('td');
            activeCell.textContent = assignment.active ? 'active' : 'inactive';
            row.appendChild(activeCell);

            const updatedCell = document.createElement('td');
            updatedCell.textContent = assignment.modified || assignment.created || '—';
            row.appendChild(updatedCell);

            const actionCell = document.createElement('td');
            actionCell.className = 'text-end';
            if (assignment.active) {
                const deactivateButton = document.createElement('button');
                deactivateButton.type = 'button';
                deactivateButton.className = 'btn btn-outline-danger btn-sm';
                deactivateButton.textContent = 'Deactivate';
                deactivateButton.addEventListener('click', () => {
                    deactivateAssignment(assignment).catch((error) => setFeedback(String(error)));
                });
                actionCell.appendChild(deactivateButton);
            }
            row.appendChild(actionCell);
            assignmentListEl.appendChild(row);
        }
    };

    const loadAssignments = async () => {
        if (!selectedTemplateId) {
            assignments = [];
            renderAssignments();
            return;
        }
        const body = await request('/digital-asset-manager/metadata/template-assignments?template_id=' + encodeURIComponent(String(selectedTemplateId)));
        assignments = Array.isArray(body.assignments) ? body.assignments : [];
        renderAssignments();
    };

    const deactivateAssignment = async (assignment) => {
        if (!assignment || !assignment.id || !selectedTemplateId) {
            return;
        }
        await request('/digital-asset-manager/metadata/template-assignments/upsert', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                assignment_id: assignment.id,
                metadata_template_id: selectedTemplateId,
                active: false
            })
        });
        setFeedback('Assignment deactivated.');
        await loadAssignments();
    };

    const renderTemplateList = () => {
        listEl.innerHTML = '';
        if (!Array.isArray(templates) || templates.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'text-muted small';
            empty.textContent = 'No templates yet.';
            listEl.appendChild(empty);
            populateTemplateForm(null);
            return;
        }

        for (const template of templates) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'list-group-item list-group-item-action text-start';
            button.setAttribute('data-template-id', String(template.id));
            button.setAttribute('aria-selected', 'false');
            const statusText = template.active ? '' : ' (inactive)';
            button.textContent = (template.name || ('Template #' + template.id)) + statusText;
            button.addEventListener('click', () => selectTemplate(template.id));
            listEl.appendChild(button);
        }

        if (selectedTemplateId !== null) {
            const stillExists = templates.some((template) => Number(template.id) === selectedTemplateId);
            if (stillExists) {
                selectTemplate(selectedTemplateId);
                return;
            }
        }
        selectTemplate(templates[0].id);
    };

    const loadTemplates = async () => {
        const body = await request('/digital-asset-manager/metadata/templates?include_inactive=1');
        templates = Array.isArray(body.templates) ? body.templates : [];
        renderTemplateList();
    };

    const collectTemplatePayload = () => {
        const fields = [];
        const fieldRows = fieldsEl.querySelectorAll('.dam-field-row');
        for (const [index, row] of Array.from(fieldRows).entries()) {
            const fieldName = row.querySelector('.dam-field-name').value.trim();
            const fieldLabel = row.querySelector('.dam-field-label').value.trim();
            if (!fieldName && !fieldLabel) {
                continue;
            }
            const options = parseOptionsText(row.querySelector('.dam-field-options').value);
            fields.push({
                id: row.querySelector('.dam-field-id').value || null,
                name: fieldName,
                label: fieldLabel,
                field_type: row.querySelector('.dam-field-type').value || 'short_text',
                required: row.querySelector('.dam-field-required').checked,
                repeatable: row.querySelector('.dam-field-repeatable').checked,
                searchable: row.querySelector('.dam-field-searchable').checked,
                sort_order: row.querySelector('.dam-field-sort').value || (index + 1),
                help_text: row.querySelector('.dam-field-help').value || '',
                active: row.querySelector('.dam-field-active').checked,
                options: options
            });
        }

        return {
            template_id: templateIdEl.value || null,
            name: templateNameEl.value.trim(),
            description: templateDescriptionEl.value || '',
            active: templateActiveEl.checked,
            fields
        };
    };

    formEl.addEventListener('submit', async (event) => {
        event.preventDefault();
        setFeedback('');

        try {
            const payload = collectTemplatePayload();
            const body = await request('/digital-asset-manager/metadata/templates/upsert', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const savedTemplate = body.template || null;
            selectedTemplateId = savedTemplate && savedTemplate.id ? Number(savedTemplate.id) : null;
            await loadTemplates();
            await loadAssignments();
            setFeedback('Template saved.');
        } catch (error) {
            setFeedback(String(error));
        }
    });

    assignmentFormEl.addEventListener('submit', async (event) => {
        event.preventDefault();
        setFeedback('');

        if (!selectedTemplateId) {
            setFeedback('Select or save a template first.');
            return;
        }

        const payload = {
            metadata_template_id: selectedTemplateId,
            asset_type_id: assignmentAssetTypeEl.value || null,
            asset_id: assignmentAssetIdEl.value || null,
            user_group_id: assignmentGroupIdEl.value || null,
            active: assignmentActiveEl.checked
        };

        try {
            await request('/digital-asset-manager/metadata/template-assignments/upsert', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            await loadAssignments();
            setFeedback('Assignment saved.');
        } catch (error) {
            setFeedback(String(error));
        }
    });

    document.getElementById('dam-template-add-field').addEventListener('click', () => addFieldRow());
    document.getElementById('dam-template-refresh').addEventListener('click', () => {
        loadTemplates().catch((error) => setFeedback(String(error)));
    });
    document.getElementById('dam-template-new').addEventListener('click', () => {
        selectedTemplateId = null;
        populateTemplateForm(null);
        assignments = [];
        renderAssignments();
    });
    document.getElementById('dam-template-reset').addEventListener('click', () => {
        if (!selectedTemplateId) {
            populateTemplateForm(null);
            return;
        }
        const template = templates.find((item) => Number(item.id) === selectedTemplateId) || null;
        populateTemplateForm(template);
    });

    loadTemplates().catch((error) => setFeedback(String(error)));
})();
</script>
