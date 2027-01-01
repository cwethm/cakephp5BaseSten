<?php
declare(strict_types=1);

namespace LemonInterop\Semantic;

enum SemanticSeverity: string
{
    case ERROR = 'error';
    case WARNING = 'warning';
    case INFORMATION = 'information';
}
