<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Sense $sense */
$entryId = (int)($sense->lexical_entry_id ?? 0);

if ($entryId > 0) {
    echo $this->Html->link(
        __('Continue to route-scoped sense editor'),
        '/language-dictionary/lexical-entries/' . $entryId . '/senses/' . $sense->id . '/edit',
        ['class' => 'btn btn-primary'],
    );

    return;
}
?>
<p><?= __('This sense cannot be edited without a lexical entry context.') ?></p>
