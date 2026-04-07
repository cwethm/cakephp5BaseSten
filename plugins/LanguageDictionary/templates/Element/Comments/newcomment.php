<div class='commentdiv'>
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
    <?php if ($connected): ?>
        <div class="comment-btn ">
            <a href="#" class="reply" data-username="<?= $newreply->user->username; ?>" data-id="<?= $newreply->id ?>"><i class="fa fa-reply"></i> Reply</a>
