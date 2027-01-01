<?php
declare(strict_types=1);

namespace DigitalAssetManager\Test\TestCase\Service;

use DigitalAssetManager\Service\PickerSelectionPayloadBuilder;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class PickerSelectionPayloadBuilderTest extends TestCase
{
    public function testBuildCreatesContractPayload(): void
    {
        $builder = new PickerSelectionPayloadBuilder();

        $payload = $builder->build('req-123', [10, 11, 10, 12]);

        $this->assertSame(1, $payload['version']);
        $this->assertSame('req-123', $payload['requestId']);
        $this->assertSame('assets.selected', $payload['type']);
        $this->assertSame([10, 11, 12], $payload['assetIds']);
    }

    public function testBuildRejectsEmptyRequestId(): void
    {
        $builder = new PickerSelectionPayloadBuilder();

        $this->expectException(InvalidArgumentException::class);
        $builder->build('   ', [1]);
    }

    public function testBuildRejectsInvalidAssetIds(): void
    {
        $builder = new PickerSelectionPayloadBuilder();

        $this->expectException(InvalidArgumentException::class);
        /** @phpstan-ignore-next-line intentional invalid input for test */
        $builder->build('req-1', [1, 0]);
    }
}
