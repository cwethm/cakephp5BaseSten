<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use App\Controller\AppController as BaseController;
use App\View\AppView;
use Cake\Datasource\EntityInterface;
use Cake\Http\Response;
use LanguageDictionary\Service\EditorWriteResult;
use LemonTools\Presentation\FragmentResponse;
use LemonTools\Presentation\FragmentResponseComposer;

/**
 * LanguageDictionary plugin base controller.
 *
 * All controllers in this plugin extend this class so plugin-wide
 * configuration (auth, layout, helpers) can be set in one place.
 */
class AppController extends BaseController
{
    /**
     * initialize method.
     */
    public function initialize(): void
    {
        parent::initialize();
    }

    /**
     * prefersFragmentResponse method.
     */
    protected function prefersFragmentResponse(): bool
    {
        $queryMode = strtolower((string)$this->request->getQuery('response_mode', ''));
        if ($queryMode === 'fragment') {
            return true;
        }

        return strtolower((string)$this->request->getHeaderLine('X-Sten-Response-Mode')) === 'fragment';
    }

    /**
     * composeFragmentResponse method.
     */
    protected function composeFragmentResponse(
        FragmentResponse $payload,
        int $status,
    ): Response {
        $composer = new FragmentResponseComposer();

        return $composer->withFragmentPayload($this->response, $payload, $status);
    }

    /**
     * buildStaleLockConflictResult method.
     *
     * @param array<string, mixed> $payload
     */
    protected function buildStaleLockConflictResult(
        EntityInterface $entity,
        array $payload,
        string $message = 'This record was changed by another editor.',
    ): ?EditorWriteResult {
        $submitted = $payload['lock_version'] ?? null;
        if ($submitted === null || $submitted === '' || !is_numeric($submitted)) {
            return null;
        }

        $current = $entity->get('lock_version');
        $currentVersion = is_numeric($current) ? (int)$current : 0;
        if ((int)$submitted === $currentVersion) {
            return null;
        }

        foreach ($payload as $field => $value) {
            if (is_string($field)) {
                $entity->set($field, $value);
            }
        }
        if ($currentVersion > 0) {
            $entity->set('lock_version', $currentVersion);
        }

        $entity->setError('lock_version', ['stale' => $message]);

        return EditorWriteResult::failure($entity, $message);
    }

    /**
     * @param array<string, string> $fieldTargetMap
     */
    protected function resolveFocusTarget(EntityInterface $entity, array $fieldTargetMap, ?string $fallback = null): ?string
    {
        foreach ($entity->getErrors() as $field => $errors) {
            if (!is_array($errors) || $errors === []) {
                continue;
            }

            $fieldName = (string)$field;

            return $fieldTargetMap[$fieldName] ?? $fallback;
        }

        return $fallback;
    }

    /**
     * @return array<string, list<string>>
     */
    protected function extractErrors(EntityInterface $entity): array
    {
        $errors = [];

        foreach ($entity->getErrors() as $field => $issues) {
            if (!is_array($issues)) {
                continue;
            }

            $messages = [];
            foreach ($issues as $value) {
                if (is_string($value)) {
                    $messages[] = $value;
                    continue;
                }
                if (!is_array($value)) {
                    continue;
                }
                foreach ($value as $nested) {
                    if (is_string($nested)) {
                        $messages[] = $nested;
                    }
                }
            }

            if ($messages !== []) {
                $errors[(string)$field] = $messages;
            }
        }

        return $errors;
    }

    /**
     * resolveFailureStatus method.
     */
    protected function resolveFailureStatus(EntityInterface $entity): int
    {
        foreach ($entity->getErrors() as $field => $issues) {
            if (!is_array($issues)) {
                continue;
            }

            if ((string)$field === 'lock_version') {
                return 409;
            }

            foreach ($issues as $code => $value) {
                if (is_string($code) && in_array($code, ['stale', 'lock_conflict', 'optimistic_lock', 'conflict'], true)) {
                    return 409;
                }
                if (is_array($value)) {
                    foreach (array_keys($value) as $nestedCode) {
                        if (is_string($nestedCode) && in_array($nestedCode, ['stale', 'lock_conflict', 'optimistic_lock', 'conflict'], true)) {
                            return 409;
                        }
                    }
                }
            }
        }

        return 422;
    }

    /**
     * @param array<string, mixed> $viewVars
     */
    protected function renderPluginTemplate(string $templatePath, string $template, array $viewVars): string
    {
        $view = new AppView(
            $this->request,
            $this->response,
            $this->getEventManager(),
            [
                'plugin' => 'LanguageDictionary',
                'templatePath' => $templatePath,
                'template' => $template,
                'autoLayout' => false,
            ],
        );
        $view->set($viewVars);

        return $view->render();
    }

    /**
     * @param array<string, mixed> $viewVars
     */
    protected function renderPluginElement(string $element, array $viewVars): string
    {
        $view = new AppView(
            $this->request,
            $this->response,
            $this->getEventManager(),
            [
                'plugin' => 'LanguageDictionary',
                'autoLayout' => false,
            ],
        );
        $view->set($viewVars);

        return $view->element($element, $viewVars);
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildResource(EntityInterface $entity, string $type): array
    {
        $id = $entity->get('id');

        return [
            'type' => $type,
            'id' => is_numeric($id) ? (int)$id : null,
            'lockVersion' => is_numeric($entity->get('lock_version')) ? (int)$entity->get('lock_version') : null,
        ];
    }
}
