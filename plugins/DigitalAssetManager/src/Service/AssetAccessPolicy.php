<?php
declare(strict_types=1);

namespace DigitalAssetManager\Service;

/**
 * Asset access policy for original file downloads.
 *
 * Current policy (Slice 3 baseline):
 * - Admins may download any asset.
 * - Non-admin users may only download assets they own.
 * - Anonymous users are denied.
 */
class AssetAccessPolicy
{
    public function canDownloadOriginal(?int $currentUserId, bool $isAdmin, int $assetOwnerId): bool
    {
        if ($isAdmin) {
            return true;
        }
        if ($currentUserId === null || $currentUserId <= 0) {
            return false;
        }

        return $currentUserId === $assetOwnerId;
    }
}
