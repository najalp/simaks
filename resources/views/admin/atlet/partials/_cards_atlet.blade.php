{{-- resources/views/admin/atlet/partials/_cards_atlet.blade.php --}}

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

@forelse($atlets as $item)

    @php
        $foto = $item->foto
            ? asset('storage/' . $item->foto)
            : asset('admin/assets/img/iconuser.png');
    @endphp

    <div class="col-6">
        <div class="cabor-card d-flex align-items-start w-100">

            <div class="cabor-left">
                <img src="{{ $foto }}" class="cabor-img">
            </div>

            <div class="flex-grow-1 d-flex flex-column">

                <div class="cabor-title">
                    {{ strtoupper($item->nama_lengkap) }}
                </div>

                <div class="mb-1">
                    <small class="text-muted">ID: {{ $item->user_id ? optional(\App\Models\User::find($item->user_id))->kode_atlet ?? '-' : '-' }}
                    </small>
                </div>


                <div class="cabor-subinfo">
                    <strong>Gender:</strong> {{ ucfirst($item->gender) }} <br>
                    <strong>Cabor:</strong> {{ $item->cabor->nama_cabor ?? '-' }} <br>
                    <strong>Nomor:</strong> {{ $item->nomor->no_cabor ?? '-' }} <br>
                    <strong>Spesialis:</strong> {{ $item->spesialis->spesialis ?? '-' }}<br>
                    <strong>Kategori:</strong> {{ $item->kategori->nama_kategori ?? '-' }}
                </div>

                <div class="mt-auto d-flex gap-2 cabor-actions flex-wrap">
                    <a href="{{ route('admin.atlet.show', [
                            'atlet' => $item->id,
                            'from_cabor' => $cabor->id ?? null
                        ]) }}"
                        class="btn btn-primary"
                        title="Detail">
                        <i class="fa fa-eye"></i>
                    </a>

                    <a href="{{ route('admin.atlet.edit', [
                            'atlet' => $item->id,
                            'cabor_id' => $cabor->id ?? null
                        ]) }}"
                       class="btn btn-warning"
                       title="Edit">
                        <i class="fa fa-edit"></i>
                    </a>

                    <form action="{{ route('admin.atlet.destroy', $item->id) }}"
                          method="POST"
                          data-confirm-delete
                          data-item-name="{{ $item->nama_lengkap }}">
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
        <i class="fa fa-info-circle"></i> Belum ada data atlet.
    </div>
@endforelse

</div>

<div class="mt-4 d-flex justify-content-end">
    {{ $atlets->links('pagination::bootstrap-5') }}
</div>
