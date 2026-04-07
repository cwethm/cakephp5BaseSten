<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $attachment
 * @var \Cake\Collection\CollectionInterface|string[] $assets
 * @var \Cake\Collection\CollectionInterface|string[] $lexicalEntries
 * @var \Cake\Collection\CollectionInterface|string[] $senses
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Attachments'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="attachments form content">
            <?= $this->Form->create($attachment) ?>
            <fieldset>
                <legend><?= __('Add Attachment') ?></legend>
                <?php
                    echo $this->Form->control('asset_id', ['options' => $assets]);
                    echo $this->Form->control('model');
                    echo $this->Form->control('foreign_key');
                    echo $this->Form->control('type');
                    echo $this->Form->control('active');
                    echo $this->Form->control('trashed', ['empty' => true]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
