<?php
declare(strict_types=1);

namespace DigitalAssetManager\Controller;

use App\Controller\AppController;
use Cake\Http\Exception\InternalErrorException;
use Cake\Http\Response;

/**
 * @property \DigitalAssetManager\Model\Table\AssetTypesTable $AssetTypes
 */
class AssetTypesController extends AppController
{
    public function index(): Response
    {
        $assetTypes = $this->paginate($this->AssetTypes->find());

        return $this->jsonResponse([
            'asset_types' => $assetTypes->toArray(),
        ]);
    }

    public function view(int $id): Response
    {
        $assetType = $this->AssetTypes->get($id);

        return $this->jsonResponse([
            'asset_type' => $assetType,
        ]);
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
