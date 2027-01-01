<?php
declare(strict_types=1);

namespace LemonTools\Controller\Component;

use Cake\Controller\Component;
use Cake\Http\Response;
use LemonTools\Presentation\FragmentResponse;
use LemonTools\Presentation\FragmentResponseComposer;

class FragmentResponseComponent extends Component
{
    protected FragmentResponseComposer $composer;

    /**
     * initialize method.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->composer = new FragmentResponseComposer();
    }

    /**
     * prefersFragmentResponse method.
     */
    public function prefersFragmentResponse(): bool
    {
        $controller = $this->getController();

        return $this->composer->prefersFragmentResponse($controller->getRequest());
    }

    /**
     * response method.
     */
    public function response(FragmentResponse $payload, int $status = 200): Response
    {
        $controller = $this->getController();

        return $this->composer->withFragmentPayload($controller->getResponse(), $payload, $status);
    }
}
