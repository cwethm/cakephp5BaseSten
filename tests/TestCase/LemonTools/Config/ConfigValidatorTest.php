<?php
declare(strict_types=1);

namespace App\Test\TestCase\LemonTools\Config;

use Cake\TestSuite\TestCase;
use InvalidArgumentException;
use LemonTools\Config\ConfigValidator;

class ConfigValidatorTest extends TestCase
{
    public function testValidateAndNormalizeRequiresModel(): void
    {
        $validator = new ConfigValidator();

        $this->expectException(InvalidArgumentException::class);
        $validator->validateAndNormalize([
            'columns' => [
                'name' => ['label' => 'Name'],
            ],
        ]);
    }

    public function testValidateAndNormalizeAppliesDefaults(): void
    {
        $validator = new ConfigValidator();

        $normalized = $validator->validateAndNormalize([
            'model' => 'LexicalEntries',
            'columns' => [
                'name' => ['label' => 'Canonical'],
            ],
        ]);

        $this->assertSame('table-responsive', $normalized['wrapperClass']);
        $this->assertSame('table table-striped table-bordered table-sm', $normalized['tableClass']);
        $this->assertSame('lexical_entries', $normalized['dataTableName']);
        $this->assertSame('LexicalEntries', $normalized['controller']);
        $this->assertTrue($normalized['columns']['name']['visible']);
        $this->assertFalse($normalized['columns']['name']['sortable']);
    }

    public function testValidateAndNormalizeRejectsUnknownFormatter(): void
    {
        $validator = new ConfigValidator();

        $this->expectException(InvalidArgumentException::class);
        $validator->validateAndNormalize([
            'model' => 'LexicalEntries',
            'columns' => [
                'name' => [
                    'label' => 'Canonical',
                    'formatter' => 'not_registered',
                ],
            ],
        ]);
    }

    public function testValidateAndNormalizeAcceptsKnownFormatter(): void
    {
        $validator = new ConfigValidator();

        $normalized = $validator->validateAndNormalize([
            'model' => 'LexicalEntries',
            'columns' => [
                'created' => [
                    'formatter' => 'date',
                    'formatterOptions' => ['format' => 'Y-m-d'],
                ],
            ],
        ]);

        $this->assertSame('date', $normalized['columns']['created']['formatter']);
    }
}
