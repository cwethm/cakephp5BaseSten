<?php
$this->assign('title', 'Invalid argument');
?>
<div class="container py-5">
  <h1 class="h3 mb-3"><?= h($message ?? 'Invalid argument') ?></h1>
  <p class="text-muted">Something wasn’t quite right about that request.</p>
</div>
