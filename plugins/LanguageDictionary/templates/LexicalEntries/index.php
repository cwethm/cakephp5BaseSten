<?php
/** @var \App\View\AppView $this */
/** @var \Cake\Datasource\Paging\PaginatedInterface $lexicalEntries */
/** @var string $search */
/** @var int|null $languageId */
/** @var array<int|string, string> $languageOptions */
/** @var bool $isFiltered */
/** @var bool $hasAnyEntries */
$this->assign('title', __('Lexical Entries'));

$indexUrl = $this->Url->build(['action' => 'index']);
$currentQuery = array_filter([
    'q' => $search,
    'language_id' => $languageId,
], static fn($value): bool => $value !== '' && $value !== null);
$urlWithout = function (string $key) use ($currentQuery): string {
    $query = $currentQuery;
    unset($query[$key]);

    return $this->Url->build(['action' => 'index', '?' => $query]);
};
$total = $lexicalEntries->totalCount() ?? 0;
if (!$hasAnyEntries) {
    $statusText = __('No lexical entries yet.');
} elseif ($isFiltered && $total === 0) {
    $statusText = __('No entries match your search.');
} elseif ($isFiltered) {
    $statusText = __n('{0} entry matches your search.', '{0} entries match your search.', $total, $total);
} else {
    $statusText = __n('{0} entry.', '{0} entries.', $total, $total);
}
?>
<div class="lexical-entries index content" data-sten-collection="lexical-entries">
    <h3><?= __('Lexical Entries') ?></h3>

    <div class="mb-3">
        <?= $this->Html->link(__('New Lexical Entry'), ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
    </div>

    <form method="get" action="<?= h($indexUrl) ?>" role="search" aria-label="<?= h(__('Search lexical entries')) ?>"
        class="row g-2 align-items-end mb-3" data-sten-collection-form>
        <div class="col-sm-6 col-md-5">
            <label class="form-label" for="lexical-entries-q"><?= __('Search headwords') ?></label>
            <input type="search" class="form-control" id="lexical-entries-q" name="q" maxlength="255"
                value="<?= h($search) ?>">
        </div>
        <div class="col-sm-6 col-md-4">
            <label class="form-label" for="lexical-entries-language"><?= __('Language') ?></label>
            <select class="form-select" id="lexical-entries-language" name="language_id">
                <option value=""<?= $languageId === null ? ' selected' : '' ?>><?= __('All languages') ?></option>
                <?php foreach ($languageOptions as $optionId => $optionName) : ?>
                <option value="<?= h($optionId) ?>"<?= (int)$optionId === $languageId ? ' selected' : '' ?>>
                    <?= h($optionName) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-primary"><?= __('Search') ?></button>
        </div>
    </form>

    <p class="mb-2" role="status" data-sten-collection-status><?= h($statusText) ?></p>

    <div data-sten-collection-results>
    <h4 class="h5" id="lexical-entries-results-heading" tabindex="-1" data-sten-collection-heading>
        <?= __('Results') ?>
    </h4>

    <?php if ($isFiltered) : ?>
    <ul class="list-inline mb-2" aria-label="<?= h(__('Active search and filters')) ?>">
        <?php if ($search !== '') : ?>
        <li class="list-inline-item">
            <a class="btn btn-sm btn-outline-secondary" href="<?= h($urlWithout('q')) ?>" data-sten-collection-token
                aria-label="<?= h(__('Remove search: {0}', $search)) ?>">
                <?= h(__('Search: {0}', $search)) ?> <span aria-hidden="true">&times;</span>
            </a>
        </li>
        <?php endif; ?>
        <?php if ($languageId !== null) : ?>
        <li class="list-inline-item">
            <a class="btn btn-sm btn-outline-secondary" href="<?= h($urlWithout('language_id')) ?>"
                data-sten-collection-token
                aria-label="<?= h(__('Remove language: {0}', $languageOptions[$languageId])) ?>">
                <?= h(__('Language: {0}', $languageOptions[$languageId])) ?> <span aria-hidden="true">&times;</span>
            </a>
        </li>
        <?php endif; ?>
        <?php if ($total > 0) : ?>
        <li class="list-inline-item">
            <a class="btn btn-sm btn-link" href="<?= h($indexUrl) ?>"><?= __('Clear all') ?></a>
        </li>
        <?php endif; ?>
    </ul>
    <?php endif; ?>

    <?php if (!$hasAnyEntries) : ?>
    <p><?= $this->Html->link(__('Create the first lexical entry'), ['action' => 'add']) ?></p>
    <?php elseif ($total === 0) : ?>
    <p>
        <?= __('Try a different search or language.') ?>
        <a href="<?= h($indexUrl) ?>"><?= __('Clear search and filters') ?></a>
    </p>
    <?php else : ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('name', __('Headword')) ?></th>
                    <th><?= __('Language') ?></th>
                    <th><?= $this->Paginator->sort('part_of_speech', __('Part of Speech')) ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lexicalEntries as $entry) : ?>
                    <?php $headword = $entry->name ?: $entry->display_headword; ?>
                <tr>
                    <td><?= h($entry->id) ?></td>
                    <td><?= h($headword) ?></td>
                    <td><?= h($entry->language->name ?? '') ?></td>
                    <td><?= h($entry->part_of_speech) ?></td>
                    <td><?= h($entry->created) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $entry->id], ['class' => 'btn btn-sm btn-info']) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $entry->id], ['class' => 'btn btn-sm btn-secondary']) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $entry->id], [
                            'confirm' => __('Are you sure you want to delete {0}?', $headword),
                            'class' => 'btn btn-sm btn-danger',
                        ]) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="paginator">
        <?php
        // BootstrapUI renders disabled prev/next as href-less links with a prohibited aria-label
        // (axe aria-prohibited-attr), so they are rendered as inactive text instead.
        $disabledPage = '<li class="page-item disabled">'
            . '<span class="page-link" aria-disabled="true">{{text}}</span></li>';
        ?>
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous'), ['templates' => ['prevDisabled' => $disabledPage]]) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >', ['templates' => ['nextDisabled' => $disabledPage]]) ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
    <?php endif; ?>
    </div>
</div>
