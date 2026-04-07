<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $asset
 * @var \App\Model\Entity\ParentAsset[]|\Cake\Collection\CollectionInterface $parentAssets
 * @var \App\Model\Entity\AssetType[]|\Cake\Collection\CollectionInterface $assetTypes
 * @var \App\Model\Entity\User[]|\Cake\Collection\CollectionInterface $users
 * @var \App\Model\Entity\ChildAsset[]|\Cake\Collection\CollectionInterface $childAssets
 * @var \App\Model\Entity\Attachment[]|\Cake\Collection\CollectionInterface $attachments
 * @var \App\Model\Entity\MetaInfo[]|\Cake\Collection\CollectionInterface $metaInfos
 */
?> 

<?php $this->start('tb_actions'); ?>
<li><?= $this->Html->link(__('List Assets'), ['action' => 'index'], ['class' => 'nav-link']) ?></li>
<li><?= $this->Html->link(__('List Parent Assets'), ['controller' => 'Assets', 'action' => 'index'], ['class' => 'nav-link']) ?></li>
<li><?= $this->Html->link(__('New Parent Asset'), ['controller' => 'Assets', 'action' => 'add'], ['class' => 'nav-link']) ?></li>
<li><?= $this->Html->link(__('List Asset Types'), ['controller' => 'AssetTypes', 'action' => 'index'], ['class' => 'nav-link']) ?></li>
<li><?= $this->Html->link(__('New Asset Type'), ['controller' => 'AssetTypes', 'action' => 'add'], ['class' => 'nav-link']) ?></li>
<li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index'], ['class' => 'nav-link']) ?></li>
<li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add'], ['class' => 'nav-link']) ?></li>
<li><?= $this->Html->link(__('List Attachments'), ['controller' => 'Attachments', 'action' => 'index'], ['class' => 'nav-link']) ?></li>
<li><?= $this->Html->link(__('New Attachment'), ['controller' => 'Attachments', 'action' => 'add'], ['class' => 'nav-link']) ?></li>
<li><?= $this->Html->link(__('List Meta Infos'), ['controller' => 'MetaInfos', 'action' => 'index'], ['class' => 'nav-link']) ?></li>
<li><?= $this->Html->link(__('New Meta Info'), ['controller' => 'MetaInfos', 'action' => 'add'], ['class' => 'nav-link']) ?></li>
<?php $this->end(); ?>
<?php $this->assign('tb_sidebar', '<ul class="nav flex-column">' . $this->fetch('tb_actions') . '</ul>'); ?>

<div class="assets form content">
    <?= $this->Form->create($asset) ?>
    <fieldset>
        <legend><?= __('Add Asset') ?></legend>
        <?php
            echo $this->Form->control('parent_id', ['options' => $parentAssets, 'empty' => true]);
            echo $this->Form->control('asset_type_id', ['options' => $assetTypes]);
            echo $this->Form->control('lft');
            echo $this->Form->control('rght');
            echo $this->Form->control('slug');
            echo $this->Form->control('tag_count');
            echo $this->Form->control('sortorder');
            echo $this->Form->control('name');
            echo $this->Form->control('description');
            echo $this->Form->control('user_id', ['options' => $users]);
            echo $this->Form->control('privacylevel');
            echo $this->Form->control('publicklink');
            echo $this->Form->control('checksum');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
