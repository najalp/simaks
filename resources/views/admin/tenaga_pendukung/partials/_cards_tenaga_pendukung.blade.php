{{-- resources/views/admin/tenaga_pendukung/partials/_cards_tenaga_pendukung.blade.php --}}

<style>
.tp-card {
    border-radius: 14px;
    padding: 18px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    transition: 0.2s ease;
    display: flex;
    align-items: center;
    gap: 20px;
}
.tp-card:hover {
    border-color: #d1d5db;
    background: #fafafa;
    transform: translateY(-2px);
}
.tp-img {
    width: 110px;
    height: 110px;
    border-radius: 12px;
    object-fit: contain;
    background: #ffffff;
    padding: 6px;
    border: 1px solid #e5e7eb;
}
.tp-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: #111827;
    margin-bottom: 4px;
}
.tp-subinfo {
    font-size: 0.95rem;
    color: #4b5563;
    margin-bottom: 12px;
}
.tp-actions button,
.tp-actions a {
    width: 32px;
    height: 32px;
    border-radius: 8px !important;
    border: 1px solid #d1d5db;
    background: #ffffff;
    color: #374151;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    transition: 0.2s ease;
}
.tp-actions button:hover,
.tp-actions a:hover {
    background: #f3f4f6;
    border-color: #9ca3af;
    color: #111827;
}
</style>

<div class="row g-3">

@forelse($items as $item)
    <div class="col-12 col-lg-6">
        <div class="tp-card">

            <img src="{{ $item->foto_url }}" class="tp-img" alt="Foto {{ $item->nama_lengkap }}">

            <div class="flex-grow-1 d-flex flex-column">

                <div class="tp-title">
                    {{ strtoupper($item->nama_lengkap) }}
                </div>

                <div>
                    <strong>Kode :</strong>
                    <span>
                        {{ $item->kode_pendukung ?? '-' }}
                    </span>
                </div>

                <div class="tp-subinfo">
                    <strong>Peran:</strong> {{ $item->peran ?? '-' }} <br>
                    <strong>Email:</strong> {{ $item->email ?? '-' }} <br>
                    <strong>HP:</strong> {{ $item->nomor_hp ?? '-' }} <br>
                    <strong>Status:</strong>
                    <span class="badge bg-{{ $item->status == 'aktif' ? 'success' : 'secondary' }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </div>

                <div class="mt-auto d-flex gap-2 tp-actions">

                    <a href="{{ route('admin.tenaga-pendukung.show', $item) }}" class="btn btn-primary" title="Detail">
                        <i class="fa fa-eye"></i>
                    </a>

                    <a href="{{ route('admin.tenaga-pendukung.edit', $item) }}" class="btn btn-warning" title="Edit">
                        <i class="fa fa-edit"></i>
                    </a>

                    <form action="{{ route('admin.tenaga-pendukung.destroy', $item) }}"
                          method="POST"
                          data-confirm-delete
                          data-item-name="{{ $item->nama_lengkap }}">
                          @csrf @method('DELETE')
                          <button class="btn btn-danger" title="Hapus">
                              <i class="fa fa-trash"></i>
                          </button>
                    </form>

                </div>
            </div>

        </div>
    </div>

@empty
    <div class="col-12 text-center text-muted py-4">
        <i class="fa fa-info-circle me-1"></i> Belum ada data tenaga pendukung.
    </div>
@endforelse

</div>

<div class="mt-4 d-flex justify-content-end">
    {{ $items->links('pagination::bootstrap-5') }}
</div>
