<?php
declare(strict_types=1);

namespace DigitalAssetManager\Service;

use InvalidArgumentException;

class PickerRequestValidator
{
    public function validateRequestId(string $requestId): string
    {
        $requestId = trim($requestId);
        if ($requestId === '') {
            throw new InvalidArgumentException('requestId is required');
        }
        if (!preg_match('/^[A-Za-z0-9._-]{8,128}$/', $requestId)) {
            throw new InvalidArgumentException('requestId format is invalid');
        }

        return $requestId;
    }

    public function validateTargetOrigin(string $origin): string
    {
        $origin = trim($origin);
        if ($origin === '') {
            throw new InvalidArgumentException('origin is required');
        }
        if ($origin === '*') {
            throw new InvalidArgumentException('origin wildcard is not allowed');
        }

        $parts = parse_url($origin);
        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            throw new InvalidArgumentException('origin must be an absolute origin URL');
        }
        $scheme = strtolower((string)$parts['scheme']);
        if (!in_array($scheme, ['http', 'https'], true)) {
            throw new InvalidArgumentException('origin must use http or https');
        }
        if (isset($parts['path']) && $parts['path'] !== '' && $parts['path'] !== '/') {
            throw new InvalidArgumentException('origin must not include a path');
        }
        if (isset($parts['query']) || isset($parts['fragment']) || isset($parts['user']) || isset($parts['pass'])) {
            throw new InvalidArgumentException('origin must not include auth/query/fragment');
        }

        $normalized = $scheme . '://' . $parts['host'];
        if (isset($parts['port'])) {
            $normalized .= ':' . (int)$parts['port'];
        }

        return $normalized;
    }
}
