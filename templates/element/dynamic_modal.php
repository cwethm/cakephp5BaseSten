<div class="modal fade" id="dynamicModal" tabindex="-1" role="dialog" aria-labelledby="dynamicModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="dynamicModalLabel" tabindex="-1">Loading...</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= h(__('Close')) ?>"></button>
      </div>
      <div id="dynamicModalStatus" class="visually-hidden" role="status" aria-live="polite"></div>
      <div class="modal-body" id="dynamicModalBody"></div>
    </div>
  </div>
</div>
<div id="dynamicModalAnnouncer" class="visually-hidden" role="status" aria-live="polite" aria-atomic="true"></div>
