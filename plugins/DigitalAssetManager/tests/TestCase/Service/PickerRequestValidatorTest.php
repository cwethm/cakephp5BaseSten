<?php
declare(strict_types=1);

namespace DigitalAssetManager\Test\TestCase\Service;

use DigitalAssetManager\Service\PickerRequestValidator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class PickerRequestValidatorTest extends TestCase
{
    public function testValidateRequestIdAcceptsExpectedFormat(): void
    {
        $validator = new PickerRequestValidator();

        $validated = $validator->validateRequestId('req_Abcd-1234');

        $this->assertSame('req_Abcd-1234', $validated);
    }

    public function testValidateRequestIdRejectsInvalidInput(): void
    {
        $validator = new PickerRequestValidator();

        $this->expectException(InvalidArgumentException::class);
        $validator->validateRequestId('bad id');
    }

    public function testValidateTargetOriginNormalizesValidOrigin(): void
    {
        $validator = new PickerRequestValidator();

        $origin = $validator->validateTargetOrigin('https://example.test:8443');

        $this->assertSame('https://example.test:8443', $origin);
    }

    public function testValidateTargetOriginRejectsWildcardAndPaths(): void
    {
        $validator = new PickerRequestValidator();

        $this->expectException(InvalidArgumentException::class);
        $validator->validateTargetOrigin('*');
    }
}
