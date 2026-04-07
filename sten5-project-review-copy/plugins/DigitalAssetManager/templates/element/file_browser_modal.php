<?php
// plugins/DigitalAssetManager/templates/element/file_browser_modal.php
?>

<!-- 🍋 File Browser Modal - Bootstrap 5 -->
<div class="modal fade" id="assetAttachModal" tabindex="-1" aria-labelledby="assetAttachModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="assetAttachModalLabel">Attach Media</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body with Two Main Sections -->
      <div class="modal-body">
        <div class="row">

          <!-- Left Panel (Widgets) -->
          <div class="col-3 border-end" id="file-browser-sidebar">
            <div class="d-flex flex-column gap-3">
              <h6>Tools</h6>

              <!-- Search Bar -->
              <div>
                <input type="text" class="form-control form-control-sm" id="asset-search-input" placeholder="Search assets...">
              </div>

              <!-- Filters (Placeholder) -->
              <div>
                <select id="asset-filter-select" class="form-select form-select-sm">
                  <option value="">All Types</option>
                  <option value="image">Images</option>
                  <option value="audio">Audio</option>
                  <option value="video">Video</option>
                  <option value="other">Other</option>
                </select>
              </div>

              <!-- Upload Button -->
              <div>
                <button id="upload-asset-btn" class="btn btn-sm btn-success w-100">
                  <i class="bi bi-upload"></i> Upload New
                </button>
              </div>

            </div>
          </div>

          <!-- Main Panel (Asset Showcase) -->
          <div class="col-9" id="file-browser-main">
            <div id="asset-display-area" class="row row-cols-1 row-cols-md-3 g-3">
              <!-- Assets will be loaded dynamically here -->
            </div>
          </div>

        </div>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>

<!-- 🍋 Placeholder for future dynamic JS injection -->
<script>
  // Later we will inject dynamic loading here (search, filters, uploads, attaches)
</script>
