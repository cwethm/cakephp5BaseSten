<?php
namespace LanguageDictionary\View\Cell;

use Cake\View\Cell;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;

/**
 * LetterList cell
 */
class LetterListCell extends Cell
{
    /**
     * List of valid options that can be passed into this
     * cell's constructor.
     *
     * @var array
     */
    protected $_validCellOptions = [];

    /**
     * Initialization logic run at the end of object construction.
     *
     * @return void
     */
    public function initialize()
    {
    }

    /**
     * Default display method.
     *
     * @return void
     */
    public function display()
    {
		$entryTable = TableRegistry::getTableLocator()->get('LanguageDictionary.LexicalEntries');
        $distinctFirstLetters = $entryTable->find('firstLetters');
        $this->set('distinctFirstLetters', $distinctFirstLetters);
    }
}
