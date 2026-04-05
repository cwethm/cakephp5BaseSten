<?php
namespace LanguageDictionary\Model\Behavior;

use ArrayObject;
use Cake\Datasource\EntityInterface;
use Cake\Event\Event;
use Cake\ORM\Behavior;
use Cake\ORM\Entity;
use Cake\ORM\Query;
use Cake\Utility\Text;
use Cake\I18n\Time;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;

class AttachableCoverBehavior extends Behavior
{
    protected $_defaultConfig = [
        'defaultdata' => [
        	'model' => 'Words',
	        'type' => 'WordMedia',
	        'active' => true,
    	],
    ];

    public function attachCoverMedia(EntityInterface $entity, ArrayObject $options)
    {
    	$attachmentsTable = TableRegistry::getTableLocator()->get('DigitalAssetManager.Attachments');
        $config = $this->config();
        $defactodato = $this->_defaultConfig['defaultdata'];
        $coverassids = [];if(!EMPTY($entity->sense->coverimg))
        {
        	$coverassids[] = $entity->sense->coverimg;
        }
        if(!EMPTY($entity->sense->coversnd))
        {
        	$coverassids[] = $entity->sense->coversnd;
        }
        foreach ( $coverassids as $thisass)
        {
	        $thiscover = $attachmentsTable->findOrCreate( [ 'asset_id'=>$thisass, 'foreign_key'=>$entity->id, 'model'=>'Words', 'type'=>'WordMedia'],
				function ($entity) use ($defactodato) { 
					$sentity->created = Time::now();
				}, ['checkRules' => false, 'validate' => false] );
   		}
    }

}
?>