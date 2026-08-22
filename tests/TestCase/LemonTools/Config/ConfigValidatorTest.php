<?php
declare(strict_types=1);

namespace App\Test\TestCase\LemonTools\Config;

use Cake\TestSuite\TestCase;
use InvalidArgumentException;
use LemonTools\Config\CompatibilityLayer;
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

    public function testValidateAndNormalizeIgnoresLegacyRdfConfig(): void
    {
        $validator = new ConfigValidator();

        $normalized = $validator->validateAndNormalize([
            'model' => 'LexicalEntries',
            'rdf' => [
                'class' => 'LegacyClass',
            ],
            'columns' => [
                'name' => ['label' => 'Canonical'],
            ],
        ]);

        $this->assertArrayNotHasKey('rdf', $normalized);
        $this->assertTrue($this->containsWarning($validator->getWarnings(), 'rdf is no longer supported'));
    }

    public function testValidateAndNormalizeRequiresColumns(): void
    {
        $validator = new ConfigValidator();

        $this->expectException(InvalidArgumentException::class);
        $validator->validateAndNormalize([
            'model' => 'LexicalEntries',
        ]);
    }

    public function testValidateAndNormalizeRejectsUnknownTopLevelKey(): void
    {
        $validator = new ConfigValidator();

        $this->expectException(InvalidArgumentException::class);
        $validator->validateAndNormalize([
            'model' => 'LexicalEntries',
            'unknownTopLevel' => true,
            'columns' => [
                'name' => ['label' => 'Canonical'],
            ],
        ]);
    }

    public function testValidateAndNormalizeRejectsUnknownColumnKey(): void
    {
        $validator = new ConfigValidator();

        $this->expectException(InvalidArgumentException::class);
        $validator->validateAndNormalize([
            'model' => 'LexicalEntries',
            'columns' => [
                'name' => [
                    'label' => 'Canonical',
                    'unknownColumnKey' => 'value',
                ],
            ],
        ]);
    }

    public function testValidateAndNormalizeRejectsDeprecatedTopLevelKeys(): void
    {
        $validator = new ConfigValidator();

        $this->expectException(InvalidArgumentException::class);
        $validator->validateAndNormalize([
            'model' => 'LexicalEntries',
            'contains' => ['Senses'],
            'columns' => [
                'name' => ['label' => 'Canonical'],
            ],
        ]);
    }

    public function testValidateAndNormalizeRejectsDeprecatedColumnAliasOptions(): void
    {
        $validator = new ConfigValidator();

        $this->expectException(InvalidArgumentException::class);
        $validator->validateAndNormalize([
            'model' => 'LexicalEntries',
            'columns' => [
                'name' => [
                    'label' => 'Canonical',
                    'options' => ['class' => 'badge bg-secondary'],
                ],
            ],
        ]);
    }

    public function testValidateAndNormalizeAcceptsCompatibilityAliasesAfterLayerNormalization(): void
    {
        $layer = new CompatibilityLayer();
        $validator = new ConfigValidator();

        $input = [
            'model' => 'LexicalEntries',
            'contains' => ['Senses'],
            'tableId' => 'LegacyTable',
            'columns' => [
                'name' => [
                    'label' => 'Canonical',
                    'options' => ['class' => 'badge bg-secondary'],
                    'type' => 'text',
                ],
            ],
        ];

        $normalized = $validator->validateAndNormalize($layer->apply($input));

        $this->assertSame('badge bg-secondary', $normalized['columns']['name']['formatterOptions']['class']);
        $this->assertSame('text', $normalized['columns']['name']['form']['type']);
    }

    public function testValidateAndNormalizeReturnsImmutableNormalizedCopy(): void
    {
        $validator = new ConfigValidator();
        $input = [
            'model' => 'LexicalEntries',
            'columns' => [
                'name' => ['label' => 'Canonical'],
            ],
        ];

        $inputBefore = $input;
        $normalizedA = $validator->validateAndNormalize($input);
        $normalizedB = $validator->validateAndNormalize($input);

        $normalizedA['columns']['name']['label'] = 'Mutated';

        $this->assertSame($inputBefore, $input);
        $this->assertSame('Canonical', $normalizedB['columns']['name']['label']);
    }

    /**
     * @param list<string> $warnings
     */
    private function containsWarning(array $warnings, string $fragment): bool
    {
        foreach ($warnings as $warning) {
            if (str_contains($warning, $fragment)) {
                return true;
            }
        }

        return false;
    }
}
