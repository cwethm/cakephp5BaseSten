// get the csrfToken for tbe ajax
const csrfToken = document.querySelector('meta[name="csrfToken"]').getAttribute('content');
// 🍋 Handle attaching an asset via AJAX
$(document).ready(function() {
  $(document).on('click', '.attach-asset-button', function(e) {
    e.preventDefault();
    
    const button = $(this);
    const assetId = button.data('asset-id');
    const attachModel = button.data('attach-model');
    const attachForeignKey = button.data('attach-foreign-key');

    if (!assetId || !attachModel || !attachForeignKey) {
      console.error('⚠️ Missing data attributes for attaching!');
      return;
    }
    $.ajax({
      url: '/attach/record/' + attachModel,
      method: 'POST',
      headers: {
        'X-CSRF-Token': csrfToken
      },
      data: {
        asset_id: assetId,
        model: attachModel,
        foreign_key: attachForeignKey,
        type: attachType || null
      },
      success: function () {
        showSuccessToast();
      },
      error: function (xhr) {
        showErrorToast();
        console.error('Attach failed', xhr);
      }
    });
  });
});
