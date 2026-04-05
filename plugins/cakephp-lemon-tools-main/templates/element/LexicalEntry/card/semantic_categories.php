<?php
// File: templates/element/LexicalEntry/card/semantic_categories.php
?>
<?php if (!empty($entry->sense->classification_categories)): ?>
<div class="accordion-item">
  <h2 class="accordion-header">
    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#semanticCategories">
      Semantic Categories
    </button>
  </h2>
  <div id="semanticCategories" class="accordion-collapse collapse">
    <div class="accordion-body">
      <ul class="list-inline">
        <?php foreach ($entry->sense->classification_categories as $category): ?>
          <li class="list-inline-item">
            <span class="badge bg-info text-dark"><?= h($category->label) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>
<?php endif; ?>