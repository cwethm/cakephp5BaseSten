<?php
declare(strict_types=1);

namespace DigitalAssetManager\Controller;

use App\Controller\AppController;
use Cake\Core\Configure;
use Cake\Http\Exception\BadRequestException;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\InternalErrorException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\Routing\Router;
use DigitalAssetManager\Model\Table\AttachmentsTable;
use DigitalAssetManager\Model\Table\FileStorageTable;
use DigitalAssetManager\Service\AssetAccessPolicy;
use DigitalAssetManager\Service\AssetExplorerSearchOptionsParser;
use DigitalAssetManager\Service\PickerRequestValidator;
use DigitalAssetManager\Service\SignedAssetUrlService;
use DigitalAssetManager\Service\StoragePathResolver;
use DigitalAssetManager\Service\UploadValidationService;
use Psr\Http\Message\UploadedFileInterface;

/**
 * @property \DigitalAssetManager\Model\Table\AssetsTable $Assets
 */
class AssetsController extends AppController
{
    public function index(): Response
    {
        $query = $this->Assets->find()->contain(['AssetTypes']);
        $assets = $this->paginate($query);

        return $this->jsonResponse([
            'assets' => $assets->toArray(),
        ]);
    }

    public function view(int $id): Response
    {
        $asset = $this->Assets->get($id, contain: [
            'AssetTypes',
            'Attachments',
            'MetaInfos',
        ]);

        return $this->jsonResponse([
            'asset' => $asset,
        ]);
    }

    public function download(int $id): Response
    {
        $asset = $this->Assets->get($id);
        $this->assertCanAccessAsset((int)$asset->get('user_id'), $id);
        $storedFile = $this->resolveStoredFileContext($id);

        $response = $this->response
            ->withFile($storedFile['absolutePath'], [
                'download' => true,
                'name' => $storedFile['filename'],
            ])
            ->withHeader('Cache-Control', 'private, max-age=60')
            ->withHeader('X-Content-Type-Options', 'nosniff');

        $mimeType = $storedFile['mimeType'];
        if ($mimeType !== '') {
            $response = $response->withType($mimeType);
        }

        if ($storedFile['filesize'] !== null) {
            $response = $response->withHeader('Content-Length', (string)$storedFile['filesize']);
        }

        return $response;
    }

    public function preview(int $id): Response
    {
        $asset = $this->Assets->get($id);
        $this->assertCanAccessAsset((int)$asset->get('user_id'), $id);
        $storedFile = $this->resolveStoredFileContext($id);

        $safeFilename = str_replace(['"', "\r", "\n"], '', $storedFile['filename']);
        $response = $this->response
            ->withFile($storedFile['absolutePath'])
            ->withHeader('Cache-Control', 'private, max-age=60')
            ->withHeader('X-Content-Type-Options', 'nosniff')
            ->withHeader('Content-Disposition', sprintf('inline; filename="%s"', $safeFilename));

        if ($storedFile['mimeType'] !== '') {
            $response = $response->withType($storedFile['mimeType']);
        }
        if ($storedFile['filesize'] !== null) {
            $response = $response->withHeader('Content-Length', (string)$storedFile['filesize']);
        }

        if ($storedFile['mimeType'] === 'image/svg+xml') {
            $response = $response->withHeader(
                'Content-Security-Policy',
                "default-src 'none'; img-src 'self' data:; style-src 'none'; script-src 'none'; sandbox"
            );
        }

        return $response;
    }

    public function shareLink(int $id): Response
    {
        $this->request->allowMethod(['post']);

        $asset = $this->Assets->get($id);
        $ownerId = (int)$asset->get('user_id');
        $policy = new AssetAccessPolicy();
        if (!$policy->canDownloadOriginal($this->currentUserId(), $this->isCurrentUserAdmin(), $ownerId)) {
            throw new ForbiddenException('You are not allowed to create a share link for this asset.');
        }

        $expiresMinutes = (int)($this->request->getData('expires_minutes') ?? 60);
        $expiresMinutes = max(1, min(10_080, $expiresMinutes));
        $expiresAt = time() + ($expiresMinutes * 60);

        $signer = $this->signedAssetUrlService();
        $signatureParams = $signer->createSignatureParams($id, $expiresAt);
        $url = Router::url([
            'plugin' => 'DigitalAssetManager',
            'controller' => 'Assets',
            'action' => 'download',
            $id,
            '?' => $signatureParams,
        ], true);

        return $this->jsonResponse([
            'share_url' => $url,
            'expires_at' => gmdate(DATE_ATOM, $expiresAt),
            'expires_in_minutes' => $expiresMinutes,
        ]);
    }

    public function uploadValidate(): Response
    {
        $this->request->allowMethod(['post']);

        $uploadedFile = $this->request->getData('file');
        if (!$uploadedFile instanceof UploadedFileInterface) {
            throw new BadRequestException('Expected uploaded file in request field "file".');
        }

        $validationService = new UploadValidationService();
        $validation = $validationService->validateUpload($uploadedFile);

        return $this->jsonResponse([
            'validation' => $validation,
        ]);
    }

    public function pickerSearch(): Response
    {
        $this->request->allowMethod(['get']);

        $queryText = trim((string)$this->request->getQuery('q', ''));
        $assetTypeId = $this->request->getQuery('asset_type_id');
        $limit = (int)$this->request->getQuery('limit', 25);
        $limit = max(1, min(100, $limit));

        $query = $this->Assets->find()
            ->select(['id', 'asset_type_id', 'user_id', 'name', 'description', 'created', 'modified'])
            ->orderBy(['Assets.modified' => 'DESC']);

        if ($queryText !== '') {
            $query->where([
                'OR' => [
                    'Assets.name LIKE' => '%' . $queryText . '%',
                    'Assets.description LIKE' => '%' . $queryText . '%',
                ],
            ]);
        }

        if (is_string($assetTypeId) && ctype_digit($assetTypeId)) {
            $query->where(['Assets.asset_type_id' => (int)$assetTypeId]);
        }

        $assets = $query->limit($limit)->all()->toList();

        return $this->jsonResponse([
            'results' => $assets,
            'count' => count($assets),
        ]);
    }

    public function pickerWindow(): void
    {
        $this->request->allowMethod(['get']);

        $requestValidator = new PickerRequestValidator();
        $requestId = $requestValidator->validateRequestId((string)$this->request->getQuery('requestId', ''));
        $targetOrigin = $requestValidator->validateTargetOrigin((string)$this->request->getQuery('origin', ''));

        $allowMultiple = filter_var(
            $this->request->getQuery('multiple', '1'),
            FILTER_VALIDATE_BOOLEAN,
            FILTER_NULL_ON_FAILURE
        );
        if ($allowMultiple === null) {
            throw new BadRequestException('multiple must be a boolean-like value');
        }

        $targetModel = trim((string)$this->request->getQuery('target_model', ''));
        $targetId = (int)$this->request->getQuery('target_id', 0);
        $role = trim((string)$this->request->getQuery('role', ''));

        $this->set([
            'requestId' => $requestId,
            'targetOrigin' => $targetOrigin,
            'allowMultiple' => $allowMultiple,
            'targetModel' => $targetModel,
            'targetId' => $targetId,
            'role' => $role,
        ]);
    }

    public function explorer(): void
    {
        $this->request->allowMethod(['get']);

        $assetTypesTable = $this->fetchTable('DigitalAssetManager.AssetTypes');
        $assetTypes = $assetTypesTable->find()
            ->select(['id', 'name'])
            ->orderBy(['name' => 'ASC'])
            ->all()
            ->toList();

        $this->set([
            'assetTypes' => $assetTypes,
        ]);
    }

    public function explorerSearch(): Response
    {
        $this->request->allowMethod(['get']);

        $optionsParser = new AssetExplorerSearchOptionsParser();
        $searchOptions = $optionsParser->parse($this->request->getQueryParams());

        $query = $this->Assets->find()
            ->select(['Assets.id', 'Assets.asset_type_id', 'Assets.user_id', 'Assets.name', 'Assets.description', 'Assets.created', 'Assets.modified'])
            ->contain(['AssetTypes' => function ($query) {
                return $query->select(['id', 'name']);
            }]);

        $queryText = $searchOptions['q'];
        if ($queryText !== '') {
            $like = '%' . $queryText . '%';
            $query->leftJoinWith('MetaInfos', function ($query) use ($like) {
                return $query->where([
                    'OR' => [
                        'MetaInfos.name LIKE' => $like,
                        'MetaInfos.value LIKE' => $like,
                    ],
                ]);
            });
            $query->where([
                'OR' => [
                    'Assets.name LIKE' => $like,
                    'Assets.description LIKE' => $like,
                    'MetaInfos.id IS NOT' => null,
                ],
            ]);
            $query->distinct(['Assets.id']);
        }

        if ($searchOptions['assetTypeId'] !== null) {
            $query->where(['Assets.asset_type_id' => $searchOptions['assetTypeId']]);
        }
        if ($searchOptions['ownerId'] !== null) {
            $query->where(['Assets.user_id' => $searchOptions['ownerId']]);
        }
        if ($searchOptions['createdFrom'] !== null) {
            $query->where(['DATE(Assets.created) >=' => $searchOptions['createdFrom']]);
        }
        if ($searchOptions['createdTo'] !== null) {
            $query->where(['DATE(Assets.created) <=' => $searchOptions['createdTo']]);
        }
        if (
            $searchOptions['createdFrom'] !== null &&
            $searchOptions['createdTo'] !== null &&
            $searchOptions['createdFrom'] > $searchOptions['createdTo']
        ) {
            throw new BadRequestException('created_from cannot be after created_to');
        }
        if ($searchOptions['extension'] !== '' || $searchOptions['mimeType'] !== '') {
            $query->matching('FileStorageRows', function ($query) use ($searchOptions) {
                if ($searchOptions['extension'] !== '') {
                    $query->where(['LOWER(FileStorageRows.extension)' => $searchOptions['extension']]);
                }
                if ($searchOptions['mimeType'] !== '') {
                    $query->where(['LOWER(FileStorageRows.mime_type) LIKE' => '%' . $searchOptions['mimeType'] . '%']);
                }

                return $query;
            });
            $query->distinct(['Assets.id']);
        }

        if ($searchOptions['attached'] === AssetExplorerSearchOptionsParser::ATTACHED_ONLY) {
            $query->matching('Attachments');
            $query->distinct(['Assets.id']);
        } elseif ($searchOptions['attached'] === AssetExplorerSearchOptionsParser::UNATTACHED_ONLY) {
            $query->notMatching('Attachments');
        }

        $total = (clone $query)->count();
        $assets = $query
            ->orderBy($searchOptions['orderBy'])
            ->limit($searchOptions['limit'])
            ->offset($searchOptions['offset'])
            ->all()
            ->toList();

        $assetIds = [];
        foreach ($assets as $asset) {
            $assetIds[] = (int)$asset->get('id');
        }

        $attachmentCountByAssetId = [];
        if ($assetIds !== []) {
            $attachmentsTable = $this->fetchTable('DigitalAssetManager.Attachments');
            $countsQuery = $attachmentsTable->find();
            $countRows = $countsQuery
                ->select([
                    'asset_id',
                    'attachment_count' => $countsQuery->func()->count('*'),
                ])
                ->where(['asset_id IN' => $assetIds])
                ->groupBy(['asset_id'])
                ->enableHydration(false)
                ->all()
                ->toList();

            foreach ($countRows as $countRow) {
                $assetId = (int)($countRow['asset_id'] ?? 0);
                if ($assetId <= 0) {
                    continue;
                }
                $attachmentCountByAssetId[$assetId] = (int)($countRow['attachment_count'] ?? 0);
            }
        }

        $results = [];
        foreach ($assets as $asset) {
            $assetId = (int)$asset->get('id');
            $assetType = $asset->get('asset_type');
            $assetTypeName = '';
            if ($assetType !== null && method_exists($assetType, 'get')) {
                $assetTypeName = (string)$assetType->get('name');
            }

            $results[] = [
                'id' => $assetId,
                'asset_type_id' => (int)$asset->get('asset_type_id'),
                'asset_type_name' => $assetTypeName,
                'user_id' => (int)$asset->get('user_id'),
                'name' => (string)$asset->get('name'),
                'description' => (string)$asset->get('description'),
                'created' => $this->formatTimestamp($asset->get('created')),
                'modified' => $this->formatTimestamp($asset->get('modified')),
                'attachment_count' => $attachmentCountByAssetId[$assetId] ?? 0,
                'download_url' => Router::url([
                    'plugin' => 'DigitalAssetManager',
                    'controller' => 'Assets',
                    'action' => 'download',
                    $assetId,
                ]),
                'preview_url' => Router::url([
                    'plugin' => 'DigitalAssetManager',
                    'controller' => 'Assets',
                    'action' => 'preview',
                    $assetId,
                ]),
            ];
        }

        $totalPages = $total > 0 ? (int)ceil($total / $searchOptions['limit']) : 0;

        return $this->jsonResponse([
            'results' => $results,
            'pagination' => [
                'total' => $total,
                'page' => $searchOptions['page'],
                'limit' => $searchOptions['limit'],
                'total_pages' => $totalPages,
                'has_previous' => $searchOptions['page'] > 1,
                'has_next' => $searchOptions['page'] < $totalPages,
            ],
            'filters' => [
                'q' => $searchOptions['q'],
                'asset_type_id' => $searchOptions['assetTypeId'],
                'owner_id' => $searchOptions['ownerId'],
                'extension' => $searchOptions['extension'],
                'mime_type' => $searchOptions['mimeType'],
                'created_from' => $searchOptions['createdFrom'],
                'created_to' => $searchOptions['createdTo'],
                'attached' => $searchOptions['attached'],
                'sort' => $searchOptions['sort'],
            ],
        ]);
    }

    public function usage(int $id): Response
    {
        $this->request->allowMethod(['get']);

        $asset = $this->Assets->get($id);
        $this->assertCanAccessAsset((int)$asset->get('user_id'), $id);

        $attachmentsTable = $this->fetchTable('DigitalAssetManager.Attachments');
        if (!$attachmentsTable instanceof AttachmentsTable) {
            throw new InternalErrorException('Invalid Attachments table configuration.');
        }

        $attachmentRows = $attachmentsTable
            ->find('whereUsed', ['asset_id' => $id])
            ->select(['id', 'model', 'foreign_key', 'type', 'active', 'created', 'modified'])
            ->all()
            ->toList();

        $usage = [];
        $byModel = [];
        foreach ($attachmentRows as $attachmentRow) {
            $modelRaw = (string)($attachmentRow->get('model') ?? '');
            $model = AttachmentsTable::normalizeAttachmentModel($modelRaw) ?? $modelRaw;
            $foreignKey = (int)$attachmentRow->get('foreign_key');

            $usage[] = [
                'id' => (int)$attachmentRow->get('id'),
                'model' => $model,
                'foreign_key' => $foreignKey,
                'type' => (string)($attachmentRow->get('type') ?? ''),
                'active' => (bool)$attachmentRow->get('active'),
                'created' => $this->formatTimestamp($attachmentRow->get('created')),
                'modified' => $this->formatTimestamp($attachmentRow->get('modified')),
            ];

            if (!isset($byModel[$model])) {
                $byModel[$model] = 0;
            }
            $byModel[$model]++;
        }
        ksort($byModel);

        return $this->jsonResponse([
            'asset_id' => $id,
            'count' => count($usage),
            'by_model' => $byModel,
            'usage' => $usage,
        ]);
    }

    protected function currentUserId(): ?int
    {
        if (!isset($this->UserAuth) || !method_exists($this->UserAuth, 'getUserId')) {
            return null;
        }

        $userId = $this->UserAuth->getUserId();
        if (is_int($userId)) {
            return $userId;
        }
        if (is_string($userId) && ctype_digit($userId)) {
            return (int)$userId;
        }

        return null;
    }

    protected function isCurrentUserAdmin(): bool
    {
        if (!isset($this->UserAuth) || !method_exists($this->UserAuth, 'isAdmin')) {
            return false;
        }

        return (bool)$this->UserAuth->isAdmin();
    }

    protected function hasValidSignedAccess(int $assetId): bool
    {
        $expRaw = $this->request->getQuery('exp');
        $sig = (string)$this->request->getQuery('sig', '');
        if (!is_string($expRaw) && !is_int($expRaw)) {
            return false;
        }
        if (!is_int($expRaw) && !ctype_digit((string)$expRaw)) {
            return false;
        }

        $exp = (int)$expRaw;
        if ($exp <= 0 || $sig === '') {
            return false;
        }

        $signer = $this->signedAssetUrlService();

        return $signer->verifySignature($assetId, $exp, $sig);
    }

    protected function signedAssetUrlService(): SignedAssetUrlService
    {
        $secret = (string)Configure::read('Security.salt', '');
        if ($secret === '') {
            throw new InternalErrorException('Security.salt is required for signed URLs.');
        }

        return new SignedAssetUrlService($secret);
    }

    /**
     * @return array{absolutePath:string, filename:string, mimeType:string, filesize:?int}
     */
    protected function resolveStoredFileContext(int $assetId): array
    {
        $fileStorageTable = $this->fetchTable('DigitalAssetManager.FileStorage');
        if (!$fileStorageTable instanceof FileStorageTable) {
            throw new InternalErrorException('Invalid FileStorage table configuration.');
        }

        $fileStorageRow = $fileStorageTable
            ->find('forAsset', ['asset_id' => $assetId])
            ->first();
        if ($fileStorageRow === null) {
            throw new NotFoundException('No storage row found for this asset.');
        }

        $adapter = (string)($fileStorageRow->get('adapter') ?? '');
        if ($adapter !== '' && $adapter !== FileStorageTable::ADAPTER_LOCAL) {
            throw new ForbiddenException('Only local storage adapter is supported for direct file serving.');
        }

        $storageRoot = (string)Configure::read(
            'DigitalAssetManager.privateStorageRoot',
            ROOT . DIRECTORY_SEPARATOR . 'file_storage'
        );
        if (!is_dir($storageRoot)) {
            throw new InternalErrorException(sprintf(
                'Configured private storage root does not exist: %s',
                $storageRoot
            ));
        }

        $pathResolver = new StoragePathResolver();
        $absolutePath = $pathResolver->buildAbsolutePath(
            $storageRoot,
            (string)($fileStorageRow->get('path') ?? ''),
            (string)($fileStorageRow->get('filename') ?? '')
        );

        if (!is_file($absolutePath) || !is_readable($absolutePath)) {
            throw new NotFoundException('Stored file is missing or unreadable on disk.');
        }

        $filesize = $fileStorageRow->get('filesize');
        if (!is_int($filesize) || $filesize < 0) {
            $filesize = null;
        }

        return [
            'absolutePath' => $absolutePath,
            'filename' => (string)$fileStorageRow->get('filename'),
            'mimeType' => (string)($fileStorageRow->get('mime_type') ?? ''),
            'filesize' => $filesize,
        ];
    }

    protected function assertCanAccessAsset(int $ownerId, int $assetId): void
    {
        if ($this->hasValidSignedAccess($assetId)) {
            return;
        }

        $currentUserId = $this->currentUserId();
        $isAdmin = $this->isCurrentUserAdmin();
        $policy = new AssetAccessPolicy();
        if (!$policy->canDownloadOriginal($currentUserId, $isAdmin, $ownerId)) {
            throw new ForbiddenException('You are not allowed to access this asset.');
        }
    }

    protected function formatTimestamp(mixed $value): string
    {
        if (is_object($value) && method_exists($value, 'format')) {
            return (string)$value->format(DATE_ATOM);
        }

        if (is_string($value)) {
            return $value;
        }

        return '';
    }

    /**
     * @param array<string, mixed> $payload
     */
    protected function jsonResponse(array $payload): Response
    {
        $json = json_encode($payload);
        if ($json === false) {
            throw new InternalErrorException('Failed to encode JSON response.');
        }

        return $this->response
            ->withType('application/json')
            ->withStringBody($json);
    }
}
