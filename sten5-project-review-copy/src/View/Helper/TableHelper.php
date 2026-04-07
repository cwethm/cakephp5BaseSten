<?php
declare(strict_types=1);

namespace App\View\Helper;

use Cake\View\Helper;
use Cake\View\View;
use Cake\Datasource\Paging\PaginatedResultSet;

class TableHelper extends Helper
{
    protected array $helpers = ['Html', 'Form', 'Url', 'Usermgmt.UserAuth'];

    public function render(array|PaginatedResultSet $data, array $options = []): string
    {
        if (empty($data)) {
            return '<p class="alert alert-warning">No records found.</p>';
        }

        $controller = $options['controller'] ?? $this->_View->getRequest()->getParam('controller');
        $plugin = $options['plugin'] ?? null;

        $columns = $options['columns'] ?? [];
        $actions = $options['actions'] ?? [];
        $thead = '';
        $rows = '';

        // Head
        foreach ($columns as $field => $config) {
            if (is_array($config)) {
                $label = $config['label'] ?? Inflector::humanize($field);
            } else {
                $label = $config;
            }

            $thead .= '<th>' . h($label) . '</th>';
        }


        if (!empty($actions)) {
            $thead .= '<th>' . __('Actions') . '</th>';
        }

        // Rows
        foreach ($data as $entity) {
            $rows .= '<tr>';

            foreach (array_keys($columns) as $key) {
                $field = is_array($key) ? array_key_first($key) : $key;
                $config = is_array($columns[$field]) ? $columns[$field] : [];

                if (!empty($config['formatter']) && is_callable($config['formatter'])) {
                    $value = call_user_func($config['formatter'], $entity);
                } else {
                    $value = $this->_extract($entity, $field);
                }

                $rows .= '<td>' . $value . '</td>';
            }

            // Action buttons
            if (!empty($actions)) {
                $rows .= '<td class="text-nowrap">';
                $rows .= $this->_renderActions($entity, $actions, $controller, $plugin);
                $rows .= '</td>';
            }

            $rows .= '</tr>';
        }

        return <<<HTML
<table class="table table-striped table-hover table-bordered">
  <thead><tr>{$thead}</tr></thead>
  <tbody>{$rows}</tbody>
</table>
HTML;
    }
public function renderPreviewCell($entity): string
{
    $imgPath = null;
    $audioPath = null;

    // Image preview logic
    if (!empty($entity->coverimg) && isset($entity->image_asset) && !empty($entity->image_asset->variants['thumb'])) {
        $imgPath = $entity->image_asset->variants['thumb'];
    }

    // Audio preview logic
    if (!empty($entity->coversound) && isset($entity->media_asset)) {
        $media = $entity->media_asset;
        if (!empty($media->file_webm)) {
            $audioPath = $media->file_webm;
        } elseif (!empty($media->file_mp3)) {
            $audioPath = $media->file_mp3;
        }
    }

    // If nothing found
    if (!$imgPath && !$audioPath) {
        return '';
    }

    $html = '';

    if ($imgPath) {
        $html .= '<div class="position-relative d-inline-block" style="width:80px; height:80px; overflow:hidden; border-radius:6px; border:1px solid #ddd;">';
        $html .= '<img src="' . h($imgPath) . '" alt="cover" class="img-fluid w-100 h-100 object-fit-cover">';
        
        if ($audioPath) {
            $html .= '<button class="btn btn-sm btn-dark position-absolute top-0 end-0 m-1 play-preview-btn" data-audio="' . h($audioPath) . '" type="button">';
            $html .= '<i class="bi bi-play-fill"></i></button>';
        }

        $html .= '</div>';
    } elseif ($audioPath) {
        $html .= '<button class="btn btn-outline-dark play-preview-btn" data-audio="' . h($audioPath) . '" type="button">';
        $html .= '<i class="bi bi-play-fill"></i> Play</button>';
    }

    return $html;
}

    protected function _renderActions($entity, array $actions, string $controller, ?string $plugin = null): string
    {
        $out = '';
        $id = $entity->id;

        $baseParams = ['controller' => $controller, 'plugin' => $plugin];

        // View
        if (!empty($actions['view']) && $this->UserAuth->HP($controller, 'view', $plugin)) {
            $url = $this->Url->build(array_merge($baseParams, ['action' => 'view', $id]));
            $out .= $this->Html->link('<i class="bi bi-eye"></i>', $url, ['escape' => false, 'class' => 'btn btn-sm btn-outline-primary mx-1']);
        }

        // Edit
        if (!empty($actions['edit']) && $this->UserAuth->HP($controller, 'edit', $plugin)) {
            $url = $this->Url->build(array_merge($baseParams, ['action' => 'edit', $id]));
            $out .= $this->Html->link('<i class="bi bi-pencil"></i>', $url, ['escape' => false, 'class' => 'btn btn-sm btn-outline-secondary mx-1']);
        }

        // Delete
        if (!empty($actions['delete']) && $this->UserAuth->HP($controller, 'delete', $plugin)) {
            $confirmMsg = __('Are you sure you want to delete this {0} (ID {1})?', get_class($entity), $id);
            if (isset($actions['delete']['confirm']) && $actions['delete']['confirm'] === 'custom' && method_exists($entity, 'getDeleteConfirm')) {
                $confirmMsg = $entity->getDeleteConfirm();
            }
            $url = $this->Url->build(array_merge($baseParams, ['action' => 'delete', $id]));
            $out .= $this->Form->postLink('<i class="bi bi-trash"></i>', $url, [
                'escape' => false,
                'class' => 'btn btn-sm btn-outline-danger mx-1',
                'confirm' => $confirmMsg
            ]);
        }

        return $out;
    }

    // Supports dot notation: language.name
    protected function _extract($entity, string $path)
    {
        $parts = explode('.', $path);
        foreach ($parts as $part) {
            if (!isset($entity->$part)) return '';
            $entity = $entity->$part;
        }
        return $entity;
    }
}
