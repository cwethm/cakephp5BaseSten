<?php
declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\View\Helper;

class CoverAssetSelectorHelper extends Helper
{
    public array $helpers = ['Html', 'Form', 'DigitalAsset', 'ModalLauncher'];

    public function preview(object $entity): string
    {
        $imageUrl = $this->DigitalAsset->coverImageUrl($entity->cover_image_asset->media_asset->path);
        $soundUrl = $this->DigitalAsset->coverSoundUrl($entity->cover_sound_asset->media_asset->path);

        $preview = '<div class="cover-preview d-flex flex-column gap-2">';

        if ($imageUrl) {
            $preview .= $this->Html->image($imageUrl, ['class' => 'img-fluid rounded', 'alt' => 'Cover image']);
        }

        if ($soundUrl) {
            $preview .= <<<HTML
<button class="btn btn-outline-secondary btn-sm play-sound" data-sound-url="{$soundUrl}">
    <i class="bi bi-volume-up"></i> Play Sound
</button>
HTML;
        }

        $preview .= $this->replaceButton($entity);
        $preview .= '</div>';

        return $preview;
    }

    // protected function replaceButton(object $entity): string
    // {
    //     return $this->ModalLauncher->launchButton('Change Cover', [
    //         'icon' => 'bi bi-pencil-square',
    //         'class' => 'btn btn-sm btn-primary mt-2',
    //         'url' => [
    //             'plugin' => 'LemonTools',
    //             'controller' => 'Modal',
    //             'action' => 'form',
    //             'CoverAssets',
    //             null,
    //             '?' => ['context_model' => $entity->getSource(), 'context_id' => $entity->id]
    //         ],
    //         'mode' => 'form'
    //     ]);
    // }


    protected function replaceButton(object $entity): string
    {
        $contextModel = $entity->getSource();
        $contextId = $entity->id;

        // Prevent non-numeric IDs (e.g., "ImageAsset") from triggering integer conversion errors
        if (!is_numeric($contextId)) {
            $contextId = null;
        }

        return $this->ModalLauncher->launchButton('Change Cover', [
            'icon' => 'bi bi-pencil-square',
            'class' => 'btn btn-sm btn-primary mt-2',
            'url' => [
                'plugin' => 'LemonTools',
                'controller' => 'Modal',
                'action' => 'form',
                'CoverAssets',
                $contextId,
                '?' => ['context_model' => $contextModel, 'context_id' => $contextId]
            ],
            'mode' => 'form'
        ]);
    }
}
