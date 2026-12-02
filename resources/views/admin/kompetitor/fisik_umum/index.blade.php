{{-- resources/views/admin/kompetitor/fisik_umum/index.blade.php --}}

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Periode Tes Fisik Umum: {{ $kompetitor->nama_lengkap }}</h4>

    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPeriodeUmumModal">
        Tambah Periode Tes
    </button>
</div>

<div class="card">
  <div class="card-body">

    @forelse($periodes as $p)
      <div class="d-flex justify-content-between align-items-center border-bottom py-2">
        
        <div>
          <strong>{{ \Carbon\Carbon::parse($p->tanggal_tes)->format('d M Y') }}</strong>
          <div class="text-muted small">
              {{ \Illuminate\Support\Str::limit($p->catatan, 80) }}
          </div>
        </div>

        <div>
          <a href="{{ route('admin.kompetitor.fisikumum.periode.show', [
                    'kompetitor' => $kompetitor->id,
                    'periode'    => $p->id
                ]) }}"
             class="btn btn-sm btn-info">
             Lihat / Input
          </a>
        </div>

      </div>
    @empty
    
      <div class="text-center text-muted py-4">
          Belum ada periode tes fisik umum.
      </div>

    @endforelse

    <div class="mt-3 d-flex justify-content-end">
      {{ $periodes->links('pagination::bootstrap-5') }}
    </div>

  </div>
</div>


{{-- Modal create periode --}}
<div class="modal fade" id="createPeriodeUmumModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('admin.kompetitor.fisikumum.periode.store', ['kompetitor' => $kompetitor->id]) }}" method="POST">
      @csrf

      <div class="modal-content">
        
        <div class="modal-header">
          <h5 class="modal-title">Tambah Periode Tes Fisik Umum</h5>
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
          <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">
            Batal
          </button>

          <button class="btn btn-primary" type="submit">
            Buat Periode
          </button>
        </div>

      </div>

    </form>
  </div>
</div>
