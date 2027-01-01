<?php
declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\View\Helper;

class ToastManagerHelper extends Helper
{
    public function renderToast(string $id, string $message, string $type = 'success'): string
    {
        $safeId = h($id);
        $safeMessage = h($message);
        $safeType = h($type);

        return <<<HTML
<div aria-live="polite" aria-atomic="true" class="position-fixed top-0 end-0 p-3" style="z-index: 1055">
    <div id="{$safeId}" class="toast align-items-center text-bg-{$safeType} border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">{$safeMessage}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
HTML;
    }
}
