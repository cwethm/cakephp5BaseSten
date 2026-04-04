<?php
declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\View\Helper;
use Cake\Datasource\EntityInterface;

class DataAccordionListHelper extends Helper
{
    protected array $_defaultConfig = [];

    /**
     * Render a data accordion list for a set of items.
     *
     * @param \Cake\Datasource\EntityInterface|array $items
     * @param string|null $association Optional association name to fetch nested rows.
     * @return string
     */
    public function render(EntityInterface|array $items, ?string $association = null): string
    {
        if ($items instanceof EntityInterface) {
            $items = [$items];
        }

        $output = '<div class="accordion" id="dataAccordionList">';

        foreach ($items as $index => $item) {
            $itemId = $item->id ?? $index;
            $headerId = "heading{$itemId}";
            $collapseId = "collapse{$itemId}";

            $title = $item->title ?? __('Item') . " #{$itemId}";

            $output .= <<<HTML
<div class="accordion-item">
  <h2 class="accordion-header" id="{$headerId}">
    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#{$collapseId}" aria-expanded="false" aria-controls="{$collapseId}">
      {$title}
    </button>
  </h2>
  <div id="{$collapseId}" class="accordion-collapse collapse" aria-labelledby="{$headerId}" data-bs-parent="#dataAccordionList">
    <div class="accordion-body">
HTML;

            if ($association && isset($item->{$association})) {
                $output .= '<table class="table table-sm">';
                foreach ((array)$item->{$association} as $child) {
                    $output .= '<tr><td>' . h((string)$child) . '</td></tr>';
                }
                $output .= '</table>';
            } else {
                $output .= '<div class="text-muted">' . __('No details available.') . '</div>';
            }

            $output .= '</div></div></div>';
        }

        $output .= '</div>';
        return $output;
    }
}
