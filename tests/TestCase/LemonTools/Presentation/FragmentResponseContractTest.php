<?php
declare(strict_types=1);

namespace App\Test\TestCase\LemonTools\Presentation;

use Cake\Http\Response;
use Cake\Http\ServerRequest;
use Cake\TestSuite\TestCase;
use InvalidArgumentException;
use LemonTools\Presentation\FragmentResponse;
use LemonTools\Presentation\FragmentResponseComposer;
use LemonTools\Presentation\FragmentSpec;

class FragmentResponseContractTest extends TestCase
{
    public function testFragmentSpecRejectsBlankRequiredFields(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('FragmentSpec key, target, and mode must be non-empty strings.');

        new FragmentSpec('   ', '#representation-modal-body', 'replace-inner', '<div></div>');
    }

    public function testFragmentResponseToArrayIncludesRequiredEnvelopeFieldsWhenOptionalDataIsMissing(): void
    {
        $payload = new FragmentResponse(
            success: false,
            kind: 'validation',
            message: 'Please correct the highlighted fields.',
        );

        $asArray = $payload->toArray();

        foreach (['success', 'kind', 'message', 'resource', 'fragments', 'state', 'errors', 'warnings'] as $field) {
            $this->assertArrayHasKey($field, $asArray);
        }

        $this->assertSame([], $asArray['resource']);
        $this->assertSame([], $asArray['fragments']);
        $this->assertSame(['closeModal' => false, 'focusTarget' => null], $asArray['state']);
        $this->assertSame([], $asArray['errors']);
        $this->assertSame([], $asArray['warnings']);
    }

    public function testFragmentResponseToArraySerializesFragmentSpecsWithRequiredFields(): void
    {
        $payload = new FragmentResponse(
            success: true,
            kind: 'success',
            message: 'Saved.',
            resource: ['type' => 'form-representation', 'id' => 7, 'lockVersion' => 3],
            fragments: [
                new FragmentSpec('representation-form', '#representation-modal-body', 'replace-inner', '<form id="representation-form"></form>'),
            ],
            state: ['closeModal' => true, 'focusTarget' => '#representation-7'],
            warnings: [
                ['code' => 'legacy_alias', 'path' => 'resource.id', 'message' => 'Compatibility alias in use.'],
            ],
        );

        $asArray = $payload->toArray();

        $this->assertCount(1, $asArray['fragments']);
        $fragment = $asArray['fragments'][0];
        foreach (['key', 'target', 'mode', 'html'] as $field) {
            $this->assertArrayHasKey($field, $fragment);
        }
        $this->assertSame('representation-form', $fragment['key']);
        $this->assertSame('#representation-modal-body', $fragment['target']);
        $this->assertSame('replace-inner', $fragment['mode']);
    }

    public function testComposerPrefersFragmentOnlyForFragmentQueryOrHeaderAndSupportsPlainFallback(): void
    {
        $composer = new FragmentResponseComposer();

        $queryFragmentRequest = new ServerRequest(['query' => ['response_mode' => 'fragment']]);
        $this->assertTrue($composer->prefersFragmentResponse($queryFragmentRequest));

        $headerFragmentRequest = (new ServerRequest())->withHeader('X-Sten-Response-Mode', 'fragment');
        $this->assertTrue($composer->prefersFragmentResponse($headerFragmentRequest));

        $plainRequest = new ServerRequest(['query' => ['response_mode' => 'plain']]);
        $this->assertFalse($composer->prefersFragmentResponse($plainRequest));
    }

    public function testComposerWritesJsonPayloadAndStatus(): void
    {
        $composer = new FragmentResponseComposer();
        $response = new Response();
        $payload = new FragmentResponse(
            success: false,
            kind: 'conflict',
            message: 'This record was changed by another editor.',
            resource: ['type' => 'form-representation', 'id' => 1, 'lockVersion' => 2],
            fragments: [
                new FragmentSpec('conflict-form', '#representation-modal-body', 'replace-inner', '<div id="representation-conflict-summary"></div>'),
            ],
            state: ['closeModal' => false, 'focusTarget' => '#representation-conflict-summary'],
            errors: ['lock_version' => ['This record was changed by another editor.']],
        );

        $jsonResponse = $composer->withFragmentPayload($response, $payload, 409);

        $this->assertSame(409, $jsonResponse->getStatusCode());
        $this->assertStringStartsWith('application/json', $jsonResponse->getHeaderLine('Content-Type'));

        $decoded = json_decode((string)$jsonResponse->getBody(), true);
        $this->assertIsArray($decoded);
        $this->assertSame('conflict', $decoded['kind'] ?? null);
        $this->assertSame('conflict-form', $decoded['fragments'][0]['key'] ?? null);
    }
}
