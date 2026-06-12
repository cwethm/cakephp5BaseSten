<?php
/* src/View/Helper/LinkHelper.php (using other helpers) */

namespace DigitalAssetManager\View\Helper;

use Cake\View\Helper;

class MediaHelper extends Helper
{
    public $helpers = ['Html'];

    public function makeEdit($title, $url)
    {
        // Use the HTML helper to output
        // Formatted data:

        $link = $this->Html->link($title, $url, ['class' => 'edit']);

        return '<div class="editOuter">' . $link . '</div>';
    }
}

/* ****** ******************** /*
/* html for the dictinoary play word bubble image/icon button
		
<style>
	.circleBase {
		 border-radius: 50%;
	}

	.wordimgbubble {
		 width: 128px;
		 height: 128px;
		 background: black;
		 overflow: hidden;
		 border: 9px solid rgba(144,144,144,0.6);
	}
	.wordimgbubble img
	{
		height: 128px;
	}
</style>

<div class="circleBase wordimgbubble"><img src="http://sten.atahm.info:8766/img/ImageAsset/05/ab/2c/49b8105e40224785b58b899ec2f5cc9f/New Doc 32_2.a25e79c0.jpg" alt="bubbly"></div>
/**/

