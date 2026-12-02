{{-- resources/views/admin/wasit/partials/_cards_wasit.blade.php --}}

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

.badge-cabor {
    background: #dbeafe;
    color: #1e3a8a;
    font-size: 0.75rem;
    padding: 4px 8px;
    border-radius: 6px;
}
</style>

<div class="row g-3">

@forelse($wasits as $item)
    @php $foto = $item->foto_url; @endphp

    <div class="col-12 col-lg-6">
        <div class="cabor-card d-flex align-items-start w-100">

            <img src="{{ $foto }}" class="cabor-img" alt="Foto {{ $item->nama_lengkap }}">

            <div class="flex-grow-1 d-flex flex-column">

                <div class="cabor-title">
                    {{ strtoupper($item->nama_lengkap) }}
                </div>

                <div class="cabor-subinfo">
                    <strong>NIK:</strong> {{ $item->nik ?? '-' }} <br>
                    <strong>Email:</strong> {{ $item->email ?? '-' }} <br>
                    <strong>HP:</strong> {{ $item->no_hp ?? '-' }} <br>
                    <strong>Usia:</strong> {{ $item->usia }} <br>

                    <strong>Gender:</strong>
                    <span class="badge bg-{{ $item->gender === 'putra' ? 'primary' : 'danger' }}">
                        {{ ucfirst($item->gender) }}
                    </span> <br>

                    <strong>Lisensi:</strong> {{ $item->lisensi ?? '-' }} <br>
                    <strong>Tingkat:</strong> {{ $item->tingkat ?? '-' }} <br>

                    {{-- === CABOR MULTIPLE === --}}
                    <strong>Cabor:</strong><br>

                    @forelse ($item->cabors as $cabor)
                        <span class="badge badge-cabor mb-1 me-1">
                            <i class="fa fa-futbol me-1"></i> {{ $cabor->nama_cabor }}
                        </span>
                    @empty
                        <span class="text-muted">Belum memilih cabor</span>
                    @endforelse

                </div>

                <div class="mt-auto d-flex gap-2 cabor-actions flex-wrap">

                    <a href="{{ route('admin.wasit.show', $item) }}"
                       class="btn btn-primary"
                       title="Detail">
                        <i class="fa fa-eye"></i>
                    </a>

                    <a href="{{ route('admin.wasit.edit', $item) }}"
                       class="btn btn-warning"
                       title="Edit">
                        <i class="fa fa-edit"></i>
                    </a>

                    <form action="{{ route('admin.wasit.destroy', $item) }}"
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
        <i class="fa fa-info-circle me-1"></i> Belum ada data wasit.
    </div>
@endforelse

</div>

@if($wasits instanceof \Illuminate\Pagination\LengthAwarePaginator)
<div class="mt-4 d-flex justify-content-end">
    {{ $wasits->links('pagination::bootstrap-5') }}
</div>
@endif
