<?php
declare(strict_types=1);

namespace DigitalAssetManager\Test\TestCase\Controller;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use DigitalAssetManager\Controller\AssetsController;

/**
 * DigitalAssetManager\Controller\AssetsController Test Case
 *
 * @uses \DigitalAssetManager\Controller\AssetsController
 */
class AssetsControllerTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'plugin.DigitalAssetManager.Assets',
        'plugin.DigitalAssetManager.Attachments',
        'plugin.DigitalAssetManager.AssetMetadata',
    ];

    /**
     * Test index method
     *
     * @return void
     * @uses \DigitalAssetManager\Controller\AssetsController::index()
     */
    public function testIndex(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test view method
     *
     * @return void
     * @uses \DigitalAssetManager\Controller\AssetsController::view()
     */
    public function testView(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test add method
     *
     * @return void
     * @uses \DigitalAssetManager\Controller\AssetsController::add()
     */
    public function testAdd(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test edit method
     *
     * @return void
     * @uses \DigitalAssetManager\Controller\AssetsController::edit()
     */
    public function testEdit(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test delete method
     *
     * @return void
     * @uses \DigitalAssetManager\Controller\AssetsController::delete()
     */
    public function testDelete(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
