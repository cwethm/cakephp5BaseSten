$(document).ready(function() {
    // Universal Modal Launcher 🍋
    $(document).on('click', '.launch-modal', function(e) {
        e.preventDefault();

        const target = $(this).data('target') || '#fileBrowserModal';
        const remoteUrl = $(this).data('remote') || null;

        if (remoteUrl) {
            // Load remote content into modal body
            $(`${target} .modal-body`).load(remoteUrl, function() {
                $(target).modal('show');
            });
        } else {
            // Just open the modal
            $(target).modal('show');
        }
    });

    // Auto-clear modal content on close
    $(document).on('hidden.bs.modal', '.modal', function() {
        $(this).find('.modal-body').html('');
    });
});
