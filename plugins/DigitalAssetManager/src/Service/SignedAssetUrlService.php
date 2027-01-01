<?php
declare(strict_types=1);

namespace DigitalAssetManager\Service;

use RuntimeException;

class SignedAssetUrlService
{
    public function __construct(private readonly string $signingSecret)
    {
        if ($signingSecret === '') {
            throw new RuntimeException('signingSecret must not be empty.');
        }
    }

    /**
     * @return array{exp:int,sig:string}
     */
    public function createSignatureParams(int $assetId, int $expiresAtUnix): array
    {
        if ($assetId <= 0) {
            throw new RuntimeException('assetId must be positive.');
        }
        if ($expiresAtUnix <= time()) {
            throw new RuntimeException('expiresAtUnix must be in the future.');
        }

        $sig = $this->buildSignature($assetId, $expiresAtUnix);

        return [
            'exp' => $expiresAtUnix,
            'sig' => $sig,
        ];
    }

    public function verifySignature(int $assetId, int $expiresAtUnix, string $signature): bool
    {
        if ($assetId <= 0 || $expiresAtUnix <= 0 || $signature === '') {
            return false;
        }
        if ($expiresAtUnix < time()) {
            return false;
        }

        $expected = $this->buildSignature($assetId, $expiresAtUnix);

        return hash_equals($expected, $signature);
    }

    private function buildSignature(int $assetId, int $expiresAtUnix): string
    {
        $payload = $assetId . '|' . $expiresAtUnix;
        $raw = hash_hmac('sha256', $payload, $this->signingSecret, true);

        return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    }
}
