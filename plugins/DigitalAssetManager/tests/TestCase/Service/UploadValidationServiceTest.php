<?php
declare(strict_types=1);

namespace DigitalAssetManager\Test\TestCase\Service;

use DigitalAssetManager\Service\UploadValidationService;
use Laminas\Diactoros\UploadedFile;
use PHPUnit\Framework\TestCase;

class UploadValidationServiceTest extends TestCase
{
    /**
     * @var list<string>
     */
    private array $tempFiles = [];

    protected function tearDown(): void
    {
        parent::tearDown();

        foreach ($this->tempFiles as $tempFile) {
            if (is_file($tempFile)) {
                unlink($tempFile);
            }
        }
        $this->tempFiles = [];
    }

    public function testValidPngUploadPassesValidation(): void
    {
        $service = new UploadValidationService();
        $path = $this->createTempFile(
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAoMBgA2PzNkAAAAASUVORK5CYII=', true),
            '.png'
        );
        $uploadedFile = new UploadedFile($path, filesize($path), UPLOAD_ERR_OK, 'pixel.png', 'image/png');

        $result = $service->validateUpload($uploadedFile);

        $this->assertTrue($result['valid']);
        $this->assertSame([], $result['errors']);
        $this->assertSame('png', $result['extension']);
        $this->assertSame('image', $result['category']);
        $this->assertSame('image/png', $result['metadata']['mime_type']);
    }

    public function testDisguisedFileFailsMimeValidation(): void
    {
        $service = new UploadValidationService();
        $path = $this->createTempFile("not-an-image\n", '.png');
        $uploadedFile = new UploadedFile($path, filesize($path), UPLOAD_ERR_OK, 'fake.png', 'image/png');

        $result = $service->validateUpload($uploadedFile);

        $this->assertFalse($result['valid']);
        $this->assertNotEmpty($result['errors']);
    }

    public function testUnsafeSvgIsRejected(): void
    {
        $service = new UploadValidationService();
        $svg = '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>';
        $path = $this->createTempFile($svg, '.svg');
        $uploadedFile = new UploadedFile($path, filesize($path), UPLOAD_ERR_OK, 'unsafe.svg', 'image/svg+xml');

        $result = $service->validateUpload($uploadedFile);

        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('SVG contains unsafe content', implode(' ', $result['errors']));
    }

    public function testSizeLimitOverrideCanRejectSmallDocument(): void
    {
        $service = new UploadValidationService();
        $path = $this->createTempFile("hello world", '.txt');
        $uploadedFile = new UploadedFile($path, filesize($path), UPLOAD_ERR_OK, 'doc.txt', 'text/plain');

        $result = $service->validateUpload($uploadedFile, ['document' => 5]);

        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('exceeds document limit', implode(' ', $result['errors']));
    }

    private function createTempFile(string $contents, string $suffix): string
    {
        $path = tempnam(sys_get_temp_dir(), 'dam-upload-');
        if ($path === false) {
            $this->fail('Could not create temporary file');
        }

        $targetPath = $path . $suffix;
        if (!rename($path, $targetPath)) {
            $this->fail('Could not rename temporary file');
        }
        file_put_contents($targetPath, $contents);

        $this->tempFiles[] = $targetPath;

        return $targetPath;
    }
}
