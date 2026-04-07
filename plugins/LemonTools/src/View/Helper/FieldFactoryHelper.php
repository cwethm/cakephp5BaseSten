<?php
declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\View\Helper;

class FieldFactoryHelper extends Helper
{
    public array $helpers = ['Form']; // <-- Fixed: now public array

    /**
     * Render a "Add Another" button for a nested association
     *
     * @param string $associationName
     * @param array $fieldTemplates
     * @param array $options
     * @return string
     */
    public function addAnotherButton(string $associationName, array $fieldTemplates, array $options = []): string
    {
        $buttonId = 'add-' . strtolower($associationName) . '-button';
        $containerId = 'container-' . strtolower($associationName);

        $defaults = [
            'buttonLabel' => __('Add another {0}', __(ucwords(str_replace('_', ' ', $associationName)))),
            'btnClass' => 'btn btn-sm btn-outline-primary mt-2',
        ];

        $settings = array_merge($defaults, $options);

        // Prepare a data-template attribute with mini-form HTML
        $templateHtml = '<div class="card p-2 mb-2">';
        foreach ($fieldTemplates as $fieldName => $fieldOptions) {
            $templateHtml .= $this->Form->control("{$associationName}.__INDEX__.{$fieldName}", $fieldOptions);
        }
        $templateHtml .= '</div>';

        $escapedTemplate = htmlentities($templateHtml);

        return <<<HTML
<div id="{$containerId}"></div>
<button type="button" class="{$settings['btnClass']}" id="{$buttonId}" data-template="{$escapedTemplate}">
    {$settings['buttonLabel']}
</button>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const button = document.getElementById('{$buttonId}');
    const container = document.getElementById('{$containerId}');
    let index = 0;

    button.addEventListener('click', function() {
        let html = button.getAttribute('data-template').replace(/__INDEX__/g, index);
        container.insertAdjacentHTML('beforeend', html);
        index++;
    });
});
</script>
HTML;
    }
}
