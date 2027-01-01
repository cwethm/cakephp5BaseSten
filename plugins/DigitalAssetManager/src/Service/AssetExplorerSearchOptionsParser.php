<?php
declare(strict_types=1);

namespace DigitalAssetManager\Service;

class AssetExplorerSearchOptionsParser
{
    public const ATTACHED_ANY = 'any';
    public const ATTACHED_ONLY = 'attached';
    public const UNATTACHED_ONLY = 'unattached';

    /**
     * @var array<string, array<string, string>>
     */
    private const SORT_MAP = [
        'modified_desc' => ['Assets.modified' => 'DESC'],
        'modified_asc' => ['Assets.modified' => 'ASC'],
        'created_desc' => ['Assets.created' => 'DESC'],
        'created_asc' => ['Assets.created' => 'ASC'],
        'name_asc' => ['Assets.name' => 'ASC'],
        'name_desc' => ['Assets.name' => 'DESC'],
    ];

    /**
     * @param array<string, mixed> $queryParams
     * @return array{
     *   q:string,
     *   assetTypeId:?int,
     *   ownerId:?int,
     *   extension:string,
     *   mimeType:string,
     *   createdFrom:?string,
     *   createdTo:?string,
     *   attached:string,
     *   sort:string,
     *   orderBy:array<string,string>,
     *   page:int,
     *   limit:int,
     *   offset:int
     * }
     */
    public function parse(array $queryParams): array
    {
        $query = trim((string)($queryParams['q'] ?? ''));
        $assetTypeId = $this->parsePositiveInt($queryParams['asset_type_id'] ?? null);
        $ownerId = $this->parsePositiveInt($queryParams['owner_id'] ?? null);
        $extension = strtolower(trim((string)($queryParams['extension'] ?? '')));
        $mimeType = strtolower(trim((string)($queryParams['mime_type'] ?? '')));
        $createdFrom = $this->normalizeDate($queryParams['created_from'] ?? null);
        $createdTo = $this->normalizeDate($queryParams['created_to'] ?? null);

        $attached = strtolower(trim((string)($queryParams['attached'] ?? self::ATTACHED_ANY)));
        if (!in_array($attached, [self::ATTACHED_ANY, self::ATTACHED_ONLY, self::UNATTACHED_ONLY], true)) {
            $attached = self::ATTACHED_ANY;
        }

        $sort = strtolower(trim((string)($queryParams['sort'] ?? 'modified_desc')));
        if (!array_key_exists($sort, self::SORT_MAP)) {
            $sort = 'modified_desc';
        }

        $page = $this->parsePositiveInt($queryParams['page'] ?? 1) ?? 1;
        $limit = $this->parsePositiveInt($queryParams['limit'] ?? 25) ?? 25;
        $limit = max(1, min(100, $limit));
        $offset = ($page - 1) * $limit;

        return [
            'q' => $query,
            'assetTypeId' => $assetTypeId,
            'ownerId' => $ownerId,
            'extension' => $extension,
            'mimeType' => $mimeType,
            'createdFrom' => $createdFrom,
            'createdTo' => $createdTo,
            'attached' => $attached,
            'sort' => $sort,
            'orderBy' => self::SORT_MAP[$sort],
            'page' => $page,
            'limit' => $limit,
            'offset' => $offset,
        ];
    }

    private function parsePositiveInt(mixed $value): ?int
    {
        if (is_int($value)) {
            return $value > 0 ? $value : null;
        }
        if (!is_string($value)) {
            return null;
        }

        $trimmed = trim($value);
        if ($trimmed === '' || !ctype_digit($trimmed)) {
            return null;
        }

        $parsed = (int)$trimmed;

        return $parsed > 0 ? $parsed : null;
    }

    private function normalizeDate(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $trimmed = trim($value);
        if ($trimmed === '') {
            return null;
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $trimmed)) {
            return null;
        }
        $timestamp = strtotime($trimmed);
        if ($timestamp === false) {
            return null;
        }

        return gmdate('Y-m-d', $timestamp);
    }
}
