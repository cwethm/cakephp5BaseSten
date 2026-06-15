<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller\Component;

use Cake\Controller\Component;

class ResponseModeComponent extends Component
{
    /**
     * isFragmentMode method.
     */
    public function isFragmentMode(): bool
    {
        $request = $this->getController()->getRequest();
        $queryMode = strtolower((string)$request->getQuery('response_mode', ''));
        if ($queryMode === 'fragment') {
            return true;
        }

        return strtolower((string)$request->getHeaderLine('X-Sten-Response-Mode')) === 'fragment';
    }
}
