<?php
declare(strict_types=1);

namespace App\Test\TestCase\LemonTools\View;

use InvalidArgumentException;
use Cake\TestSuite\TestCase;
use Cake\View\View;
use LemonTools\View\Helper\DynamicFormHelper;

class DynamicFormHelperContractTest extends TestCase
{
    public function testActivePathHelperLoadsByPluginAlias(): void
    {
        $view = new View();

        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertInstanceOf(DynamicFormHelper::class, $helper);
    }

    public function testBootstrapIntrospectionMethodReturnsTrue(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertTrue($helper->isAvailable());
    }

    public function testNormalizeFieldNamePreservesSimpleNames(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertSame('name', $helper->normalizeFieldName('name'));
    }

    public function testNormalizeFieldNamePreservesDotNotation(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertSame('forms.0.name', $helper->normalizeFieldName('forms.0.name'));
    }

    public function testNormalizeFieldNameConvertsBracketNotationToDotNotation(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertSame('forms.0.name', $helper->normalizeFieldName('forms[0][name]'));
        $this->assertSame('translations.2.text', $helper->normalizeFieldName('translations[2][text]'));
    }

    public function testNormalizeFieldNameTrimsWhitespace(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertSame('forms.0.name', $helper->normalizeFieldName('  forms[0][name]  '));
    }

    public function testNormalizeFieldNameRejectsBlankValue(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->expectException(InvalidArgumentException::class);
        $helper->normalizeFieldName('   ');
    }

    public function testFieldPathSegmentsPreservesSingleSegment(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertSame(['name'], $helper->fieldPathSegments('name'));
    }

    public function testFieldPathSegmentsSplitsDotNotation(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertSame(['forms', '0', 'name'], $helper->fieldPathSegments('forms.0.name'));
    }

    public function testFieldPathSegmentsNormalizesBracketNotationBeforeSplitting(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertSame(['forms', '0', 'name'], $helper->fieldPathSegments('forms[0][name]'));
    }

    public function testFieldPathSegmentsIgnoresSurroundingWhitespace(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertSame(['forms', '0', 'name'], $helper->fieldPathSegments('  forms[0][name]  '));
    }

    public function testFieldPathSegmentsRejectsBlankValueThroughNormalization(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->expectException(InvalidArgumentException::class);
        $helper->fieldPathSegments('   ');
    }

    public function testFieldDomIdPreservesSingleSegment(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertSame('dynamic-form-name', $helper->fieldDomId('name'));
    }

    public function testFieldDomIdSplitsDotNotation(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertSame('dynamic-form-forms-0-name', $helper->fieldDomId('forms.0.name'));
    }

    public function testFieldDomIdNormalizesBracketNotationBeforeJoining(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertSame('dynamic-form-forms-0-name', $helper->fieldDomId('forms[0][name]'));
    }

    public function testFieldDomIdIgnoresSurroundingWhitespace(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertSame('dynamic-form-forms-0-name', $helper->fieldDomId('  forms[0][name]  '));
    }

    public function testFieldDomIdRejectsBlankValue(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->expectException(InvalidArgumentException::class);
        $helper->fieldDomId('   ');
    }
}
