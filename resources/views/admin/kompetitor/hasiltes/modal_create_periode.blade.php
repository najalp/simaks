{{-- resources/views/admin/kompetitor/hasiltes/modal_create_periode.blade.php --}}

<div class="modal fade" id="createPeriodeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('admin.kompetitor.hasiltes.periode.store', ['kompetitor' => $kompetitor->id]) }}"
          method="POST">
      @csrf

      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Tambah Periode Tes</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <div class="mb-3">
            <label class="form-label">Tanggal Periode Tes</label>
            <input type="date" name="tanggal_tes" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Catatan (opsional)</label>
            <textarea name="catatan" class="form-control"></textarea>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Buat Periode</button>
        </div>

      </div>
    </form>
  </div>
</div>
