// Advanced ToastManager JS Helper
// 🍋 Automatically binds success and error toasts

(function() {
    window.ToastManager = {
        showToast: function(toastId) {
            const toastEl = document.getElementById(toastId);
            if (toastEl) {
                const toast = new bootstrap.Toast(toastEl);
                toast.show();
            } else {
                console.warn(`[ToastManager] Toast element #${toastId} not found.`);
            }
        },

        success: function(message = null) {
            if (message) {
                const toastBody = document.querySelector('#successToast .toast-body');
                if (toastBody) toastBody.textContent = message;
            }
            this.showToast('successToast');
        },

        error: function(message = null) {
            if (message) {
                const toastBody = document.querySelector('#errorToast .toast-body');
                if (toastBody) toastBody.textContent = message;
            }
            this.showToast('errorToast');
        }
    };

    // Optional: Attach global shortcuts
    window.showSuccessToast = (msg) => ToastManager.success(msg);
    window.showErrorToast = (msg) => ToastManager.error(msg);
})();
