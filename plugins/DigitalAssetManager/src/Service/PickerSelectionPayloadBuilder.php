<?php
declare(strict_types=1);

namespace DigitalAssetManager\Service;

use InvalidArgumentException;

class PickerSelectionPayloadBuilder
{
    /**
     * @param list<int> $assetIds
     * @return array{version:int,requestId:string,type:string,assetIds:list<int>}
     */
    public function build(string $requestId, array $assetIds): array
    {
        $requestId = trim($requestId);
        if ($requestId === '') {
            throw new InvalidArgumentException('requestId must be a non-empty string');
        }

        $normalized = [];
        foreach ($assetIds as $assetId) {
            if (!is_int($assetId) || $assetId <= 0) {
                throw new InvalidArgumentException('assetIds must contain only positive integers');
            }
            $normalized[$assetId] = $assetId;
        }

        /** @var list<int> $deduplicatedIds */
        $deduplicatedIds = array_values($normalized);

        return [
            'version' => 1,
            'requestId' => $requestId,
            'type' => 'assets.selected',
            'assetIds' => $deduplicatedIds,
        ];
    }
}
