<?php
// src/Controller/AttachmentsController.php
namespace DigitalAssetManager\Controller;

use Cake\Http\Exception\NotFoundException;
use Cake\Http\Exception\BadRequestException;

class AttachmentsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('DigitalAssetManager.AttachManager');
        if ($this->request->accepts('json')) {
            $this->viewBuilder()->setOption('serialize', true);
        }
    }
    public function detach(string $joinTable, int $attachmentId)
    {
        $this->request->allowMethod(['post']);

        $attachmentTable = $this->fetchTable('DigitalAssetManager.' . $joinTable);
        $attachment = $attachmentTable->get($attachmentId);

        if (!$attachment) {
            throw new NotFoundException('Attachment not found.');
        }

        if ($this->AttachManager->detachAttachment($attachment)) {
            return $this->response->withType('application/json')
                ->withStringBody(json_encode(['success' => true]));
        } else {
            throw new BadRequestException('Failed to detach attachment.');
        }
    }


}
