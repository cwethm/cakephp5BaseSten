<?php
declare(strict_types=1);

namespace DigitalAssetManager\Service;

use RuntimeException;

class MetadataExtractionService
{
    /**
     * @return array<string, int|string|null>
     */
    public function extract(string $absolutePath): array
    {
        if (!is_file($absolutePath) || !is_readable($absolutePath)) {
            throw new RuntimeException(sprintf('File is missing or unreadable: %s', $absolutePath));
        }

        $filesize = filesize($absolutePath);
        if ($filesize === false) {
            throw new RuntimeException(sprintf('Could not read file size: %s', $absolutePath));
        }

        $mimeType = $this->detectMimeType($absolutePath);
        $hash = hash_file('sha256', $absolutePath);
        if (!is_string($hash) || $hash === '') {
            throw new RuntimeException(sprintf('Could not compute SHA-256 hash: %s', $absolutePath));
        }

        $metadata = [
            'mime_type' => $mimeType,
            'filesize' => $filesize,
            'hash_sha256' => $hash,
            'width' => null,
            'height' => null,
        ];

        if (str_starts_with($mimeType, 'image/')) {
            $imageInfo = getimagesize($absolutePath);
            if (is_array($imageInfo) && isset($imageInfo[0], $imageInfo[1])) {
                $metadata['width'] = (int)$imageInfo[0];
                $metadata['height'] = (int)$imageInfo[1];
            }
        }

        return $metadata;
    }

    public function detectMimeType(string $absolutePath): string
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo === false) {
            throw new RuntimeException('finfo_open(FILEINFO_MIME_TYPE) failed.');
        }

        $mimeType = finfo_file($finfo, $absolutePath);
        finfo_close($finfo);
        if (!is_string($mimeType) || $mimeType === '') {
            throw new RuntimeException(sprintf('Could not detect MIME type: %s', $absolutePath));
        }

        return strtolower($mimeType);
    }
}
