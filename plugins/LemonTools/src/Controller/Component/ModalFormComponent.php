<?php
declare(strict_types=1);

namespace LemonTools\Controller\Component;

use Cake\Controller\Component;
use Cake\Controller\ComponentRegistry; 
use Cake\Http\Response;
use Cake\ORM\TableRegistry;

/**
 * 🍋 ModalFormComponent:
 * Used to simplify handling of AJAX-loaded modal forms
 */
class ModalFormComponent extends Component
{
    protected $_defaultConfig = [];

    /**
     * Handle AJAX create/update for a given table + entity
     */
    public function handleAjaxForm(string $modelAlias, ?int $id = null, array $data = []): Response
    {
        $controller = $this->getController();
        $request = $controller->getRequest();
        $table = TableRegistry::getTableLocator()->get($modelAlias);

        $entity = $id
            ? $table->get($id)
            : $table->newEmptyEntity();

        $entity = $table->patchEntity($entity, $data);

        if ($table->save($entity)) {
            return $controller->getResponse()->withType('application/json')->withStringBody(json_encode([
                'status' => 'success',
                'message' => 'Saved successfully!',
                'id' => $entity->id,
                'refreshTarget' => '#entity-list',
                'refreshUrl' => '/' . $controller->getRequest()->getParam('controller') . '/refresh/' . $entity->id,
            ]));
        }

        return $controller->getResponse()->withType('application/json')->withStringBody(json_encode([
            'status' => 'error',
            'message' => 'There were validation errors.',
            'errors' => $entity->getErrors()
        ]));
    }
}
