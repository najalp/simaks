{{-- resources/views/admin/atlet/show/show_biodata.blade.php --}}

<div class="card shadow-sm border-0">
    <div class="card-header bg-light fw-bold">Biodata Atlet</div>
    <div class="card-body">

        <div class="row">

            @php
                $field = fn($title,$value) => "
                    <div class='col-md-4 mb-3'>
                        <strong>{$title}</strong>
                        <p>".($value ?: '-')."</p>
                    </div>
                ";
            @endphp

            {!! $field('Nama Lengkap', $atlet->nama_lengkap) !!}
            {!! $field('Jenis Kelamin', ucfirst($atlet->gender)) !!}
            {!! $field('NIK', $atlet->nik) !!}

            {!! $field('Tempat Lahir', $atlet->tempat_lahir) !!}
            {!! $field('Tanggal Lahir', $atlet->tanggal_lahir) !!}
            {!! $field('Agama', $atlet->agama) !!}

            {!! $field('No HP', $atlet->no_hp) !!}
            {!! $field('Tinggi Badan', $atlet->tinggi_badan ? $atlet->tinggi_badan.' cm' : null) !!}
            {!! $field('Berat Badan', $atlet->berat_badan ? $atlet->berat_badan.' kg' : null) !!}

            {!! $field('Nama Ayah', $atlet->nama_ayah) !!}
            {!! $field('Nama Ibu', $atlet->nama_ibu) !!}

            {!! $field('Asal Sekolah', $atlet->asal_sekolah) !!}
            {!! $field('Asal Pembinaan', $atlet->asal_pembinaan) !!}
            {!! $field('Nama Pembinaan', $atlet->nama_pembinaan) !!}

            {!! $field('NISN', $atlet->nisn) !!}
            {!! $field('BPJS Kesehatan', $atlet->bpjs_kesehatan) !!}
            {!! $field('BPJS Ketenagakerjaan', $atlet->bpjs_ketenagakerjaan) !!}

        </div>

    </div>
</div>
