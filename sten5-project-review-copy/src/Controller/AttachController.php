<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\Log\Log;

use Cake\Http\Exception\BadRequestException;
use Cake\Http\Exception\NotFoundException;
use Cake\ORM\Locator\LocatorAwareTrait;

class AttachController extends AppController
{
    use LocatorAwareTrait;

    public function initialize(): void
    {
        parent::initialize();
        $this->request->allowMethod(['post']); // 🔥 POST only!
    }

    /**
     * Universal Attach Action
     *
     * @param string $joinTable The table alias (example: Attachments, TagsArticles)
     */
      public function record(string $table)
    {
        $this->request->allowMethod(['post']);
        $data = $this->request->getData(); 

        // Validate fields
        if (empty($data['model']) || empty($data['foreign_key']) || empty($data['asset_id'])) {
            return $this->response->withStatus(400)->withStringBody('Missing parameters');
        }

        $Attachments = $this->fetchTable('DigitalAssetManager.Attachments');

        $attachment = $Attachments->newEntity([
            'model' => $data['model'],
            'foreign_key' => (int)$data['foreign_key'],
            'asset_id' => (int)$data['asset_id'],
            'type' => $data['type'] ?? null,
            'active' => true,
        ]);

        // if ($Attachments->save($attachment)) {
        //     return $this->response->withType('application/json')->withStringBody(json_encode(['success' => true]));
        // } 

        if (!$Attachments->save($attachment, ['validate' => false])) {
            Log::error('Attachment save failed', ['errors' => $attachment->getErrors(), 'data' => $data]);
            return $this->response->withStatus(500)->withStringBody('Failed to save attachment');
        }
return $this->response->withStringBody(json_encode(['success' => true]));
    }

}
