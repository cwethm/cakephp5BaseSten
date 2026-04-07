<?php
declare(strict_types=1);

namespace DigitalAssetManager\Controller\Component\Traits;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\Http\Exception\NotFoundException;

/**
 * Trait to add attachment detach functionality to any controller using AttachableBehavior
 */
trait AttachmentDetachTrait
{
    /**
     * Detach (unassociate) an attachment by ID
     *
     * @param int|null $id Attachment ID
     * @return \Cake\Http\Response|null
     */
    public function detach(?int $id = null)
    {
        $attachmentsTable = $this->fetchTable('DigitalAssetManager.Attachments');

        try {
            $attachment = $attachmentsTable->get($id);

            if ($attachmentsTable->delete($attachment)) {
                $this->Flash->success(__('The attachment has been removed.'));
            } else {
                $this->Flash->error(__('The attachment could not be removed.'));
            }
        } catch (RecordNotFoundException $e) {
            throw new NotFoundException(__('Attachment not found.'));
        }

        return $this->redirect($this->referer());
    }
}
