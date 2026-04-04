<?php
namespace DigitalAssetManager\View\Cell;

use Cake\View\Cell;
use Cake\Datasource\Paginator;

/**
 * BrowserList cell
 */
class BrowserListCell extends Cell
{

    /**
     * List of valid options that can be passed into this
     * cell's constructor.
     *
     * @var array
     */
    protected $_validCellOptions = [];

    /**
     * Default display method.
     *
     * @return void
     */
    public function display($id = mull)
    {
    	$this->set('folderid', $id);
	 }

}
