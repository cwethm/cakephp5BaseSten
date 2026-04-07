<?php

declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\View\Helper;

/**
 * ToastManagerJSHelper
 *
 * Outputs JavaScript snippets for triggering Bootstrap5 Toasts.
 */
class ToastManagerJSHelper extends Helper
{
    /**
     * Render a JS snippet to trigger a toast by its ID
     *
     * @param string $toastId The ID of the toast DOM element
     * @param int $delayMs Optional delay in milliseconds before auto-hiding
     * @return string
     */
    public function triggerToast(string $toastId, int $delayMs = 3000): string
    {
        return <<<JS
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var toastEl = document.getElementById('{$toastId}');
        if (toastEl) {
            var toast = new bootstrap.Toast(toastEl, {
                delay: {$delayMs},
                autohide: true
            });
            toast.show();
        }
    });
</script>
JS;
    }

    /**
     * Render a JS snippet to manually trigger a toast later (returns a function call)
     *
     * @param string $toastId
     * @param int $delayMs
     * @return string
     */
    public function generateManualTrigger(string $toastId, int $delayMs = 3000): string
    {
        return <<<JS
var toastEl = document.getElementById('{$toastId}');
if (toastEl) {
    var toast = new bootstrap.Toast(toastEl, {
        delay: {$delayMs},
        autohide: true
    });
    toast.show();
}
JS;
    }
}
