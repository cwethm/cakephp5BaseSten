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

    public function testHiddenControlRendersBasicHiddenInput(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->hiddenControl('name', 'Alice');

        $this->assertStringContainsString('<input', $result);
        $this->assertStringContainsString('type="hidden"', $result);
        $this->assertStringContainsString('name="name"', $result);
        $this->assertStringContainsString('value="Alice"', $result);
    }

    public function testHiddenControlPreservesBracketNotationForSubmittedName(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->hiddenControl('forms[0][name]', 'Root');

        $this->assertStringContainsString('name="forms[0][name]"', $result);
    }

    public function testHiddenControlUsesDeterministicDomIdByDefault(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->hiddenControl('forms[0][name]', 'Root');

        $this->assertStringContainsString('id="dynamic-form-forms-0-name"', $result);
    }

    public function testHiddenControlAllowsIdOverride(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->hiddenControl('forms[0][name]', 'Root', ['id' => 'custom-hidden-id']);

        $this->assertStringContainsString('id="custom-hidden-id"', $result);
    }

    public function testHiddenControlEscapesValue(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->hiddenControl('name', '<Alice & Bob>');

        $this->assertStringContainsString('value="&lt;Alice &amp; Bob&gt;"', $result);
    }

    public function testHiddenControlStringifiesNullValueAsEmptyString(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->hiddenControl('name', null);

        $this->assertStringContainsString('value=""', $result);
    }

    public function testHiddenControlStringifiesScalarNonStringValues(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertStringContainsString('value="42"', $helper->hiddenControl('count', 42));
        $this->assertStringContainsString('value="3.5"', $helper->hiddenControl('ratio', 3.5));
        $this->assertStringContainsString('value="1"', $helper->hiddenControl('active', true));
        $this->assertStringContainsString('value=""', $helper->hiddenControl('active', false));
    }

    public function testHiddenControlStringifiesNonScalarValuesAsJson(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->hiddenControl('meta', ['key' => 'value']);

        $this->assertStringContainsString('value="{&quot;key&quot;:&quot;value&quot;}"', $result);
    }

    public function testHiddenControlRejectsBlankFieldName(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->expectException(InvalidArgumentException::class);
        $helper->hiddenControl('   ', 'value');
    }

    public function testTextControlRendersBasicTextInput(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->textControl('name', 'Alice');

        $this->assertStringContainsString('<input', $result);
        $this->assertStringContainsString('type="text"', $result);
        $this->assertStringContainsString('name="name"', $result);
        $this->assertStringContainsString('id="dynamic-form-name"', $result);
        $this->assertStringContainsString('value="Alice"', $result);
    }

    public function testTextControlPreservesBracketNotationForSubmittedName(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->textControl('forms[0][name]', 'Root');

        $this->assertStringContainsString('name="forms[0][name]"', $result);
    }

    public function testTextControlUsesDeterministicDomIdByDefault(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->textControl('forms[0][name]', 'Root');

        $this->assertStringContainsString('id="dynamic-form-forms-0-name"', $result);
    }

    public function testTextControlAllowsIdOverride(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->textControl('forms[0][name]', 'Root', ['id' => 'custom-text-id']);

        $this->assertStringContainsString('id="custom-text-id"', $result);
    }

    public function testTextControlRendersClassOptionWhenProvided(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $withClass = $helper->textControl('name', 'Alice', ['class' => 'form-control']);
        $withoutClass = $helper->textControl('name', 'Alice');

        $this->assertStringContainsString('class="form-control"', $withClass);
        $this->assertStringNotContainsString('class=', $withoutClass);
    }

    public function testTextControlEscapesValue(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->textControl('name', '<Alice & Bob>');

        $this->assertStringContainsString('value="&lt;Alice &amp; Bob&gt;"', $result);
    }

    public function testTextControlStringifiesNullValueAsEmptyString(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->textControl('name', null);

        $this->assertStringContainsString('value=""', $result);
    }

    public function testTextControlStringifiesScalarNonStringValues(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertStringContainsString('value="42"', $helper->textControl('count', 42));
        $this->assertStringContainsString('value="3.5"', $helper->textControl('ratio', 3.5));
        $this->assertStringContainsString('value="1"', $helper->textControl('active', true));
        $this->assertStringContainsString('value=""', $helper->textControl('active', false));
    }

    public function testTextControlStringifiesNonScalarValuesAsJson(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->textControl('meta', ['key' => 'value']);

        $this->assertStringContainsString('value="{&quot;key&quot;:&quot;value&quot;}"', $result);
    }

    public function testTextControlRejectsBlankFieldName(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->expectException(InvalidArgumentException::class);
        $helper->textControl('   ', 'value');
    }

    public function testLabelForRendersBootstrapLabel(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->labelFor('name', 'Name');

        $this->assertStringContainsString('<label', $result);
        $this->assertStringContainsString('for="dynamic-form-name"', $result);
        $this->assertStringContainsString('class="form-label"', $result);
        $this->assertStringContainsString('>Name</label>', $result);
    }

    public function testLabelForUsesDeterministicDomIdForBracketNotation(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->labelFor('forms[0][name]', 'Name');

        $this->assertStringContainsString('for="dynamic-form-forms-0-name"', $result);
    }

    public function testLabelForEscapesLabelText(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->labelFor('name', '<Name & More>');

        $this->assertStringContainsString('>&lt;Name &amp; More&gt;</label>', $result);
    }

    public function testLabelForAllowsForOverride(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->labelFor('forms[0][name]', 'Name', ['for' => 'custom-target-id']);

        $this->assertStringContainsString('for="custom-target-id"', $result);
    }

    public function testLabelForAllowsClassOverride(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->labelFor('name', 'Name', ['class' => 'visually-hidden']);

        $this->assertStringContainsString('class="visually-hidden"', $result);
        $this->assertStringNotContainsString('form-label', $result);
    }

    public function testLabelForRejectsBlankFieldName(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->expectException(InvalidArgumentException::class);
        $helper->labelFor('   ', 'Name');
    }

    public function testLabelForRejectsBlankLabelText(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->expectException(InvalidArgumentException::class);
        $helper->labelFor('name', '   ');
    }

    public function testTextFieldRendersBootstrapFieldGroup(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->textField('name', 'Alice');

        $this->assertStringContainsString('<div class="mb-3">', $result);
        $this->assertStringContainsString('for="dynamic-form-name"', $result);
        $this->assertStringContainsString('class="form-label"', $result);
        $this->assertStringContainsString('name="name"', $result);
        $this->assertStringContainsString('id="dynamic-form-name"', $result);
        $this->assertStringContainsString('value="Alice"', $result);
        $this->assertStringContainsString('class="form-control"', $result);
    }

    public function testTextFieldUsesDeterministicIdsForBracketNotation(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->textField('forms[0][name]', 'Root');

        $this->assertStringContainsString('for="dynamic-form-forms-0-name"', $result);
        $this->assertStringContainsString('id="dynamic-form-forms-0-name"', $result);
        $this->assertStringContainsString('name="forms[0][name]"', $result);
    }

    public function testTextFieldDefaultsLabelFromLastSegment(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertStringContainsString('>Name</label>', $helper->textField('forms[0][name]', 'Root'));
        $this->assertStringContainsString('>Order index</label>', $helper->textField('order_index', '3'));
    }

    public function testTextFieldAllowsExplicitLabel(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->textField('name', 'Alice', ['label' => 'Full Name']);

        $this->assertStringContainsString('>Full Name</label>', $result);
    }

    public function testTextFieldEscapesExplicitLabel(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->textField('name', 'Alice', ['label' => '<Name & More>']);

        $this->assertStringContainsString('>&lt;Name &amp; More&gt;</label>', $result);
    }

    public function testTextFieldAppliesIdOverrideToLabelForAndInputId(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->textField('name', 'Alice', ['id' => 'custom-field-id']);

        $this->assertStringContainsString('for="custom-field-id"', $result);
        $this->assertStringContainsString('id="custom-field-id"', $result);
        $this->assertStringNotContainsString('dynamic-form-name', $result);
    }

    public function testTextFieldRendersHelpTextWithDeterministicIdAndAria(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->textField('name', 'Alice', ['help' => 'Use your <legal> name & surname']);

        $this->assertStringContainsString('id="dynamic-form-name-help"', $result);
        $this->assertStringContainsString('class="form-text"', $result);
        $this->assertStringContainsString('Use your &lt;legal&gt; name &amp; surname', $result);
        $this->assertStringContainsString('aria-describedby="dynamic-form-name-help"', $result);
    }

    public function testTextFieldOmitsHelpAndAriaWhenNoHelpProvided(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->textField('name', 'Alice');

        $this->assertStringNotContainsString('form-text', $result);
        $this->assertStringNotContainsString('aria-describedby', $result);
    }

    public function testTextFieldAddsRequiredAttributeWhenRequested(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $withRequired = $helper->textField('name', 'Alice', ['required' => true]);
        $withoutRequired = $helper->textField('name', 'Alice');

        $this->assertStringContainsString(' required', $withRequired);
        $this->assertStringNotContainsString(' required', $withoutRequired);
    }

    public function testTextFieldRejectsBlankFieldName(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->expectException(InvalidArgumentException::class);
        $helper->textField('   ', 'value');
    }

    public function testTextFieldRejectsBlankExplicitLabel(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->expectException(InvalidArgumentException::class);
        $helper->textField('name', 'Alice', ['label' => '   ']);
    }

    public function testTextFieldLabelForAlwaysMatchesInputId(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        foreach (['name', 'forms[0][name]', 'order_index'] as $field) {
            $result = $helper->textField($field, 'value');

            $this->assertSame(1, preg_match('/<label for="([^"]+)"/', $result, $forMatch));
            $this->assertSame(1, preg_match('/<input [^>]*id="([^"]+)"/', $result, $idMatch));
            $this->assertSame($forMatch[1], $idMatch[1]);
        }
    }

    public function testTextFieldIdOverrideAppliesToHelpIdAndAriaDescribedby(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->textField('name', 'Alice', [
            'id' => 'custom-field-id',
            'help' => 'Helpful hint',
        ]);

        $this->assertStringContainsString('id="custom-field-id-help"', $result);
        $this->assertStringContainsString('aria-describedby="custom-field-id-help"', $result);
        $this->assertStringNotContainsString('dynamic-form-name-help', $result);
    }

    public function testSelectControlRendersBasicSelect(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->selectControl('role', ['a' => 'Alpha', 'b' => 'Beta']);

        $this->assertStringContainsString('<select name="role" id="dynamic-form-role" class="form-select">', $result);
        $this->assertStringContainsString('</select>', $result);
    }

    public function testSelectControlRendersEscapedOptions(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->selectControl('role', ['<a&b>' => '<Alpha & Beta>']);

        $this->assertStringContainsString('<option value="&lt;a&amp;b&gt;">&lt;Alpha &amp; Beta&gt;</option>', $result);
    }

    public function testSelectControlMarksSelectedOption(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->selectControl('role', ['a' => 'Alpha', 'b' => 'Beta'], 'b');

        $this->assertStringContainsString('<option value="a">Alpha</option>', $result);
        $this->assertStringContainsString('<option value="b" selected>Beta</option>', $result);
    }

    public function testSelectControlRendersBlankOptionWhenEmptyProvided(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $withEmpty = $helper->selectControl('role', ['a' => 'Alpha'], null, ['empty' => '-- select role --']);
        $withoutEmpty = $helper->selectControl('role', ['a' => 'Alpha']);

        $this->assertStringContainsString('<option value="">-- select role --</option>', $withEmpty);
        $this->assertStringNotContainsString('value=""', $withoutEmpty);
    }

    public function testSelectControlPreservesBracketNotationForSubmittedName(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->selectControl('forms[0][role]', ['a' => 'Alpha']);

        $this->assertStringContainsString('name="forms[0][role]"', $result);
    }

    public function testSelectControlUsesDeterministicDomIdByDefault(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->selectControl('forms[0][role]', ['a' => 'Alpha']);

        $this->assertStringContainsString('id="dynamic-form-forms-0-role"', $result);
    }

    public function testSelectControlAllowsIdOverride(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->selectControl('role', ['a' => 'Alpha'], null, ['id' => 'custom-select-id']);

        $this->assertStringContainsString('id="custom-select-id"', $result);
    }

    public function testSelectControlRejectsBlankFieldName(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->expectException(InvalidArgumentException::class);
        $helper->selectControl('   ', ['a' => 'Alpha']);
    }

    public function testCheckboxControlRendersHiddenFallbackBeforeCheckbox(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->checkboxControl('active');

        $hiddenPosition = strpos($result, '<input type="hidden" name="active" value="0">');
        $checkboxPosition = strpos($result, 'type="checkbox"');

        $this->assertNotFalse($hiddenPosition);
        $this->assertNotFalse($checkboxPosition);
        $this->assertLessThan($checkboxPosition, $hiddenPosition);
    }

    public function testCheckboxControlRendersBootstrapCheckbox(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->checkboxControl('active');

        $this->assertStringContainsString('type="checkbox"', $result);
        $this->assertStringContainsString('name="active"', $result);
        $this->assertStringContainsString('value="1"', $result);
        $this->assertStringContainsString('id="dynamic-form-active"', $result);
        $this->assertStringContainsString('class="form-check-input"', $result);
    }

    public function testCheckboxControlIsUncheckedByDefault(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->checkboxControl('active');

        $this->assertStringNotContainsString(' checked', $result);
    }

    public function testCheckboxControlMarksCheckedWhenRequested(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->checkboxControl('active', true);

        $this->assertStringContainsString(' checked', $result);
    }

    public function testCheckboxControlPreservesBracketNotationForBothInputs(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->checkboxControl('forms[0][is_canonical]');

        $this->assertStringContainsString('<input type="hidden" name="forms[0][is_canonical]" value="0">', $result);
        $this->assertSame(2, substr_count($result, 'name="forms[0][is_canonical]"'));
        $this->assertStringContainsString('id="dynamic-form-forms-0-is_canonical"', $result);
    }

    public function testCheckboxControlAllowsIdOverride(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->checkboxControl('active', false, ['id' => 'custom-checkbox-id']);

        $this->assertStringContainsString('id="custom-checkbox-id"', $result);
    }

    public function testCheckboxControlAllowsCheckedValueOverride(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $result = $helper->checkboxControl('active', false, ['value' => 'yes']);

        $this->assertStringContainsString('value="yes"', $result);
        $this->assertStringContainsString('value="0"', $result);
    }

    public function testCheckboxControlRejectsBlankFieldName(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->expectException(InvalidArgumentException::class);
        $helper->checkboxControl('   ');
    }

    public function testViewContextCanaryRendersTextFieldThroughRegisteredHelper(): void
    {
        $view = new View();
        $view->loadHelper('LemonTools.DynamicForm');

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->DynamicForm;

        $this->assertInstanceOf(DynamicFormHelper::class, $helper);
        $this->assertSame($helper, $view->helpers()->get('DynamicForm'));
        $this->assertSame($view, $helper->getView());

        $result = $helper->textField('name', 'Alice', ['help' => 'Legal name']);

        $this->assertStringContainsString('<div class="mb-3">', $result);
        $this->assertStringContainsString('<label for="dynamic-form-name" class="form-label">Name</label>', $result);
        $this->assertStringContainsString('class="form-control"', $result);
        $this->assertStringContainsString('value="Alice"', $result);
        $this->assertStringContainsString('aria-describedby="dynamic-form-name-help"', $result);
        $this->assertStringContainsString('<div id="dynamic-form-name-help" class="form-text">Legal name</div>', $result);
    }

    public function testTextFieldMarkupContract(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $minimal = $helper->textField('name', 'Alice');

        $this->assertSame(
            '<div class="mb-3">'
                . '<label for="dynamic-form-name" class="form-label">Name</label>'
                . '<input type="text" name="name" value="Alice" id="dynamic-form-name" class="form-control">'
                . '</div>',
            $minimal,
        );

        $full = $helper->textField('user_name', 'Alice <"Smith">', [
            'help' => 'Your <legal> name',
            'required' => true,
        ]);

        $this->assertSame(
            '<div class="mb-3">'
                . '<label for="dynamic-form-user_name" class="form-label">User name</label>'
                . '<input type="text" name="user_name" value="Alice &lt;&quot;Smith&quot;&gt;"'
                . ' id="dynamic-form-user_name" class="form-control"'
                . ' aria-describedby="dynamic-form-user_name-help" required>'
                . '<div id="dynamic-form-user_name-help" class="form-text">Your &lt;legal&gt; name</div>'
                . '</div>',
            $full,
        );
    }

    /**
     * UX-S02 T14: bare-control composition needs invalid state, length limit and language on the text input.
     */
    public function testTextControlMarkupContractWithCompositionOptions(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertSame(
            '<input type="text" name="name" value="Alice" id="dynamic-form-name">',
            $helper->textControl('name', 'Alice'),
        );
        $this->assertSame(
            '<input type="text" name="name" value="Alice" id="dynamic-form-name">',
            $helper->textControl('name', 'Alice', ['aria-invalid' => false, 'maxlength' => 0, 'lang' => '']),
        );

        $this->assertSame(
            "<input type=\"text\" name=\"value\" value=\"\u{0294}a\u{0301} &lt;b&gt;\" id=\"representation-value\""
                . ' class="form-control is-invalid"'
                . ' aria-describedby="representation-value-error representation-value-help" required'
                . ' aria-invalid="true" maxlength="258" lang="x-&quot;q&quot;">',
            $helper->textControl('value', "\u{0294}a\u{0301} <b>", [
                'id' => 'representation-value',
                'class' => 'form-control is-invalid',
                'aria-describedby' => 'representation-value-error representation-value-help',
                'required' => true,
                'aria-invalid' => true,
                'maxlength' => 258,
                'lang' => 'x-"q"',
            ]),
        );
    }

    public function testTextControlRejectsInvalidMaxlength(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->expectException(InvalidArgumentException::class);
        $helper->textControl('name', 'Alice', ['maxlength' => '12" onfocus="x']);
    }

    public function testTextFieldContractIgnoresCompositionOptions(): void
    {
        $view = new View();

        /** @var \LemonTools\View\Helper\DynamicFormHelper $helper */
        $helper = $view->loadHelper('LemonTools.DynamicForm');

        $this->assertSame(
            '<div class="mb-3">'
                . '<label for="dynamic-form-name" class="form-label">Name</label>'
                . '<input type="text" name="name" value="Alice" id="dynamic-form-name" class="form-control">'
                . '</div>',
            $helper->textField('name', 'Alice', ['aria-invalid' => true, 'maxlength' => 5, 'lang' => 'shs']),
        );
    }
}
