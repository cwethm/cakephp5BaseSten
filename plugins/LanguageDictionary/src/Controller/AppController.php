<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use App\Controller\AppController as BaseController;
use App\View\AppView;
use Cake\Datasource\EntityInterface;
use Cake\Event\EventInterface;
use Cake\Http\Exception\BadRequestException;
use Cake\Http\Response;
use Cake\Routing\Router;
use Cake\Utility\Inflector;
use LanguageDictionary\Http\ResponseModeResolver;
use LanguageDictionary\Service\EditorWriteResult;
use LemonTools\Presentation\FragmentResponse;
use LemonTools\Presentation\FragmentResponseComposer;
use stdClass;
use Throwable;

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

        // Integrity failures (tampered or expired protected fields) are a 400 in every
        // debug mode, never a 409 conflict, and never echo the submitted draft.
        $this->FormProtection->setConfig(
            'validationFailureCallback',
            fn(BadRequestException $exception): Response => $this->integrityFailureResponse(),
        );

        // Runs before UserAuth's startup check, whose redirect does not stop the action and
        // whose Ajax answers exit the process. A denial here ends the request before any write.
        $this->getEventManager()->on(
            'Controller.startup',
            ['priority' => 1],
            function (EventInterface $event): void {
                $response = $this->accessFailureResponse();
                if ($response !== null) {
                    $event->setResult($response);
                    $event->stopPropagation();
                }
            },
        );

        // Runs after the access and form-integrity checks (component priority 10), which keep
        // precedence, and before any record lookup or write.
        $this->getEventManager()->on(
            'Controller.startup',
            ['priority' => 20],
            function (EventInterface $event): void {
                if ($event->isStopped() || $event->getResult() instanceof Response) {
                    return;
                }
                if (ResponseModeResolver::resolve($this->request) === null) {
                    $event->setResult(
                        $this->failureEnvelope(400, 'bad_request', __('Unsupported or conflicting response mode.')),
                    );
                    $event->stopPropagation();
                }
            },
        );
    }

    /**
     * Decides the sign-in and permission outcome before the action runs.
     *
     * Returns null when the request may continue. Legacy Ajax callers that did not ask for
     * fragment responses keep Usermgmt's own answers.
     */
    protected function accessFailureResponse(): ?Response
    {
        $request = $this->request;
        if (
            !empty($request->getParam('requested'))
            || defined('CRON_DISPATCHER')
            || $request->getAttribute('authentication') !== null
            || !$this->components()->has('UserAuth')
        ) {
            return null;
        }

        /** @var \Usermgmt\Controller\Component\UserAuthComponent $userAuth */
        $userAuth = $this->components()->get('UserAuth');
        $fragment = $this->prefersFragmentResponse();
        if (!$userAuth->isLogged()) {
            if ($this->guestMayUseAction()) {
                return null;
            }
            if ($fragment) {
                return $this->failureEnvelope(
                    401,
                    'session',
                    __('Your session has ended. Sign in again, then reload the form.'),
                );
            }
            if ($request->is('ajax')) {
                return null;
            }

            return $this->redirect($userAuth->getUnauthenticatedRedirectUrl());
        }

        if ($userAuth->isAllowedUserAccess()) {
            return null;
        }
        $message = __('You do not have permission to do this.');
        if ($fragment) {
            return $this->failureEnvelope(403, 'forbidden', $message);
        }
        if ($request->is('ajax')) {
            return null;
        }

        return $this->failurePage(403, 'access_denied', $message);
    }

    /**
     * Whether a signed-out visitor may use the current action.
     */
    protected function guestMayUseAction(): bool
    {
        $request = $this->request;
        $prefix = $request->getParam('prefix');

        /** @var \Usermgmt\Model\Table\UserGroupsTable $userGroups */
        $userGroups = $this->fetchTable('Usermgmt.UserGroups');

        return (bool)$userGroups->isGuestAccess(
            Inflector::camelize((string)$request->getParam('controller')),
            (string)$request->getParam('action'),
            $request->getParam('plugin'),
            empty($prefix) ? null : strtolower(Inflector::camelize((string)$prefix)),
        );
    }

    /**
     * Builds the 404 response for a missing record or one outside the requested parent.
     */
    protected function unavailableResponse(): Response
    {
        $message = __('This item is unavailable.');
        if ($this->prefersFragmentResponse()) {
            return $this->failureEnvelope(404, 'not_found', $message);
        }

        return $this->failurePage(404, 'unavailable', $message);
    }

    /**
     * Builds a terminal fragment failure: no fields, no fragments, no submitted values.
     */
    protected function failureEnvelope(int $status, string $kind, string $message): Response
    {
        return $this->response
            ->withStatus($status)
            ->withType('application/json')
            ->withStringBody((string)json_encode([
                'success' => false,
                'kind' => $kind,
                'message' => $message,
                'errors' => new stdClass(),
                'fragments' => [],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }

    /**
     * Renders a plain-mode failure page from templates/Error.
     */
    protected function failurePage(int $status, string $template, string $message): Response
    {
        $this->viewBuilder()
            ->setTemplatePath('Error')
            ->setTemplate($template);
        $this->set(['message' => $message]);

        return $this->render()->withStatus($status);
    }

    /**
     * Builds the 400 response for a FormProtection integrity failure.
     */
    protected function integrityFailureResponse(): Response
    {
        $message = __('This form has expired or was changed. Reload it and try again.');

        if ($this->prefersFragmentResponse()) {
            return $this->failureEnvelope(400, 'integrity', $message);
        }

        $this->viewBuilder()
            ->setTemplatePath('Error')
            ->setTemplate('integrity_failure');
        $this->set([
            'message' => $message,
            'reloadUrl' => $this->integrityReloadUrl(),
        ]);

        return $this->render()->withStatus(400);
    }

    /**
     * Reverse-routes the GET form for the current action, falling back to the request path.
     */
    protected function integrityReloadUrl(): string
    {
        $request = $this->request;
        $params = [
            'plugin' => $request->getParam('plugin'),
            'controller' => $request->getParam('controller'),
            'action' => $request->getParam('action'),
            '_method' => 'GET',
        ];
        $routeElements = array_diff_key(
            (array)$request->getAttribute('params'),
            array_flip([
                'plugin', 'controller', 'action', 'pass', '_matchedRoute',
                '_method', '_ext', 'isAjax', '_Token', '_csrfToken',
            ]),
        );
        $hasNamedElements = false;
        foreach ($routeElements as $key => $value) {
            if (is_string($key) && is_scalar($value)) {
                $params[$key] = (string)$value;
                $hasNamedElements = true;
            }
        }
        if (!$hasNamedElements) {
            foreach ((array)$request->getParam('pass') as $value) {
                $params[] = $value;
            }
        }

        try {
            return Router::url($params);
        } catch (Throwable) {
            return $request->getPath();
        }
    }

    /**
     * prefersFragmentResponse method.
     */
    protected function prefersFragmentResponse(): bool
    {
        return ResponseModeResolver::isFragment($this->request);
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
