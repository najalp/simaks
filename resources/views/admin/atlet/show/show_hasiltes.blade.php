{{-- resources/views/admin/atlet/show/show_hasiltes.blade.php --}}

@php
    $kategoriTes = \App\Models\TesKategori::orderBy('nama_kategori')->get();
    $activeKategoriId = request('kategori_id', $kategoriTes->first()->id ?? null);
@endphp

<div class="card shadow-sm">
    <div class="card-body">

        <h5 class="fw-bold mb-3">
            <i class="fa fa-poll me-2"></i> Hasil Tes Atlet
        </h5>

        <ul class="nav nav-tabs mb-3">
            @foreach($kategoriTes as $kategori)
                <li class="nav-item">
                    <a href="{{ route('admin.atlet.show', [
                            'atlet' => $atlet->id,
                            'tab'   => 'hasiltes',
                            'kategori_id' => $kategori->id,
                            'from_cabor' => request()->query('from_cabor')
                        ]) }}"
                        class="nav-link {{ $kategori->id == $activeKategoriId ? 'active' : '' }}">
                        {{ $kategori->nama_kategori }}
                    </a>
                </li>
            @endforeach
        </ul>

        @if($activeKategoriId)
            @include('admin.atlet.show.hasiltes_form', [
                'kategori_id' => $activeKategoriId,
                'atlet' => $atlet
            ])
        @else
            <p class="text-muted">Belum ada kategori tes.</p>
        @endif

    </div>
</div>
