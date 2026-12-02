{{-- resources/views/admin/kompetitor/hasiltes/modal_upload_dokumen.blade.php --}}

<div class="modal fade" id="uploadDocModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('admin.kompetitor.hasiltes.dokumen.store', ['kompetitor' => $kompetitor->id, 'periode' => $periode->id]) }}"
          method="POST"
          enctype="multipart/form-data">
      @csrf

      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Upload Dokumen Periode</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control" required>
              @foreach($kategori as $kat)
                <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label>File (PDF / JPG / PNG)</label>
            <input type="file" name="dokumen" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Keterangan (opsional)</label>
            <textarea name="keterangan" class="form-control"></textarea>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Upload</button>
        </div>

      </div>

    </form>
  </div>
</div>
