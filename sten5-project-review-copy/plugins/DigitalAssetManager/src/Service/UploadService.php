<?php
declare(strict_types=1);

namespace DigitalAssetManager\Service;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\Utility\Text;
use Cake\Filesystem\File;
use Psr\Http\Message\UploadedFileInterface;

class UploadService
{
    use LocatorAwareTrait;

    protected string $uploadPath;

    public function __construct(?string $uploadPath = null)
    {
        $this->uploadPath = $uploadPath ?? WWW_ROOT . 'uploads' . DS;
    }

    /**
     * Handle an uploaded file and save to Assets
     *
     * @param UploadedFileInterface $file
     * @param array $options (e.g., title override)
     * @return \DigitalAssetManager\Model\Entity\Asset|null
     */
    public function upload(UploadedFileInterface $file, array $options = []): ?object
    {
        if ($file->getError() !== UPLOAD_ERR_OK) {
            return null;
        }

        // Ensure upload folder exists
        if (!is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }

        // Generate safe filename
        $originalName = $file->getClientFilename();
        $safeFilename = Text::uuid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
        $targetPath = $this->uploadPath . $safeFilename;

        // Move file to uploads folder
        $file->moveTo($targetPath);

        // Create Asset record
        $Assets = $this->fetchTable('DigitalAssetManager.Assets');
        $asset = $Assets->newEmptyEntity();

        $asset->filename = $safeFilename;
        $asset->title = $options['title'] ?? pathinfo($originalName, PATHINFO_FILENAME);
        $asset->mime_type = $file->getClientMediaType();
        $asset->filesize = $file->getSize();

        if ($Assets->save($asset)) {
            return $asset;
        }

        return null;
    }
}
