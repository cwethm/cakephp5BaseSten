<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Sense $sense */
/** @var int $senseId */
/** @var \Cake\Collection\CollectionInterface|array $categories */
$this->assign('title', __('Edit Categories'));

$selectedCategoryIds = [];
if (!empty($sense->classification_categories)) {
    foreach ($sense->classification_categories as $category) {
        if (isset($category->id)) {
            $selectedCategoryIds[] = (int)$category->id;
        }
    }
}
?>
<div class="sense-categories form content">
    <h2><?= __('Edit Categories') ?></h2>

    <?= $this->Form->create($sense, [
        'type' => 'patch',
        'url' => '/language-dictionary/senses/' . $senseId . '/categories',
    ]) ?>
    <fieldset>
        <?= $this->Form->control('classification_categories._ids', [
            'label' => __('Categories'),
            'options' => $categories,
            'multiple' => 'checkbox',
            'value' => $selectedCategoryIds,
        ]) ?>
        <?= $this->Form->hidden('lock_version') ?>
    </fieldset>
    <?= $this->Form->button(__('Save Categories'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(
        __('Back to Sense'),
        '/language-dictionary/lexical-entries/' . $sense->lexical_entry_id . '/senses/' . $senseId . '/edit#categories',
        ['class' => 'btn btn-outline-secondary ms-2'],
    ) ?>
    <?= $this->Form->end() ?>
</div>
