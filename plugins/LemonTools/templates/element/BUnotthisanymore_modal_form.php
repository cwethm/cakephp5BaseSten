<?php
echo $this->Form->create($entity, ['class' => 'modal-form']);
echo $this->DynamicForm->autoFields($modelAlias, $entity->toArray());
echo $this->Form->button(__('Save'), ['class' => 'btn btn-primary']);
echo $this->Form->end();
?>
