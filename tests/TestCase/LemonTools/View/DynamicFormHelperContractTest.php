<?php
declare(strict_types=1);

namespace App\Test\TestCase\LemonTools\View;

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
}
