<?php
// plugins/DigitalAssetManager/src/View/Helper/AssetGalleryViewHelper.php

declare(strict_types=1);

namespace DigitalAssetManager\View\Helper;

use Cake\View\Helper;
use Cake\Utility\Text;

/**
 * 🍋 AssetGalleryViewHelper
 * Renders assets in a Bootstrap 5 Card Gallery layout
 */
class AssetGalleryViewHelper extends Helper
{
    protected array $_defaultConfig = [];

    public function render(array $assets): string
    {
        if (empty($assets)) {
            return '<div class="alert alert-info">No assets found.</div>';
        }

        $output = '<div class="row row-cols-1 row-cols-md-3 g-3">';

        foreach ($assets as $asset) {
            $thumbUrl = h($asset->thumbnail_path ?? $asset->file_path);
            $filename = h($asset->filename ?? '');
            $id = (int)$asset->id;

            $output .= '<div class="col">';
            $output .= '  <div class="card h-100 shadow-sm">';

            if (!empty($thumbUrl)) {
                $output .= '    <img src="' . $thumbUrl . '" class="card-img-top" alt="' . $filename . '">';
            }

            $output .= '    <div class="card-body">';
            $output .= '      <h6 class="card-title text-truncate" title="' . $filename . '">' . Text::truncate($filename, 40) . '</h6>';
            $output .= '    </div>';

            $output .= '    <div class="card-footer bg-light">';
            $output .= '      <button class="btn btn-primary btn-sm w-100 attach-asset-button" '; 
            $output .= 'data-asset-id="' . $id . '"';
            $output .= '>Attach</button>';
            $output .= '    </div>';

            $output .= '  </div>';
            $output .= '</div>';
        }

        $output .= '</div>'; // end row

        return $output;
    }
}
