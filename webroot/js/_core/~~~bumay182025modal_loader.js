// 🍋⚡ Modal AJAX Loader
$(document).ready(function() {
    $(document).on('click', '.open-modal-form', function(e) {
        e.preventDefault();

        var url = $(this).data('remote-url') || '';
        var modalId = $(this).data('target') || '#dynamicModal';

        if (!url) {
            console.error('No data-url attribute found on modal launcher button.');
            return;
        }

        // Optional: Clear old content and show loading spinner
        $(modalId + ' .modal-body').html(
            '<div class="text-center my-4">' +
            '<div class="spinner-border text-primary" role="status">' +
            '<span class="visually-hidden">Loading...</span>' +
            '</div>' +
            '</div>'
        );

        // Show the modal (in case not opened already)
        var modal = bootstrap.Modal.getOrCreateInstance(document.querySelector(modalId));
        modal.show();

        // Fetch the content via AJAX
        $.ajax({
            url: url,
            method: 'GET',
            success: function(response) {
                $(modalId + ' .modal-body').html(response);
            },
            error: function(xhr) {
                $(modalId + ' .modal-body').html(
                    '<div class="alert alert-danger">Failed to load form. Please try again later.</div>'
                );
            }
        });
    });
// unifified modal handler code
    $(document).on("click", ".modal-trigger", function (e) {
      e.preventDefault();

      const url = $(this).data("url");
      const mode = $(this).data("mode"); // filebrowser or form

      const $modal = $("#dynamicModal");
      const $body = $("#dynamicModalBody");
      const $title = $("#dynamicModalLabel");

      $title.text("Loading...");
      $body.html('<div class="text-center p-5"><div class="spinner-border"></div></div>');

      $modal.modal("show");

      $.get(url, function (html) {
        $body.html(html);

        // 🧠 If filebrowser, initialize filtering etc.
        if (mode === "filebrowser") {
          initFileBrowserScripts();
        }

        // 🧠 If form, bind submit handler
        if (mode === "form") {
          bindAjaxModalFormSubmit();
        }
      }).fail(function () {
        $body.html("<div class='alert alert-danger'>Failed to load content.</div>");
      });
    });
});
