// 🍋 AssetAttachHandler.js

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

    $.ajax({
      url: '/digital-asset-manager/attachments/attach/' + assetId,
      method: 'POST',
      headers: {
        'X-CSRF-Token': csrfToken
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

        // Optionally close modal after attach
        $('#assetAttachModal').modal('hide');

        // Optionally refresh the attached assets section
        // Example: $('#attached-assets-area').load(location.href + ' #attached-assets-area > *');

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
