<?php

declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\View\Helper;

/**
 * ToastManagerHelper
 *
 * Renders Bootstrap 5 Toasts easily.
 */
class ToastManagerHelper extends Helper
{
    /**
     * Render a toast block (success or error)
     *
     * @param string $id The ID of the toast div (used by JS)
     * @param string $message The message to display
     * @param string $type Bootstrap contextual class (success, danger, warning, info)
     * @return string
     */
    public function renderToast(string $id, string $message, string $type = 'success'): string
    {
        $escapedMessage = h($message);

        return <<<HTML
<div aria-live="polite" aria-atomic="true" class="position-fixed top-0 end-0 p-3" style="z-index: 1055">
    <div id="{$id}" class="toast align-items-center text-bg-{$type} border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                {$escapedMessage}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
HTML;
    }
}
