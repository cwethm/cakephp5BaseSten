<?php
declare(strict_types=1);

namespace App\View\Helper;

use Cake\View\Helper\HtmlHelper as CoreHtmlHelper;

class HtmlHelper extends CoreHtmlHelper
{
    public function link(string $title, $url = null, array $options = []): string
    {
        // ✅ If prefix not explicitly set, force to false
        if (is_array($url) && !array_key_exists('prefix', $url)) {
            $url['prefix'] = false;
        }

        return parent::link($title, $url, $options);
    }
}
