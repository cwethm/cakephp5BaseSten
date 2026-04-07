$(document).ready(function() {
    const csrfToken = $('meta[name="csrfToken"]').attr('content');

    $(document).on('click', '.attach-asset-button', function (e) {
        e.preventDefault();

        const button = $(this);
        const assetId = button.data('asset-id');
        const foreignKey = button.data('attach-foreign-key');
        const attachModel = button.data('attach-model') || 'Attachments'; // fallback to Attachments

        if (!assetId || !foreignKey) {
            console.error('Missing attach parameters.');
            return;
        }

        button.prop('disabled', true);
        button.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div>');

        $.ajax({
            url: `/attach/record/${attachModel}`,
            type: 'POST',
            data: {
                foreign_key: foreignKey,
                related_id: assetId
            },
            headers: {
                'X-CSRF-Token': csrfToken
            },
            success: function (response) {
                button.html('Attached!');
                showSuccessToast('Asset attached!');

                setTimeout(function() {
                    $('#fileBrowserModal').modal('hide');
                    reloadAttachedAssets();
                }, 800);
            },
            error: function (xhr) {
                button.html('Attach');
                button.prop('disabled', false);
                showErrorToast('Failed to attach asset.');
            }
        });
    });

    function reloadAttachedAssets() {
        const foreignKey = $('#edit-form').data('entity-id');
        if (!foreignKey) return;

        $.ajax({
            url: `/language-dictionary/lexical-entries/fetch-attached-assets/${foreignKey}`, // Adjust this to match your controller action
            success: function(html) {
                $('#attached-assets-section').html(html);
            }
        });
    }
});
