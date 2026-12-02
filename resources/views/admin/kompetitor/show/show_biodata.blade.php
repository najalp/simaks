{{-- resources/views/admin/kompetitor/show/show_biodata.blade.php --}}

<div class="card shadow-sm border-0">
    <div class="card-header bg-light fw-bold">Biodata Kompetitor</div>
    <div class="card-body">

        <div class="row">

            @php
                $field = fn($title, $value) => "
                    <div class='col-md-4 mb-3'>
                        <strong>{$title}</strong>
                        <p>" . ($value ?: '-') . "</p>
                    </div>
                ";
            @endphp

            {!! $field('Nama Lengkap', $kompetitor->nama_lengkap) !!}
            {!! $field('Jenis Kelamin', ucfirst($kompetitor->gender)) !!}
            {!! $field('NIK', $kompetitor->nik) !!}

            {!! $field('Tempat Lahir', $kompetitor->tempat_lahir) !!}
            {!! $field('Tanggal Lahir', $kompetitor->tanggal_lahir) !!}
            {!! $field('Agama', $kompetitor->agama) !!}

            {!! $field('No HP', $kompetitor->no_hp) !!}
            {!! $field('Tinggi Badan', $kompetitor->tinggi_badan ? $kompetitor->tinggi_badan.' cm' : null) !!}
            {!! $field('Berat Badan', $kompetitor->berat_badan ? $kompetitor->berat_badan.' kg' : null) !!}

            {!! $field('Nama Ayah', $kompetitor->nama_ayah) !!}
            {!! $field('Nama Ibu', $kompetitor->nama_ibu) !!}

            {!! $field('Asal Sekolah', $kompetitor->asal_sekolah) !!}
            {!! $field('Asal Pembinaan', $kompetitor->asal_pembinaan) !!}
            {!! $field('Nama Pembinaan', $kompetitor->nama_pembinaan) !!}

            {!! $field('NISN', $kompetitor->nisn) !!}
            {!! $field('BPJS Kesehatan', $kompetitor->bpjs_kesehatan) !!}
            {!! $field('BPJS Ketenagakerjaan', $kompetitor->bpjs_ketenagakerjaan) !!}

        </div>

    </div>
</div>
