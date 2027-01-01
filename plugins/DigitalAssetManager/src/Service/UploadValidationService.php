<?php
declare(strict_types=1);

namespace DigitalAssetManager\Service;

use Psr\Http\Message\UploadedFileInterface;
use RuntimeException;

class UploadValidationService
{
    /**
     * @var array<string, list<string>>
     */
    private const EXTENSION_MIME_MAP = [
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png' => ['image/png'],
        'gif' => ['image/gif'],
        'webp' => ['image/webp'],
        'svg' => ['image/svg+xml'],
        'mp3' => ['audio/mpeg'],
        'wav' => ['audio/wav', 'audio/x-wav'],
        'ogg' => ['audio/ogg'],
        'flac' => ['audio/flac', 'audio/x-flac'],
        'mp4' => ['video/mp4'],
        'webm' => ['video/webm'],
        'pdf' => ['application/pdf'],
        'txt' => ['text/plain'],
    ];

    /**
     * @var array<string, int>
     */
    private const CATEGORY_SIZE_LIMITS = [
        'image' => 20_000_000,
        'audio' => 200_000_000,
        'video' => 500_000_000,
        'document' => 50_000_000,
        'other' => 10_000_000,
    ];

    public function __construct(
        private readonly MetadataExtractionService $metadataExtractionService = new MetadataExtractionService()
    ) {
    }

    /**
     * @param array<string, int> $sizeOverrides
     * @return array<string, mixed>
     */
    public function validateUpload(UploadedFileInterface $uploadedFile, array $sizeOverrides = []): array
    {
        $errors = [];
        $clientFilename = (string)($uploadedFile->getClientFilename() ?? '');
        $extension = strtolower(pathinfo($clientFilename, PATHINFO_EXTENSION));

        if ($uploadedFile->getError() !== UPLOAD_ERR_OK) {
            $errors[] = sprintf('Upload error code: %d', $uploadedFile->getError());
        }
        if ($clientFilename === '') {
            $errors[] = 'Client filename is required.';
        }
        if ($extension === '') {
            $errors[] = 'File extension is required.';
        }
        if (!array_key_exists($extension, self::EXTENSION_MIME_MAP)) {
            $errors[] = sprintf('Extension "%s" is not allowed.', $extension);
        }

        $streamMetadata = $uploadedFile->getStream()->getMetadata();
        $absolutePath = is_array($streamMetadata) && is_string($streamMetadata['uri'] ?? null)
            ? $streamMetadata['uri']
            : null;
        if ($absolutePath === null || !is_file($absolutePath) || !is_readable($absolutePath)) {
            $errors[] = 'Uploaded file stream is not backed by a readable local file.';
        }

        if ($errors !== []) {
            return [
                'valid' => false,
                'errors' => $errors,
            ];
        }

        $metadata = $this->metadataExtractionService->extract($absolutePath);
        $detectedMime = (string)$metadata['mime_type'];
        $category = $this->resolveCategory($detectedMime);

        $allowedMimes = self::EXTENSION_MIME_MAP[$extension];
        if (!in_array($detectedMime, $allowedMimes, true)) {
            $errors[] = sprintf(
                'Detected MIME type "%s" does not match extension "%s".',
                $detectedMime,
                $extension
            );
        }

        $sizeLimit = $sizeOverrides[$category] ?? self::CATEGORY_SIZE_LIMITS[$category] ?? self::CATEGORY_SIZE_LIMITS['other'];
        $filesize = (int)$metadata['filesize'];
        if ($filesize > $sizeLimit) {
            $errors[] = sprintf(
                'File size %d exceeds %s limit %d.',
                $filesize,
                $category,
                $sizeLimit
            );
        }

        if ($extension === 'svg' || $detectedMime === 'image/svg+xml') {
            $this->assertSafeSvg($absolutePath, $errors);
        }

        return [
            'valid' => $errors === [],
            'errors' => $errors,
            'filename' => $clientFilename,
            'extension' => $extension,
            'category' => $category,
            'metadata' => $metadata,
        ];
    }

    private function resolveCategory(string $mimeType): string
    {
        if (str_starts_with($mimeType, 'image/')) {
            return 'image';
        }
        if (str_starts_with($mimeType, 'audio/')) {
            return 'audio';
        }
        if (str_starts_with($mimeType, 'video/')) {
            return 'video';
        }
        if ($mimeType === 'application/pdf' || $mimeType === 'text/plain') {
            return 'document';
        }

        return 'other';
    }

    /**
     * @param list<string> $errors
     */
    private function assertSafeSvg(string $absolutePath, array &$errors): void
    {
        $contents = file_get_contents($absolutePath);
        if (!is_string($contents)) {
            throw new RuntimeException(sprintf('Could not read SVG file: %s', $absolutePath));
        }

        $lower = strtolower($contents);
        $unsafePatterns = [
            '<script',
            'javascript:',
            'onload=',
            'onerror=',
            '<foreignobject',
        ];

        foreach ($unsafePatterns as $pattern) {
            if (str_contains($lower, $pattern)) {
                $errors[] = sprintf('SVG contains unsafe content (%s).', $pattern);

                return;
            }
        }
    }
}
