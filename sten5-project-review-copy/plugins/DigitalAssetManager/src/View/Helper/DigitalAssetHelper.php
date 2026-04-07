<?php
declare(strict_types=1);

namespace DigitalAssetManager\View\Helper;

use Cake\View\Helper;
use Cake\View\View;

class DigitalAssetHelper extends Helper
{
    public function coverImageUrl($entity): ?string
    {
        if (
            isset($entity->cover_image_asset->media_asset) &&
            !empty($entity->cover_image_asset->media_asset->path)
        ) {
            return DS . 'img' . DS . $entity->cover_image_asset->media_asset->path;
        }

        return null;
    }

    public function coverSoundUrl($entity): ?string
    {
        if (!empty($entity->cover_sound_asset->media_asset->filename)) {
            return  DS.'files'.DS.$entity->cover_sound_asset->media_asset->path;
        }

        return null;
    }


}
