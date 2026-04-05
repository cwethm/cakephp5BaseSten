$(document).ready(function() {

    // Handle adding a new metadata entry
 $(document).on('click', '.ajax-add-row', function(e) {
        e.preventDefault();

        var $form = $(this).closest('form');
        var actionUrl = $form.attr('action');
        var tableId = $form.data('datatable-name');
        var $tableBody = $('#' + tableId + ' tbody');

        // Disable form while processing
        $form.find('input, button, textarea, select').prop('disabled', true);

        // Optional: show loader
        var $loader = $('<div class="loading-spinner">Loading...</div>');
        $form.append($loader);

        $.ajax({
            url: actionUrl,
            method: 'POST',
            data: $form.serialize(), // includes CSRF automatically
            success: function(response) {
                if (response.success && response.metadata) {
                    var metadata = response.metadata;

                    var newRow = `
                        <tr class="metadata-entry" data-id="${metadata.id}">
                            <td><strong>${metadata.predicate}</strong></td>
                            <td><span class="editable" contenteditable="true">${metadata.value}</span></td>
                            <td>
                                ${metadata.delete_form_html}
                            </td>
                        </tr>
                    `;

                    $tableBody.append(newRow);
                    showToast('✅ Metadata added!');
                    $form[0].reset(); // Clear inputs
                } else {
                    showToast('⚠️ Adding failed.', "linear-gradient(to right, #ff5f6d, #ffc371)");
                }
            },
            error: function(xhr, status, error) {
                console.error('💥 AJAX error:', status, error);
                showToast('💥 Error occurred.', "linear-gradient(to right, #ff5f6d, #ffc371)");
            },
            complete: function() {
                $form.find('input, button, textarea, select').prop('disabled', false);
                $loader.remove();
            }
        });
    });

    // Handle saving an edited metadata value
    $(document).on('click', '.save-meta', function(e) {
        e.preventDefault();

        let metaId = $(this).data('id');
        let $row = $(this).closest('tr.metadata-entry');
        let newValue = $row.find('.editable').text().trim();

        $.ajax({
            url: '/admin/asset-metadata/update/' + metaId,
            method: 'POST',
            data: { value: newValue }, // FormHelper csrf field will also be automatically included in page, no need headers
            success: function(response) {
                if (response.success) {
                    showToast('✅ Metadata updated!');
                } else {
                    showToast('⚠️ Update failed.', "linear-gradient(to right, #ff5f6d, #ffc371)");
                }
            },
            error: function() {
                showToast('💥 Error occurred.', "linear-gradient(to right, #ff5f6d, #ffc371)");
            }
        });
    });

$(document).on('submit', '.delete-meta', function (e) {
    e.preventDefault();

    const $form = $(this);

    // Prevent double submission
    if ($form.data('submitting')) {
        return;
    }

    if (!confirm('Are you sure you want to delete this metadata entry?')) {
        return;
    }

    $form.data('submitting', true); // lock
    const actionUrl = $form.attr('action');
    const formData = $form.serialize();

    // Optional: visually disable button
    const $button = $form.find('button[type="submit"]');
    const originalButtonText = $button.html();
    $button.prop('disabled', true).html('⏳ Deleting...');

    $.ajax({
        url: actionUrl,
        method: 'POST',
        data: formData,
        success: function (response) {
            if (response.success) {
                $form.closest('tr').fadeOut(300, function () {
                    $(this).remove();
                });
                showToast('🗑️ Metadata deleted!');
            } else {
                showToast('⚠️ Delete failed.', "linear-gradient(to right, #ff5f6d, #ffc371)");
            }
        },
        error: function () {
            showToast('💥 Error occurred.', "linear-gradient(to right, #ff5f6d, #ffc371)");
        },
        complete: function () {
            // Unlock and restore button
            $form.data('submitting', false);
            $button.prop('disabled', false).html(originalButtonText);
        }
    });
});



    // Show toast notification
    function showToast(message, background = "linear-gradient(to right, #00b09b, #96c93d)") {
        Toastify({
            text: message,
            duration: 3000,
            gravity: "top",
            position: "right",
        }).showToast();
    }
});
