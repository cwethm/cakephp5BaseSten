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
use DigitalAssetManager\Model\Table\FileStorageTable;
use DigitalAssetManager\Service\AssetAccessPolicy;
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
        $ownerId = (int)$asset->get('user_id');

        if (!$this->hasValidSignedAccess($id)) {
            $currentUserId = $this->currentUserId();
            $isAdmin = $this->isCurrentUserAdmin();
            $policy = new AssetAccessPolicy();
            if (!$policy->canDownloadOriginal($currentUserId, $isAdmin, $ownerId)) {
                throw new ForbiddenException('You are not allowed to download this asset.');
            }
        }

        $fileStorageTable = $this->fetchTable('DigitalAssetManager.FileStorage');
        if (!$fileStorageTable instanceof FileStorageTable) {
            throw new InternalErrorException('Invalid FileStorage table configuration.');
        }

        $fileStorageRow = $fileStorageTable
            ->find('forAsset', ['asset_id' => $id])
            ->first();
        if ($fileStorageRow === null) {
            throw new NotFoundException('No storage row found for this asset.');
        }

        $adapter = (string)($fileStorageRow->get('adapter') ?? '');
        if ($adapter !== '' && $adapter !== FileStorageTable::ADAPTER_LOCAL) {
            throw new ForbiddenException('Only local storage adapter is supported for direct download.');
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

        $downloadName = (string)$fileStorageRow->get('filename');
        $response = $this->response
            ->withFile($absolutePath, [
                'download' => true,
                'name' => $downloadName,
            ])
            ->withHeader('Cache-Control', 'private, max-age=60')
            ->withHeader('X-Content-Type-Options', 'nosniff');

        $mimeType = (string)($fileStorageRow->get('mime_type') ?? '');
        if ($mimeType !== '') {
            $response = $response->withType($mimeType);
        }

        $filesize = $fileStorageRow->get('filesize');
        if (is_int($filesize) && $filesize >= 0) {
            $response = $response->withHeader('Content-Length', (string)$filesize);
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
