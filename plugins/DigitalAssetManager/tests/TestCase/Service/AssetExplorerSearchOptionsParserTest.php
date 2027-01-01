<?php
declare(strict_types=1);

namespace DigitalAssetManager\Test\TestCase\Service;

use DigitalAssetManager\Service\AssetExplorerSearchOptionsParser;
use PHPUnit\Framework\TestCase;

class AssetExplorerSearchOptionsParserTest extends TestCase
{
    public function testParseReturnsExpectedDefaults(): void
    {
        $parser = new AssetExplorerSearchOptionsParser();

        $result = $parser->parse([]);

        $this->assertSame('', $result['q']);
        $this->assertNull($result['assetTypeId']);
        $this->assertNull($result['ownerId']);
        $this->assertSame('', $result['extension']);
        $this->assertSame('', $result['mimeType']);
        $this->assertNull($result['createdFrom']);
        $this->assertNull($result['createdTo']);
        $this->assertSame(AssetExplorerSearchOptionsParser::ATTACHED_ANY, $result['attached']);
        $this->assertSame('modified_desc', $result['sort']);
        $this->assertSame(['Assets.modified' => 'DESC'], $result['orderBy']);
        $this->assertSame(1, $result['page']);
        $this->assertSame(25, $result['limit']);
        $this->assertSame(0, $result['offset']);
    }

    public function testParseNormalizesAndClampsInvalidValues(): void
    {
        $parser = new AssetExplorerSearchOptionsParser();

        $result = $parser->parse([
            'q' => '  recording  ',
            'asset_type_id' => 'x9',
            'owner_id' => '-2',
            'extension' => ' MP3 ',
            'mime_type' => ' Audio/MPEG ',
            'created_from' => '2025-11-40',
            'created_to' => 'not-a-date',
            'attached' => 'unexpected',
            'sort' => 'unknown',
            'page' => '-5',
            'limit' => '9999',
        ]);

        $this->assertSame('recording', $result['q']);
        $this->assertNull($result['assetTypeId']);
        $this->assertNull($result['ownerId']);
        $this->assertSame('mp3', $result['extension']);
        $this->assertSame('audio/mpeg', $result['mimeType']);
        $this->assertNull($result['createdFrom']);
        $this->assertNull($result['createdTo']);
        $this->assertSame(AssetExplorerSearchOptionsParser::ATTACHED_ANY, $result['attached']);
        $this->assertSame('modified_desc', $result['sort']);
        $this->assertSame(1, $result['page']);
        $this->assertSame(100, $result['limit']);
        $this->assertSame(0, $result['offset']);
    }

    public function testParseAcceptsAllowedFiltersAndComputesOffset(): void
    {
        $parser = new AssetExplorerSearchOptionsParser();

        $result = $parser->parse([
            'asset_type_id' => '17',
            'owner_id' => '29',
            'extension' => 'wav',
            'mime_type' => 'audio/',
            'created_from' => '2024-01-02',
            'created_to' => '2024-05-06',
            'attached' => 'unattached',
            'sort' => 'name_asc',
            'page' => '3',
            'limit' => '10',
        ]);

        $this->assertSame(17, $result['assetTypeId']);
        $this->assertSame(29, $result['ownerId']);
        $this->assertSame('wav', $result['extension']);
        $this->assertSame('audio/', $result['mimeType']);
        $this->assertSame('2024-01-02', $result['createdFrom']);
        $this->assertSame('2024-05-06', $result['createdTo']);
        $this->assertSame(AssetExplorerSearchOptionsParser::UNATTACHED_ONLY, $result['attached']);
        $this->assertSame('name_asc', $result['sort']);
        $this->assertSame(['Assets.name' => 'ASC'], $result['orderBy']);
        $this->assertSame(3, $result['page']);
        $this->assertSame(10, $result['limit']);
        $this->assertSame(20, $result['offset']);
    }
}
