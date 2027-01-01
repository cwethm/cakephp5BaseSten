<?php
declare(strict_types=1);

namespace DigitalAssetManager\Test\TestCase\Service;

use DigitalAssetManager\Service\AssetAccessPolicy;
use DigitalAssetManager\Service\StoragePathResolver;
use PHPUnit\Framework\TestCase;

class StorageSecurityServicesTest extends TestCase
{
    public function testAssetAccessPolicyAllowsAdmin(): void
    {
        $policy = new AssetAccessPolicy();

        $this->assertTrue($policy->canDownloadOriginal(null, true, 44));
    }

    public function testAssetAccessPolicyAllowsOwnerAndDeniesOthers(): void
    {
        $policy = new AssetAccessPolicy();

        $this->assertTrue($policy->canDownloadOriginal(44, false, 44));
        $this->assertFalse($policy->canDownloadOriginal(45, false, 44));
        $this->assertFalse($policy->canDownloadOriginal(null, false, 44));
    }

    public function testStoragePathResolverBuildsAbsolutePath(): void
    {
        $resolver = new StoragePathResolver();

        $this->assertSame(
            '/private/root/audio.mp3',
            $resolver->buildAbsolutePath('/private/root/', '', 'audio.mp3')
        );
        $this->assertSame(
            '/private/root/2026/10/audio.mp3',
            $resolver->buildAbsolutePath('/private/root/', '/2026/10/', '/audio.mp3')
        );
    }
}
