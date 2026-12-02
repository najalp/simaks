{{-- resources/views/admin/atlet/show/tabs.blade.php --}}

@php
    $tabs = [
        'grafik'   => 'Grafik Perkembangan',
        'biodata'  => 'Biodata',
        'alamat'   => 'Alamat',
        'dokumen'  => 'Dokumen',
        'prestasi' => 'Prestasi',
        'hasiltes' => 'Hasil Tes Umum',
        'fisikumum'   => 'Tes Fisik Umum',
        'headtohead'   => 'Head to Head',
    ];

    $extraParams = [];

    if (request()->has('fromCabor')) {
        $extraParams['fromCabor'] = request()->get('fromCabor');
    }
@endphp

<ul class="nav nav-tabs mt-4">

    @foreach($tabs as $key => $label)

        <li class="nav-item">
            <a href="{{ route('admin.atlet.show', [
                    'atlet' => $atlet->id,
                    'tab'   => $key,
                    'from_cabor' => request()->query('from_cabor')
                ]) }}"
               class="nav-link {{ $activeTab == $key ? 'active' : '' }}">
                {{ $label }}
            </a>
        </li>

    @endforeach

</ul>
