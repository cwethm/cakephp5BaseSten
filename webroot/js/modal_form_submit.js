// 🍋🚀 Modal Form AJAX Submit Handler
$(document).ready(function () {
    $(document).on('submit', '.modal-body form', function (e) {
        e.preventDefault();

        const form = $(this);
        const modalBody = form.closest('.modal-body');
        const submitBtn = form.find('button[type="submit"]');

        const url = form.attr('action');
        const method = form.attr('method') || 'POST';
        const formData = new FormData(this);

        // Disable the submit button and show spinner
        submitBtn.prop('disabled', true).append(' <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

        $.ajax({
            url: url,
            method: method,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.status === 'success') {
                    modalBody.html('<div class="alert alert-success">' + response.message + '</div>');
                    // Optional: Refresh part of the UI
                    if (response.refreshTarget && response.refreshUrl) {
                        $(response.refreshTarget).load(response.refreshUrl);
                    }
                    setTimeout(() => {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('dynamicModal'));
                        modal.hide();
                    }, 1500);
                } else {
                    modalBody.html('<div class="alert alert-warning">' + (response.message || 'Submission failed.') + '</div>');
                }
            },
            error: function (xhr) {
                modalBody.html('<div class="alert alert-danger">An error occurred. Please try again.</div>');
            },
            complete: function () {
                submitBtn.prop('disabled', false).find('.spinner-border').remove();
            }
        });
    });
});
