<?php
/**
 * Copyright 2010 - 2017, Cake Development Corporation (https://www.cakedc.com)
 *
 * Licensed under The MIT License
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright 2010 - 2017, Cake Development Corporation (https://www.cakedc.com)
 * @license MIT License (http://www.opensource.org/licenses/mit-license.php)
 */
<div style='width:50%;margin:auto;min-height:350px;background:#979797;color:#121212;'>
$assetUrl = [
    '_full' => true,
    'plugin' => 'DigitalAssetManager',
    'controller' => 'Assets',
    'action' => 'publicView',
    isset($hashslug) ? $hashslug : $assetid
];
?>
<p>
    <?= __d('DigitalAssetManager', "Hi {0}", isset($first_name) ? $first_name : '') ?>,
</p>
<p>
    <strong><?= $this->Html->link(__d('DigitalAssetManager', 'view shared file here'), $assetUrl) ?></strong>
</p>
<p>
<?= __d(
    'DigitalAssetManager',
    "If the link is not correctly displayed, please copy the following address in your web browser {0}",
    $this->Url->build($assetUrl)
) ?>
</p>
<p>
    <?= __d('DigitalAssetManager', 'Thank you') ?>,
</p>
</div>
