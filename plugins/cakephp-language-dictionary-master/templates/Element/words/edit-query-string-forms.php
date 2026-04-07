<?php
/*
    This template displays and manages Query String Forms for a specific Lexical Entry.
*/
?>
<!-- Bootstrap Card for Query String Forms -->
<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h2 class="card-title mb-0">Query String Forms</h2>
        <button type="button" class="btn btn-primary" onclick="openModal(null, 'Add New Query String Form', '<?= $this->Url->build(['controller' => 'Forms', 'action' => 'addQueryStringForm']) ?>', <?= $lexicalEntry->id ?>, 'queryStringFormsTable')">
            Add New Query String Form
        </button>
        <!-- Bulk Action Dropdown -->
        <div class="dropdown ms-2">
            <button class="btn btn-secondary dropdown-toggle" type="button" id="bulkActionMenu" data-bs-toggle="dropdown" aria-expanded="false">
                Bulk Actions
            </button>
            <ul class="dropdown-menu" aria-labelledby="bulkActionMenu">
                <li><a class="dropdown-item" href="#" onclick="deleteSelectedRows()">Delete Selected</a></li>
                <!-- Add more bulk actions here if needed -->
            </ul>
        </div>
    </div>
    
    <div class="card-body">
        <!-- QueryStringForms Table -->
        <table id="queryStringFormsTable" class="table table-striped">
            <thead>
                <tr>
                    <th><input type="checkbox" id="selectAllCheckbox" onclick="toggleSelectAll(this)"></th> <!-- Select All Checkbox -->
                    <th data-field-name="written_representation" data-field-label="Written Representation" data-field-type="text">Written Representation</th>
                    <th data-field-name="language_id" data-field-label="Language" data-field-type="select">Language</th>
                    <th class="d-none" data-field-name="form_type" data-field-label="Form Type" data-field-type="hidden" data-field-value="query_string_form">Form Type</th>
                    <th class="d-none" data-field-name="lexical_entry_id" data-field-label="Lexical Entry ID" data-field-type="hidden" data-field-value="<?= $lexicalEntry->id ?>">Lexical Entry ID</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="queryStringFormsTableTBody">
                <?php foreach ($queryStringForms as $form): ?>
                <tr id="row-query-strings-<?= $form->id ?>">
                    <td><input type="checkbox" class="row-checkbox" value="<?= $form->id ?>"></td>
                    <td><?= h($form->written_representation) ?></td>
                    <td><?= h($languages[$form->language_id]) ?></td>
                    <td class="d-none"><?= h($form->form_type) ?></td>
                    <td class="d-none"><?= h($form->lexical_entry_id) ?></td>
                    <td><?= h($form->created->format('Y-m-d')) ?></td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Actions
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" onclick='openModal(<?= json_encode($form) ?>, "Edit Query String Form", "<?= $this->Url->build(["controller" => "Forms", "action" => "editQueryStringForm", $form->id]) ?>", <?= $lexicalEntry->id ?>, "queryStringFormsTable")'>Edit</a></li>
                                <li><a class="dropdown-item text-danger" href="#" onclick="deleteForm(<?= $form->id ?>, '<?= $this->Url->build(['controller' => 'Forms', 'action' => 'deleteQueryStringForm', $form->id]) ?>')">Delete</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>


<!-- Placeholder for dynamically generated modals -->
<div id="dynamicModalsContainer"></div>

<script>
    function openModal(formData, title, formActionUrl, lexicalEntryId, modelTable) {
        const modalId = 'dynamicModal' + Math.random().toString(36).substring(7);

        // Check that dynamicModalsContainer exists
        const dynamicModalsContainer = document.getElementById('dynamicModalsContainer');
        if (!dynamicModalsContainer) {
            console.error("Element with ID 'dynamicModalsContainer' not found in the DOM.");
            return;
        }

        const theadRow = document.querySelector('#queryStringFormsTable thead tr');
        let formFields = '';

        // Loop through each <th> in the <thead> row
        if (theadRow) {
            theadRow.querySelectorAll('th').forEach(th => {
                const fieldName = th.getAttribute('data-field-name');
                const fieldLabel = th.getAttribute('data-field-label');
                const fieldType = th.getAttribute('data-field-type');
                const fieldValue = th.getAttribute('data-field-value') || '';

                if (!fieldName) return;

                // Generate form fields
                if (fieldType === 'text') {
                    formFields += `
                        <div class="mb-3">
                            <label for="${fieldName}" class="form-label">${fieldLabel}</label>
                            <input type="text" class="form-control" id="${fieldName}" name="${fieldName}" value="${formData ? formData[fieldName] : ''}" required>
                        </div>`;
                } else if (fieldType === 'select') {
                    let options = `<?php foreach ($languages as $id => $name): ?>
                        <option value="<?= $id ?>" ${formData && formData.language_id == <?= $id ?> ? 'selected' : ''}><?= $name ?></option>
                    <?php endforeach; ?>`;

                    formFields += `
                        <div class="mb-3">
                            <label for="${fieldName}" class="form-label">${fieldLabel}</label>
                            <select class="form-select" id="${fieldName}" name="${fieldName}" required>
                                ${options}
                            </select>
                        </div>`;
                } else if (fieldType === 'hidden') {
                    formFields += `<input type="hidden" id="${fieldName}" name="${fieldName}" value="${fieldValue || (formData ? formData[fieldName] : '')}">`;
                }
            });
        } else {
            console.error("Thead row for 'queryStringFormsTable' not found.");
            return;
        }

        const modalHtml = `
            <div class="modal fade" id="${modalId}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form id="modalForm-${modalId}" method="post">
                            <div class="modal-header">
                                <h5 class="modal-title">${title}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">${formFields}</div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>`;

        dynamicModalsContainer.insertAdjacentHTML('beforeend', modalHtml);
        const modal = new bootstrap.Modal(document.getElementById(modalId), { backdrop: 'static' });
        modal.show();

        document.getElementById(`modalForm-${modalId}`).addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch(formActionUrl, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    modal.hide();
                    const newRow = `
                        <tr id="row-query-strings-${data.form.id}">
                            <td>${data.form.written_representation}</td>
                            <td>${data.form.language_name}</td>
                            <td class="d-none">${data.form.form_type}</td>
                            <td class="d-none">${data.form.lexical_entry_id}</td>
                            <td>${data.form.created}</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Actions</button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#" onclick='openModal(${JSON.stringify(data.form)}, "Edit Query String Form", "${formActionUrl}", ${lexicalEntryId}, "${modelTable}")'>Edit</a></li>
                                        <li><a class="dropdown-item text-danger" href="#" onclick="deleteForm(${data.form.id}, '/Forms/deleteQueryStringForm/${data.form.id}')">Delete</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>`;

                    const tbody = document.getElementById(`${modelTable}TBody`);
                    if (tbody) {
                        const existingRow = document.getElementById(`row-query-strings-${data.form.id}`);
                        if (existingRow) {
                            existingRow.outerHTML = newRow;
                        } else {
                            tbody.insertAdjacentHTML('beforeend', newRow);
                        }
                    } else {
                        console.error(`TBody for modelTable '${modelTable}' not found.`);
                    }
                } else {
                    alert('Error saving Query String Form.');
                }
            })
            .catch(error => console.error('Error:', error));
        });
    }

    // AJAX delete function
    function deleteForm(id, deleteUrl) {
        if (confirm('Are you sure you want to delete this form?')) {
            fetch(deleteUrl, {
                method: 'DELETE',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById(`row-query-strings-${id}`).remove();
                    alert('Deleted successfully.');
                } else {
                    alert('Failed to delete.');
                }
            })
            .catch(error => console.error('Error:', error));
        }
    }
    // Toggle all checkboxes in the table
function toggleSelectAll(selectAllCheckbox) {
    const checkboxes = document.querySelectorAll('.row-checkbox');
    checkboxes.forEach(checkbox => checkbox.checked = selectAllCheckbox.checked);
}

// Bulk delete function
function deleteSelectedRows() {
    const selectedIds = Array.from(document.querySelectorAll('.row-checkbox:checked'))
                             .map(checkbox => checkbox.value);

    if (selectedIds.length === 0) {
        alert("No rows selected.");
        return;
    }

    if (confirm("Are you sure you want to delete the selected rows?")) {
        // Perform AJAX request to delete selected rows
        fetch('<?= $this->Url->build(['controller' => 'Forms', 'action' => 'bulkDeleteQueryStringForms']) ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ ids: selectedIds })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove deleted rows from the DOM
                selectedIds.forEach(id => {
                    const row = document.getElementById(`row-query-strings-${id}`);
                    if (row) row.remove();
                });
                alert("Selected rows deleted successfully.");
            } else {
                alert("Error deleting selected rows.");
            }
        })
        .catch(error => console.error('Error:', error));
    }
}

</script>
