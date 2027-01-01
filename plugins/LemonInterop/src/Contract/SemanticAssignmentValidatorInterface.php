<?php
declare(strict_types=1);

namespace LemonInterop\Contract;

use LemonInterop\Semantic\SemanticAssignment;
use LemonInterop\Semantic\SemanticValidationResult;

interface SemanticAssignmentValidatorInterface
{
    public function validate(SemanticAssignment $assignment): SemanticValidationResult;
}
