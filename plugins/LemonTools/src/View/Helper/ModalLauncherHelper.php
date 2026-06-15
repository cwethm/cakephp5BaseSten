<?php
declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\View\Helper;

class ModalLauncherHelper extends Helper
{
    public array $helpers = ['Html', 'Url'];

    public function entityModalButton(string $label, string $url, string $modalId = 'dynamicModal', array $options = []): string
    {
        $options += [
            'url' => $url,
            'class' => $options['class'] ?? 'btn btn-primary btn-sm open-modal-form',
            'modalTarget' => '#' . ltrim($modalId, '#'),
        ];

        return $this->launchButton($label, $options);
    }

    public function button(string $label, array $options = []): string
    {
        return $this->launchButton($label, $options + [
            'class' => $options['class'] ?? 'btn btn-outline-primary btn-sm',
        ]);
    }

    public function launchButton(string $label, array $options = []): string
    {
        $url = $options['url'] ?? '#';
        $icon = $options['icon'] ?? null;
        $class = trim(($options['class'] ?? 'btn btn-sm btn-outline-secondary') . ' modal-trigger');
        $mode = (string)($options['mode'] ?? 'form');
        $responseMode = (string)($options['responseMode'] ?? 'fragment');
        $modalTarget = (string)($options['modalTarget'] ?? '#dynamicModal');
        $modalBodyTarget = (string)($options['modalBodyTarget'] ?? '#dynamicModalBody');
        $allowedTargets = $options['allowedTargets'] ?? $modalBodyTarget;
        $modalTitle = (string)($options['modalTitle'] ?? $label);

        unset(
            $options['url'],
            $options['icon'],
            $options['class'],
            $options['mode'],
            $options['responseMode'],
            $options['modalTarget'],
            $options['modalBodyTarget'],
            $options['allowedTargets'],
            $options['modalTitle'],
        );

        $resolvedUrl = is_array($url) ? $this->Url->build($url) : (string)$url;
        $allowedTargetsString = is_array($allowedTargets)
            ? implode(',', array_map(static fn(mixed $target): string => (string)$target, $allowedTargets))
            : (string)$allowedTargets;

        $attrs = [
            'class' => $class,
            'data-bs-toggle' => 'modal',
            'data-bs-target' => $modalTarget,
            'data-sten-component' => 'modal-trigger',
            'data-sten-endpoint' => $resolvedUrl,
            'data-sten-response-mode' => $responseMode,
            'data-sten-allowed-targets' => $allowedTargetsString,
            'data-sten-modal-body-target' => $modalBodyTarget,
            'data-sten-modal-title' => $modalTitle,
            // Compatibility aliases used by legacy binders.
            'data-url' => $resolvedUrl,
            'data-mode' => $mode,
            'data-remote-url' => $resolvedUrl,
            'escapeTitle' => false,
        ];

        foreach ($options as $key => $value) {
            if (strpos((string)$key, 'data-') === 0) {
                $attrs[$key] = is_bool($value) ? ($value ? 'true' : 'false') : (string)$value;
            }
        }

        $content = $icon
            ? $this->Html->tag('i', '', ['class' => $icon]) . ' ' . h($label)
            : h($label);

        return $this->Html->link($content, $resolvedUrl, $attrs);
    }
}
