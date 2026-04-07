$(document).on("click", ".modal-trigger", function (e) {
  e.preventDefault();

  const $button = $(this);
  const url = $button.data("url");
  const mode = $button.data("mode") || 'form';

  const $modal = $("#dynamicModal");
  const $body = $("#dynamicModalBody");
  const $title = $("#dynamicModalLabel");

  $title.text("Loading...");
  $body.html('<div class="text-center p-4"><div class="spinner-border"></div></div>');
  $modal.modal("show");

  $.get(url, function (html) {
    $body.html(html);

    if (mode === "filebrowser") {
      if (typeof initFileBrowserScripts === "function") {
        initFileBrowserScripts();
      }
    } else if (mode === "form") {
      $("#modalForm").on("submit", function (e) {
        e.preventDefault();
        const $form = $(this);
        $.post($form.attr("action"), $form.serialize())
          .done(function () {
            Toastify({ text: "Saved!", className: "success", duration: 3000 }).showToast();
            $modal.modal("hide");
          })
          .fail(function () {
            Toastify({ text: "Error saving form", className: "error", duration: 3000 }).showToast();
          });
      });
    }
  }).fail(function () {
    $body.html("<div class='alert alert-danger'>Failed to load modal content.</div>");
  });
});
