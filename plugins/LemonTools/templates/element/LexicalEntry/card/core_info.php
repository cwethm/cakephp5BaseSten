<?php
// File: templates/element/LexicalEntry/card/core_info.php
?>
<div class="card shadow-sm mb-3">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-start">
      <div>
        <h3 class="card-title mb-1">
          <?= h($entry->canonical_form->written_representation) ?>
        </h3>
        <span class="badge bg-secondary">
          <?= h($entry->part_of_speech) ?>
        </span>
        <p class="text-muted mt-2">
          <?= h($entry->sense->english_gloss ?? 'No English gloss.') ?>
        </p>
      </div>
      <?php if (!empty($entry->sense->cover_image_asset->media_asset->path)): ?>
        <div style="width: 120px;">
          <div class="position-relative">
            <img src="/img/<?= h($entry->sense->cover_image_asset->media_asset->path) ?>" class="img-fluid rounded shadow">
            <?php if (!empty($entry->sense->cover_sound_asset->media_asset->path)): ?>
              <button class="btn btn-primary position-absolute top-0 end-0 m-1 p-1" onclick="$.playSound('/files/<?= h($entry->sense->cover_sound_asset->media_asset->path) ?>')">
                ▶
              </button>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
    <div class="mt-3">
      <strong>Definition:</strong><br>
      <?= h($entry->sense->definition ?? 'No definition provided.') ?>
    </div>
  </div>
</div>
