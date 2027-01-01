<?php
declare(strict_types=1);

namespace LemonInterop\Contract;

use LemonInterop\Semantic\SemanticFieldContext;
use LemonInterop\Semantic\SemanticFieldDefinition;

interface SemanticFieldDefinitionProviderInterface
{
    public function getDefinition(SemanticFieldContext $context): SemanticFieldDefinition;
}
