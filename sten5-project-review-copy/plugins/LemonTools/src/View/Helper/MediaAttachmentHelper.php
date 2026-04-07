<?php
declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\View\Helper;

/**
 * MediaAttachmentHelper
 *
 * Helps render previews and action buttons for attached media assets
 */
class MediaAttachmentHelper extends Helper
{
    public array $helpers = ['Html', 'Url', 'DigitalAsset', 'ModalLauncher'];
    /**
     * Render all attached media assets
     *
     * @param array $attachments List of attachments (Asset entities or arrays)
     * @return string
     */
    public function renderAll(array $attachments): string
    {
        if (empty($attachments)) {
            return '<p class="text-muted">No media attached yet.</p>';
        }

        $html = '<div class="row row-cols-2 row-cols-md-3 g-3">'; // Bootstrap5 responsive grid

        foreach ($attachments as $attachment) {
            $html .= '<div class="col">';
            $html .= $this->renderPreview($attachment->toArray()); // Convert entity to array safely
            $html .= '</div>';
        }

        $html .= '</div>';

        return $html;
    }

    /**
     * Render a preview card for a single media asset
     *
     * @param array $attachment Asset data as an array
     * @return string
     */
    public function renderPreview(array $attachment): string
    {
        $html = '';

        $assetType = $attachment['asset_type_id'] ?? null;
        $filename = h($attachment['name'] ?? '');
        $filepath = '/files/' . h($attachment['media_asset']['path']); // Adjust if needed
        $attachmentId = $attachment['attachment_id'] ?? null; // You must ensure this is available!

        $html .= '<div class="card h-100 shadow-sm position-relative">';

        // 🍋 Action Button (detach)
        if ($attachmentId) {
            $html .= '<div class="position-absolute top-0 end-0 p-1">';
            $html .= '<div class="btn-group" role="group">';
            $html .= '<a href="#" ';
            $html .= '   class="btn btn-sm btn-danger detach-button"';
            $html .= '   data-attachment-id="'.$attachmentId.'"';
            $html .= '   data-join-table-name="Attachments" ';
            $html .= '   title="Unattach"';
            $html .= '   data-bs-toggle="tooltip"';
            $html .= '   data-bs-placement="left">';
            $html .= '   <i class="bi bi-x-circle"></i>';
            $html .= '</a>';
            $html .= '</div>';
            $html .= '</div>';
        }

        // 🍋 Media Display
        if ($assetType == 6) { // Image
            $html .= '<img src="' . $filepath . '" class="card-img-top img-thumbnail" alt="' . $filename . '">';
        } elseif ($assetType == 4) { // Audio
            $html .= '<div class="card-body text-center">';
            $html .= '<audio controls style="width: 100%;">';
            $html .= '<source src="' . $filepath . '" type="audio/mpeg">';
            $html .= 'Your browser does not support the audio element.';
            $html .= '</audio>';
            $html .= '</div>';
        } else {
            $html .= '<div class="card-body">';
            $html .= '<p class="card-text small text-muted">' . __('Unsupported Preview') . '</p>';
            $html .= '</div>';
        }

        // 🍋 Filename Footer
        $html .= '<div class="card-footer text-center p-2">';
        $html .= '<small class="text-muted">' . $filename . '</small>';
        $html .= '</div>';

        $html .= '</div>'; // End card

        return $html;
    }

    
    /**
     * Render a media list and upload option for a given entity
     */
    public function list(object $entity): string
    {
        $attachments = $entity->media_assets ?? [];

        $itemsHtml = '';
        foreach ($attachments as $media) {
            $thumb = $this->DigitalAsset->thumb($media, ['class' => 'img-thumbnail me-2', 'style' => 'max-height: 60px;']);
            $label = h($media->filename ?? 'Unnamed');
            $itemsHtml .= $this->Html->div('d-flex align-items-center mb-2', $thumb . $label);
        }

        $uploadBtn = $this->ModalLauncher->launchButton('Add Media', [
            'icon' => 'bi bi-upload',
            'class' => 'btn btn-sm btn-outline-primary',
            'url' => [
                'plugin' => 'LemonTools',
                'controller' => 'Modal',
                'action' => 'form',
                'MediaAssets', // or another form controller
                null,
                '?' => ['context_model' => $entity->getSource(), 'context_id' => $entity->id]
            ],
            'mode' => 'form'
        ]);

        return $this->Html->div('card p-3', 
            $this->Html->tag('h6', 'Attached Media') .
            $itemsHtml .
            $this->Html->div('mt-2', $uploadBtn)
        );
    }
}
