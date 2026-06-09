<!-- Delete Confirmation Modal — rendered at body level for proper fixed positioning -->
<div class="modal-overlay" id="deleteModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
  <div class="modal">

    <button class="modal-close-x" onclick="closeDeleteModal()" aria-label="Close">&#x2715;</button>

    <div class="modal-icon-wrap">
      <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
    </div>

    <div class="modal-body">
      <div class="modal-title" id="modalTitle">Delete Record</div>
      <p class="modal-desc">You are about to permanently delete:</p>
      <div class="modal-record-name" id="deleteLabel"></div>
      <p class="modal-desc" style="margin-top:10px;">This action <strong>cannot be undone</strong>. All associated data will be lost.</p>
    </div>

    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeDeleteModal()">Cancel</button>
      <form id="deleteForm" method="POST" action="../php/crud.php" style="flex:1;margin:0;display:flex;">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="table"  id="deleteTable">
        <input type="hidden" name="id"     id="deleteId">
        <button type="submit" class="btn btn-danger" style="flex:1;justify-content:center;gap:6px;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px;flex-shrink:0;"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
          Yes, Delete
        </button>
      </form>
    </div>

  </div>
</div>

<script>
function confirmDelete(table, id, label) {
  document.getElementById('deleteLabel').textContent = label;
  document.getElementById('deleteTable').value = table;
  document.getElementById('deleteId').value   = id;
  document.getElementById('deleteModal').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeDeleteModal() {
  document.getElementById('deleteModal').classList.remove('open');
  document.body.style.overflow = '';
}
document.getElementById('deleteModal').addEventListener('click', function(e) {
  if (e.target === this) closeDeleteModal();
});
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeDeleteModal();
});
</script>
