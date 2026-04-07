// 🍋 Modal Focus Sanity Patch
(function () {
    function defocusModalBeforeHide(modalEl) {
        const active = document.activeElement;
        if (modalEl && modalEl.contains(active)) {
            active.blur(); // remove focus from inside the modal
        }
    }

    // jQuery-powered patch (Bootstrap 5.x)
    if (window.jQuery) {
        $(document).on('hide.bs.modal', '.modal', function () {
            defocusModalBeforeHide(this);
        });
    } else {
        // Vanilla JS fallback if jQuery is not loaded
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('hide.bs.modal', function () {
                defocusModalBeforeHide(modal);
            });
        });
    }
})();