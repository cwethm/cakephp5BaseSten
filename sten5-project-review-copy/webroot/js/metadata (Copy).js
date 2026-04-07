$(function() {
    const commonPredicates = [
        "dc:title", "dc:creator", "dc:subject", "dc:description", "dc:publisher",
        "dc:contributor", "dc:date", "dc:type", "dc:format", "dc:identifier",
        "dc:source", "dc:language", "dc:relation", "dc:coverage", "dc:rights"
    ];

    const $predicateInput = $('#new-predicate');
    const $addButton = $('#add-metadata-btn');
    const $metadataTable = $('#metadata-table');
    const $newValueInput = $('#new-value');

    $predicateInput.on('input', function() {
        const inputVal = $(this).val().toLowerCase();
        closeAutocompleteList();

        if (!inputVal) return;

        const $list = $('<div>', { id: 'autocomplete-list', class: 'autocomplete-items' });
        $(this).parent().append($list);

        $.each(commonPredicates, function(_, pred) {
            if (pred.toLowerCase().includes(inputVal)) {
                const $item = $('<div>').html(`<strong>${pred.substr(0, inputVal.length)}</strong>${pred.substr(inputVal.length)}`);
                $item.on('click', function() {
                    $predicateInput.val(pred);
                    closeAutocompleteList();
                });
                $list.append($item);
            }
        });
    });

    $(document).on('click', function() {
        closeAutocompleteList();
    });

    $addButton.on('click', function() {
        const predicate = $predicateInput.val().trim();
        const value = $newValueInput.val().trim();
        const assetId = $metadataTable.data('assetId');

        if (!predicate || !value) {
            showToast('⚠️ Please fill in both fields.', "linear-gradient(to right, #ff5f6d, #ffc371)");
            return;
        }

        addMetadata(assetId, predicate, value);
    });

    $metadataTable.on('click', '.save-meta', function() {
        const metaId = $(this).data('id');
        const newValue = $(this).closest('tr').find('.editable').text().trim();
        saveMetadata(metaId, newValue);
    });

    $metadataTable.on('click', '.delete-meta', function() {
        const metaId = $(this).data('id');
        if (confirm('Are you sure you want to delete this metadata entry?')) {
            deleteMetadata(metaId);
        }
    });

    function closeAutocompleteList() {
        $('#autocomplete-list').remove();
    }

    function showToast(message, background = "linear-gradient(to right, #00b09b, #96c93d)") {
        Toastify({
            text: message,
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: background,
        }).showToast();
    }

    function saveMetadata(metaId, newValue) {
        $.ajax({
            url: `/admin/asset-metadata/update/${metaId}`,
            method: 'POST',
            contentType: 'application/json',
            headers: { 'X-CSRF-Token': $('meta[name="csrfToken"]').attr('content') },
            data: JSON.stringify({ value: newValue }),
            success: function(data) {
                if (data.success) {
                    showToast('✅ Metadata updated!');
                } else {
                    showToast('⚠️ Update failed.', "linear-gradient(to right, #ff5f6d, #ffc371)");
                }
            },
            error: function() {
                showToast('💥 Error occurred.', "linear-gradient(to right, #ff5f6d, #ffc371)");
            }
        });
    }

    function deleteMetadata(metaId) {
        $.ajax({
            url: `/admin/asset-metadata/delete/${metaId}`,
            method: 'POST',
            headers: { 'X-CSRF-Token': $('meta[name="csrfToken"]').attr('content') },
            success: function(data) {
                if (data.success) {
                    $(`tr.metadata-entry[data-id="${metaId}"]`).remove();
                    showToast('🗑️ Metadata deleted!');
                } else {
                    showToast('⚠️ Delete failed.', "linear-gradient(to right, #ff5f6d, #ffc371)");
                }
            },
            error: function() {
                showToast('💥 Error occurred.', "linear-gradient(to right, #ff5f6d, #ffc371)");
            }
        });
    }

    function addMetadata(assetId, predicate, value) {
        $.ajax({
            url: `/admin/asset-metadata/add/${assetId}`,
            method: 'POST',
            contentType: 'application/json',
            headers: { 'X-CSRF-Token': $('meta[name="csrfToken"]').attr('content') },
            data: JSON.stringify({ predicate: predicate, value: value }),
            success: function(data) {
                if (data.success && data.metadata) {
                    const newRow = `
                        <tr class="metadata-entry" data-id="${data.metadata.id}">
                            <td><strong>${data.metadata.predicate}:</strong></td>
                            <td><span class="editable" contenteditable="true">${data.metadata.value}</span></td>
                            <td>
                                <button class="save-meta" data-id="${data.metadata.id}">💾 Save</button>
                                <button class="delete-meta" data-id="${data.metadata.id}">🗑️ Delete</button>
                            </td>
                        </tr>
                    `;
                    $metadataTable.find('tbody').append(newRow);
                    showToast('✅ Metadata added!');
                    $predicateInput.val('');
                    $newValueInput.val('');
                } else {
                    showToast('⚠️ Adding failed.', "linear-gradient(to right, #ff5f6d, #ffc371)");
                }
            },
            error: function() {
                showToast('💥 Error occurred.', "linear-gradient(to right, #ff5f6d, #ffc371)");
            }
        });
    }
});
