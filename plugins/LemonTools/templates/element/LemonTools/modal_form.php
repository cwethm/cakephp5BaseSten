<?php
echo $this->Form->create($entity, ['class' => 'modal-form']);

if (!empty($rdf_class)) {
    $presentationConfig['rdf_class'] ??= $rdf_class;
}

echo $this->DynamicForm->autoFields($presentationConfig, $entity);

echo $this->Form->button(__('Save'), ['class' => 'btn btn-primary']);
echo $this->Form->end();
?>
