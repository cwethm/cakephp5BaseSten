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
    public function initialize()
    {
        parent::initialize();
        $this->loadComponent('Paginator');
        $components = array('Ajax.Ajax');

    }
    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */

    /**
     * View method
     *
     * @param string|null $id Dam id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function index($id = null)
    {
        $dam = $this->Dams->get($id, [
            'contain' => ['DamAssetTypes', 'Users', 'ParentDams',  'ParentDams', 'DamDocuments']
        ]);

        $this->set('dam', $dam);
        $this->set('_serialize', ['dam']);
    }


}
