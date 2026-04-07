<?php
namespace LanguageDictionary\Test\TestCase\Controller\Component;

use Cake\Controller\ComponentRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Controller\Component\LanguageToolComponent;

/**
 * LanguageDictionary\Controller\Component\LanguageToolComponent Test Case
 */
class LanguageToolComponentTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \LanguageDictionary\Controller\Component\LanguageToolComponent
     */
    public $LanguageTool;

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $registry = new ComponentRegistry();
        $this->LanguageTool = new LanguageToolComponent($registry);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->LanguageTool);

        parent::tearDown();
    }

    /**
     * Test initial setup
     *
     * @return void
     */
    public function testInitialization()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
