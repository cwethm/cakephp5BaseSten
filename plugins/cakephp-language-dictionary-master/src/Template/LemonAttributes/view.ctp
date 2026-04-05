<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $lemonAttribute
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Lemon Attribute'), ['action' => 'edit', $lemonAttribute->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Lemon Attribute'), ['action' => 'delete', $lemonAttribute->id], ['confirm' => __('Are you sure you want to delete # {0}?', $lemonAttribute->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Lemon Attributes'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Lemon Attribute'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Lemon Value Sets'), ['controller' => 'LemonValueSets', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Lemon Value Set'), ['controller' => 'LemonValueSets', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Linguistic Descriptions'), ['controller' => 'LinguisticDescriptions', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Linguistic Description'), ['controller' => 'LinguisticDescriptions', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Linguistic Links'), ['controller' => 'LinguisticLinks', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Linguistic Link'), ['controller' => 'LinguisticLinks', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="lemonAttributes view large-9 medium-8 columns content">
    <h3><?= h($lemonAttribute->name) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Lemon Class') ?></th>
            <td><?= h($lemonAttribute->lemon_class) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Module') ?></th>
            <td><?= h($lemonAttribute->module) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Model Class') ?></th>
            <td><?= h($lemonAttribute->model_class) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Name') ?></th>
            <td><?= h($lemonAttribute->name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Type') ?></th>
            <td><?= h($lemonAttribute->type) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Entry Type') ?></th>
            <td><?= h($lemonAttribute->entry_type) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Notes') ?></th>
            <td><?= h($lemonAttribute->notes) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($lemonAttribute->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($lemonAttribute->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($lemonAttribute->modified) ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Lemon Value Sets') ?></h4>
        <?php if (!empty($lemonAttribute->lemon_value_sets)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Lemon Attribute Id') ?></th>
                <th scope="col"><?= __('Set Name') ?></th>
                <th scope="col"><?= __('Name') ?></th>
                <th scope="col"><?= __('Label') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($lemonAttribute->lemon_value_sets as $lemonValueSets): ?>
            <tr>
                <td><?= h($lemonValueSets->id) ?></td>
                <td><?= h($lemonValueSets->lemon_attribute_id) ?></td>
                <td><?= h($lemonValueSets->set_name) ?></td>
                <td><?= h($lemonValueSets->name) ?></td>
                <td><?= h($lemonValueSets->label) ?></td>
                <td><?= h($lemonValueSets->created) ?></td>
                <td><?= h($lemonValueSets->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'LemonValueSets', 'action' => 'view', $lemonValueSets->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'LemonValueSets', 'action' => 'edit', $lemonValueSets->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'LemonValueSets', 'action' => 'delete', $lemonValueSets->id], ['confirm' => __('Are you sure you want to delete # {0}?', $lemonValueSets->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Linguistic Descriptions') ?></h4>
        <?php if (!empty($lemonAttribute->linguistic_descriptions)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Form Id') ?></th>
                <th scope="col"><?= __('Lemon Attribute Id') ?></th>
                <th scope="col"><?= __('Value') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($lemonAttribute->linguistic_descriptions as $linguisticDescriptions): ?>
            <tr>
                <td><?= h($linguisticDescriptions->id) ?></td>
                <td><?= h($linguisticDescriptions->form_id) ?></td>
                <td><?= h($linguisticDescriptions->lemon_attribute_id) ?></td>
                <td><?= h($linguisticDescriptions->value) ?></td>
                <td><?= h($linguisticDescriptions->created) ?></td>
                <td><?= h($linguisticDescriptions->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'LinguisticDescriptions', 'action' => 'view', $linguisticDescriptions->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'LinguisticDescriptions', 'action' => 'edit', $linguisticDescriptions->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'LinguisticDescriptions', 'action' => 'delete', $linguisticDescriptions->id], ['confirm' => __('Are you sure you want to delete # {0}?', $linguisticDescriptions->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Linguistic Links') ?></h4>
        <?php if (!empty($lemonAttribute->linguistic_links)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Lexical Entry Id') ?></th>
                <th scope="col"><?= __('Fk Id') ?></th>
                <th scope="col"><?= __('LinkedModel') ?></th>
                <th scope="col"><?= __('Lemon Attribute Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($lemonAttribute->linguistic_links as $linguisticLinks): ?>
            <tr>
                <td><?= h($linguisticLinks->id) ?></td>
                <td><?= h($linguisticLinks->lexical_entry_id) ?></td>
                <td><?= h($linguisticLinks->fk_id) ?></td>
                <td><?= h($linguisticLinks->LinkedModel) ?></td>
                <td><?= h($linguisticLinks->lemon_attribute_id) ?></td>
                <td><?= h($linguisticLinks->created) ?></td>
                <td><?= h($linguisticLinks->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'LinguisticLinks', 'action' => 'view', $linguisticLinks->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'LinguisticLinks', 'action' => 'edit', $linguisticLinks->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'LinguisticLinks', 'action' => 'delete', $linguisticLinks->id], ['confirm' => __('Are you sure you want to delete # {0}?', $linguisticLinks->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
