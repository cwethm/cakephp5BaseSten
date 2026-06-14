<?php
declare(strict_types=1);

namespace LemonInterop\Semantic;

enum SemanticPropertyKind: string
{
    case OBJECT_PROPERTY = 'object_property';
    case DATATYPE_PROPERTY = 'datatype_property';
}
