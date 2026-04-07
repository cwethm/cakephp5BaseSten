<div class='replycontainer'>
<div class="comment-avatar">
	<i class="fa fa-user"></i> <?= $newreply->user->username; ?>
</div>
<div class="comment-container">
	<div class="comment-author">
		<span class="comment-date">on <span
				class="underline"><?= $newreply->created->format("l, d M y"); ?></span> at <span
				class="underline"><?= $newreply->created->format("H:i:s"); ?></span></span>
	</div>
	<div class="comment-content">
		<?= h($newreply->content); ?>
	</div>
</div>
