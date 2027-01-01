<?php
declare(strict_types=1);

namespace DigitalAssetManager\Test\TestCase\Service;

use DigitalAssetManager\Service\SignedAssetUrlService;
use PHPUnit\Framework\TestCase;

class SignedAssetUrlServiceTest extends TestCase
{
    public function testCreateAndVerifySignature(): void
    {
        $service = new SignedAssetUrlService('test-secret');
        $expiresAt = time() + 3600;

        $params = $service->createSignatureParams(42, $expiresAt);

        $this->assertArrayHasKey('exp', $params);
        $this->assertArrayHasKey('sig', $params);
        $this->assertTrue($service->verifySignature(42, $params['exp'], $params['sig']));
    }

    public function testVerifySignatureRejectsWrongAssetIdAndExpiredSignature(): void
    {
        $service = new SignedAssetUrlService('test-secret');
        $future = time() + 3600;
        $params = $service->createSignatureParams(42, $future);

        $this->assertFalse($service->verifySignature(43, $params['exp'], $params['sig']));
        $this->assertFalse($service->verifySignature(42, time() - 10, $params['sig']));
    }
}
