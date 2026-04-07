// 🍋 Updated AssetAttachHandler.js for full attach flow

$(document).ready(function() {
  const csrfToken = $('meta[name="csrfToken"]').attr('content');

  // Attach asset button click
  $(document).on('click', '.attach-asset-button', function(e) {
    e.preventDefault();

    const button = $(this);
    const assetId = button.data('asset-id');

    if (!assetId) {
      console.error('Missing asset ID on attach button!');
      return;
    }

    // Fetch context: model and foreign_key
    const model = button.data('attach-model') || '';
    const foreignKey = button.data('attach-foreign-key') || '';

    if (!model || !foreignKey) {
      console.error('Missing model or foreign_key for attach!');
      return;
    }

    $.ajax({
      url: '/digital-asset-manager/attachments/attach/' + assetId,
      method: 'POST',
      headers: {
        'X-CSRF-Token': csrfToken
      },
      data: {
        model: model,
        foreign_key: foreignKey
      },
      success: function(response) {
        Toastify({
          text: "Asset attached successfully!",
          duration: 3000,
          close: true,
          gravity: "top",
          position: "right",
          backgroundColor: "#28a745"
        }).showToast();

        $('#assetAttachModal').modal('hide');

        // Optional: reload attached assets section
        // $('#attached-assets-area').load(location.href + ' #attached-assets-area > *');

      },
      error: function(xhr) {
        Toastify({
          text: "Error attaching asset!",
          duration: 3000,
          close: true,
          gravity: "top",
          position: "right",
          backgroundColor: "#dc3545"
        }).showToast();
      }
    });
  });
});
