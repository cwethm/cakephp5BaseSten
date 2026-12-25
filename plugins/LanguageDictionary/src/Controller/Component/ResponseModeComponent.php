<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller\Component;

use Cake\Controller\Component;
use LanguageDictionary\Http\ResponseModeResolver;

class ResponseModeComponent extends Component
{
    /**
     * isFragmentMode method.
     */
    public function isFragmentMode(): bool
    {
        return ResponseModeResolver::isFragment($this->getController()->getRequest());
    }
}
