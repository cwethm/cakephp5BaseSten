<?php
namespace App\Utility;

use Cake\Controller\Controller;
use Cake\Http\Response;

class AjaxForm
{
    /**
     * Handle AJAX form submission.
     *
     * @param Controller $controller
     * @param object $entity
     * @param callable $onSuccess
     * @param callable|null $onError
     * @return Response|null
     */
    public static function handle(
        Controller $controller,
        $entity,
        callable $onSuccess,
        callable $onError = null
    ): ?Response {
        $request = $controller->getRequest();

        if ($request->is(['ajax', 'post', 'patch', 'put'])) {
            $entity = $controller->getTableLocator()
                ->get($entity->getSource())
                ->patchEntity($entity, $request->getData());

            if ($entity->hasErrors()) {
                $errors = $entity->getErrors();
                return $controller->response->withType('application/json')
                    ->withStringBody(json_encode([
                        'success' => false,
                        'errors' => $errors
                    ]));
            }

            $table = $controller->getTableLocator()->get($entity->getSource());
            if ($table->save($entity)) {
                return $controller->response->withType('application/json')
                    ->withStringBody(json_encode([
                        'success' => true,
                        'message' => 'Data successfully saved.',
                        'entity' => $entity,
                        'redirect' => $onSuccess($entity),
                    ]));
            }

            if ($onError) {
                return $onError($entity);
            }

            return $controller->response->withType('application/json')
                ->withStringBody(json_encode([
                    'success' => false,
                    'errors' => ['save' => 'Failed to save data.']
                ]));
        }

        return null;
    }
}
