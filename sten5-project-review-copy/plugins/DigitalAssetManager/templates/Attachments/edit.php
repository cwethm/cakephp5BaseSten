<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $attachment
 * @var string[]|\Cake\Collection\CollectionInterface $assets
 * @var string[]|\Cake\Collection\CollectionInterface $lexicalEntries
 * @var string[]|\Cake\Collection\CollectionInterface $senses
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $attachment->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $attachment->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Attachments'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="attachments form content">
            <?= $this->Form->create($attachment) ?>
            <fieldset>
                <legend><?= __('Edit Attachment') ?></legend>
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
