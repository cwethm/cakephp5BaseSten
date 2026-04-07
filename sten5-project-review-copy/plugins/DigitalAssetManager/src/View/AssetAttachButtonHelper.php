<?php
// plugins/DigitalAssetManager/src/View/Helper/AssetAttachButtonHelper.php

declare(strict_types=1);

namespace DigitalAssetManager\View\Helper;

use Cake\View\Helper;
use Cake\View\StringTemplateTrait;

/**
 * 🍋 AssetAttachButtonHelper
 * Render a dynamic Attach Asset button that triggers a modal file selector
 */
class AssetAttachButtonHelper extends Helper
{
    use StringTemplateTrait;

    protected array $_defaultConfig = [];

    public function renderAttachButton(array $options = []): string
    {
        $defaults = [
            'entityId' => null,
            'model' => null,
            'buttonClass' => 'btn btn-sm btn-success attach-button',
            'iconClass' => 'bi bi-paperclip',
            'label' => 'Attach Media',
            'modalTarget' => '#assetAttachModal',
        ];

        $opts = array_merge($defaults, $options);

        if (empty($opts['entityId']) || empty($opts['model'])) {
            return '<!-- Missing entityId or model -->';
        }

        return sprintf(
            '<button type="button" class="%s" ' .
            'data-entity-id="%s" data-model="%s" data-bs-toggle="modal" data-bs-target="%s">' .
            '<i class="%s"></i> %s</button>',
            h($opts['buttonClass']),
            h($opts['entityId']),
            h($opts['model']),
            h($opts['modalTarget']),
            h($opts['iconClass']),
            h($opts['label'])
        );
    }
}
