<?php
// plugins/DigitalAssetManager/templates/element/file_browser_modal.php
?>
<!-- 🍋 File Browser Modal - Bootstrap 5 -->S
<div class="modal fade" id="fileBrowserModal"></div>
<script type="text/javascript">
	$(document).ready(function() {
          $(document).on("click", ".launch-filebrowser", function (e) {
              e.preventDefault();
              var target = $(this).data("target") || "#fileBrowserModal";
              var modalElement = document.querySelector(target);

              if (modalElement && modalElement.classList.contains("modal")) {
                var modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
                modalInstance.show();
              } else {
                console.error("Modal not found or invalid:", target);
              }
            });
        });
</script>