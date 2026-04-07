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
