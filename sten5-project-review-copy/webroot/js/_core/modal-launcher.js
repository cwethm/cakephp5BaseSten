// 🍋 Universal Modal Launcher
$(document).ready(function() {
  $(document).on('click', '.launch-filebrowser', function (e) {
    e.preventDefault();
    const target = $(this).data('target') || '#fileBrowserModal';
    const modalElement = document.querySelector(target);

    if (modalElement && modalElement.classList.contains('modal')) {
      const modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
      modalInstance.show();
    } else {
      console.error('⚠️ Modal target not found or invalid:', target);
    }
  });
});
