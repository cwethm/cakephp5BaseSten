<?php
namespace LanguageDictionary\Test\TestCase\Form;

use Cake\TestSuite\TestCase;
use LanguageDictionary\Form\IndexSearchForm;

/**
 * LanguageDictionary\Form\IndexSearchForm Test Case
 */
class IndexSearchFormTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \LanguageDictionary\Form\IndexSearchForm
     */
    public $IndexSearch;

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $this->IndexSearch = new IndexSearchForm();
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->IndexSearch);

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
