<?php
declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\View\Helper;
use Cake\Routing\Router;

class ModalLauncherHelper extends Helper
{
    public array $helpers = ['Html', 'Url']; // ✅ Fix missing helper dependency

    public function entityModalButton(string $label, string $url, string $modalId = 'dynamicModal', array $options = []): string
    {
        $class = $options['class'] ?? 'btn btn-primary btn-sm open-modal-form';
        $icon = $options['icon'] ?? '';

        return sprintf(
            '<button type="button" class="%s" data-bs-toggle="modal" data-bs-target="#%s" data-remote-url="%s">%s%s</button>',
            h($class),
            h($modalId),
            h($url),
            $icon ? '<i class="'.$icon.'"></i> ' : '',
            h($label)
        );
    }

    public function button(string $label, array $options = []): string
    {
        $url = $options['url'] ?? '#';
        $modalTarget = $options['modalTarget'] ?? '#dynamicModal';
        $class = $options['class'] ?? 'btn btn-outline-primary btn-sm';
        $icon = $options['icon'] ?? '';

        $attributes = [
            'class' => $class,
            'data-bs-toggle' => 'modal',
            'data-bs-target' => $modalTarget,
            'data-remote-url' => Router::url($url),
            'escapeTitle' => false
        ];

        $labelWithIcon = $icon ? "<i class=\"$icon\"></i> $label" : $label;

        return $this->Html->link($labelWithIcon, '#', $attributes);
    }

    public function launchButton(string $label, array $options = []): string
    {
        $url   = $options['url']   ?? '#';
        $icon  = $options['icon']  ?? null;
        $class = trim(($options['class'] ?? 'btn btn-sm btn-outline-secondary') . ' modal-trigger');
        $mode  = $options['mode']  ?? 'form';

        unset($options['url'], $options['icon'], $options['class'], $options['mode']);

        // Build resolved URL
        $resolvedUrl = is_array($url) ? $this->Url->build($url) : (string)$url;

        // Collect data-* passthrough (anything starting with "data-")
        $attrs = [];
        foreach ($options as $k => $v) {
            if (strpos($k, 'data-') === 0) {
                $attrs[$k] = is_bool($v) ? ($v ? 'true' : 'false') : (string)$v;
            }
        }

        $content = $icon
            ? $this->Html->tag('i', '', ['class' => $icon]) . ' ' . h($label)
            : h($label);

        return $this->Html->tag('button', $content, [
            'type'        => 'button',
            'class'       => $class,
            'data-url'    => $resolvedUrl,
            'data-mode'   => $mode,
            'escape'      => false,
        ] + $attrs);
    }
}
