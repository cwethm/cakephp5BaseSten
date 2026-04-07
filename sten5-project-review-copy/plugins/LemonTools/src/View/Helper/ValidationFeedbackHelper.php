<?php
declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\View\Helper;

class ValidationFeedbackHelper extends Helper
{
    /**
     * Attach real-time validation listeners
     *
     * @return string
     */
    public function attachClientValidation(): string
    {
        return <<<HTML
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Delegate to any input inside forms
    document.body.addEventListener('input', function(event) {
        const input = event.target;
        if (!input.closest('form')) return;

        if (input.checkValidity()) {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
        } else {
            input.classList.remove('is-valid');
            input.classList.add('is-invalid');
        }
    });

    // Bootstrap5 Tooltip activation for invalid fields
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('input, select, textarea'));
    tooltipTriggerList.forEach(function (input) {
        input.addEventListener('invalid', function () {
            input.setAttribute('title', input.validationMessage);
            new bootstrap.Tooltip(input).show();
        });
    });
});
</script>
HTML;
    }
}
