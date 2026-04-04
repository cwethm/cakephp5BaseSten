<?php
declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\View\Helper;
use Cake\View\View;

class CategoryTreeHelper extends Helper
{
    protected array $helpers = ['Html', 'Form'];

    /**
     * Render a nested category tree with checkboxes for senses.
     *
     * @param array $categories Hierarchical array of categories (each with ->id, ->name, ->children)
     * @param array $selectedCategoryIds Array of already selected category IDs
     * @param int $senseIndex Which sense index this is targeting (e.g., 0 for senses[0])
     * @return string Rendered HTML
     */
    public function render(array $categories, array $selectedCategoryIds = [], int $senseIndex = 0): string
    {
        return $this->buildTree($categories, $selectedCategoryIds, $senseIndex);
    }

    /**
     * Recursively build the tree.
     */
    protected function buildTree(array $categories, array $selectedCategoryIds, int $senseIndex): string
    {
        $html = '<ul class="cd-accordion-menu">';

        foreach ($categories as $category) {
            $hasChildren = !empty($category['children']);
            $isChecked = in_array($category['id'], $selectedCategoryIds);
            
            $checkboxName = "senses[{$senseIndex}][category_ids][]";
            $checkboxId = "sense-{$senseIndex}-category-{$category['id']}";

            $html .= '<li data-folderid="' . h($category['id']) . '" class="' . ($hasChildren ? 'has-children' : '') . '">';
            $html .= $this->Form->checkbox($checkboxName, [
                'value' => $category['id'],
                'id' => $checkboxId,
                'checked' => $isChecked,
                'class' => 'groupchecked',
            ]);
            $html .= $this->Form->label($checkboxId, h($category['name']));

            if ($hasChildren) {
                $html .= $this->buildTree($category['children'], $selectedCategoryIds, $senseIndex);
            }

            $html .= '</li>';
        }

        $html .= '</ul>';

        return $html;
    }
}
