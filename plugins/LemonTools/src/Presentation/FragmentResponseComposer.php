<?php
declare(strict_types=1);

namespace LemonTools\Presentation;

use Cake\Http\Response;
use Cake\Http\ServerRequest;

final class FragmentResponseComposer
{
    /**
     * prefersFragmentResponse method.
     */
    public function prefersFragmentResponse(ServerRequest $request): bool
    {
        $responseMode = (string)$request->getQuery('response_mode', '');
        if (strtolower($responseMode) === 'fragment') {
            return true;
        }

        $header = strtolower((string)$request->getHeaderLine('X-Sten-Response-Mode'));

        return $header === 'fragment';
    }

    /**
     * withFragmentPayload method.
     */
    public function withFragmentPayload(Response $response, FragmentResponse $payload, int $status = 200): Response
    {
        return $response
            ->withType('application/json')
            ->withStatus($status)
            ->withStringBody((string)json_encode($payload->toArray(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }
}
