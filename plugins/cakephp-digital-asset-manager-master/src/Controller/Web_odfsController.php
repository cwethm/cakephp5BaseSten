<?php
namespace DigitalAssetManager\Controller;

use DigitalAssetManager\Controller\AppController;

/**
 * Dams Controller
 *
 * @property \DigitalAssetManager\Model\Table\DamsTable $Dams
 */
class Web_odfsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Paginator');
        $components = array('Ajax.Ajax');

    }
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */

    /**
     * View method
     *
     * @param string|null $id Dam id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function index($id = null)
    {
        $dam = $this->Dams->get($id, [
            'contain' => ['DamAssetTypes', 'Users', 'ParentDams',  'ParentDams', 'DamDocuments']
        ]);

        $this->set('dam', $dam);
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'dam' already set
    }


}
