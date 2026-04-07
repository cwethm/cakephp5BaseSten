<?= $this->Form->create($entity, ['id' => 'addNewRowForm']) ?>
<?= $this->Form->control('field1') ?>
<?= $this->Form->control('field2') ?>
<button type="submit" class="btn btn-primary">Save</button>
<?= $this->Form->end() ?>
