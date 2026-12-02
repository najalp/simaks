{{-- resources/views/admin/cabor/partials/_cards.blade.php --}}

<style>
.cabor-card {
    border-radius: 14px;
    padding: 18px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    transition: 0.2s ease;
    display: flex;
    align-items: center;
    gap: 20px;
}

.cabor-card:hover {
    border-color: #d1d5db;
    background: #fafafa;
    transform: translateY(-2px);
}

.cabor-img {
    width: 110px;
    height: 110px;
    border-radius: 12px;
    object-fit: contain;  
    background: #ffffff;   
    padding: 6px;          
    border: 1px solid #e5e7eb;
}

.cabor-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: #111827;
    letter-spacing: 0.3px;
    margin-bottom: 4px;
}

.cabor-subinfo {
    font-size: 0.95rem;
    color: #4b5563;
    margin-bottom: 12px;
}

.cabor-actions button,
.cabor-actions a {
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

.cabor-actions button:hover,
.cabor-actions a:hover {
    background: #f3f4f6;
    border-color: #9ca3af;
    color: #111827;
}

</style>

<div class="row g-3">

@forelse($cabors as $item)
    @php
        $jumlahNomor = $item->nomors->count();
        $jumlahSpesialis = $item->nomors->flatMap->spesialis->count();

        // gunakan gambar default jika kosong
        $gambar = $item->gambar
            ? asset('storage/' . $item->gambar)
            : asset('admin/assets/img/iconuser.png');
    @endphp

    <div class="col-6">
        <div class="cabor-card d-flex align-items-start w-100">
            <div class="cabor-left me-3">
                <img src="{{ $gambar }}" class="cabor-img">
            </div>
            <div class="flex-grow-1 d-flex flex-column">
                <div class="cabor-title">
                    {{ $item->nama_cabor }}
                </div>
                <div class="cabor-subinfo mb-3">
                    {{ $jumlahNomor }} Nomor — {{ $jumlahSpesialis }} Spesialis
                </div>
                <div class="mt-auto d-flex gap-2 cabor-actions flex-wrap">
                    <a href="{{ route('admin.cabor.show', $item->id) }}"
                       class="btn btn-primary"
                       title="Detail">
                        <i class="fa fa-eye"></i>
                    </a>
                    <button class="btn btn-warning"
                            onclick='openEditModal(@json($item))'
                            title="Edit">
                        <i class="fa fa-edit"></i>
                    </button>
                    <form action="{{ route('admin.cabor.destroy', $item->id) }}"
                          method="POST"
                          data-confirm-delete
                          data-item-name="{{ $item->nama_cabor }}">
                        @csrf
                        @method('DELETE')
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
        <i class="fa fa-info-circle"></i> Belum ada data cabor.
    </div>
@endforelse

</div>

@if (empty($hidePagination))
    <div class="mt-4 d-flex justify-content-end">
        {{ $cabors->links('pagination::bootstrap-5') }}
    </div>
@endif