<?php
// File: templates/element/LexicalEntry/card/sample_sentences.php
?>
<?php if (!empty($entry->sense->sample_sentences)): ?>
<div class="accordion-item">
  <h2 class="accordion-header">
    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#sampleSentences" aria-expanded="true">
      Sample Sentences
    </button>
  </h2>
  <div id="sampleSentences" class="accordion-collapse collapse show">
    <div class="accordion-body">
      <ul class="list-unstyled">
        <?php foreach ($entry->sense->sample_sentences as $sentence): ?>
          <li>
            <?= h($sentence->text) ?>
            <?php if (!empty($sentence->media_asset->path)): ?>
              <button class="btn btn-sm btn-outline-secondary ms-2" onclick="$.playSound('/files/<?= h($sentence->media_asset->path) ?>')">
                ▶ Play
              </button>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>
<?php endif; ?>