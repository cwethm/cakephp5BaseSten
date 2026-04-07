$(document).ready(function() {
  $(document).on('click', '.detach-button', function (e) {
    e.preventDefault();
    const csrfToken = $('meta[name="csrfToken"]').attr('content');
    const button = $(this);
    const attachmentId = button.data('attachment-id');
    const joinTable = button.data('join-table-name') || 'Attachments';

    if (!attachmentId) {
      console.error('Missing attachment ID!');
      return;
    }

    if (confirm('Are you sure you want to detach this media?')) {
      $.ajax({
        url: `/detach/record/${joinTable}/${attachmentId}`,
        type: 'POST',
        headers: { 'X-CSRF-Token': csrfToken },
        success: function(response) {
          button.closest('.col').fadeOut(300, function() { $(this).remove(); });
          showSuccessToast();
        },
        error: function(xhr) {
          showErrorToast();
        }
      });
    }
  });
});
