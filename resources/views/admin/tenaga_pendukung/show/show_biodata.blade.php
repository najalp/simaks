{{-- resources/views/admin/tenaga_pendukung/show/show_biodata.blade.php --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-light fw-bold">Detail Data Pribadi</div>
    <div class="card-body">

        <div class="row">

            @php
                $field = fn($title, $value, $col = 4) => "
                    <div class='col-md-{$col} mb-3'>
                        <strong>{$title}</strong>
                        <p>".($value ?: '-')."</p>
                    </div>
                ";
            @endphp

            {!! $field('Nama Lengkap', $tenaga->nama_lengkap) !!}
            {!! $field('Jenis Kelamin', ucfirst($tenaga->gender)) !!}
            {!! $field('NIK', $tenaga->nik) !!}

            {!! $field('Tempat Lahir', $tenaga->tempat_lahir) !!}
            {!! $field('Tanggal Lahir', $tenaga->tanggal_lahir?->translatedFormat('d F Y')) !!}
            {!! $field('Agama', $tenaga->agama) !!}

            {!! $field('Nomor HP', $tenaga->nomor_hp) !!}
            {!! $field('Email Kontak', $tenaga->email) !!}
            {!! $field('Pendidikan Terakhir', $tenaga->pendidikan_terakhir) !!}

            <div class="col-md-12 mt-3">
                <h6 class="fw-bold">Dokumen Identitas Fisik</h6>
                <p>
                    File KTP:
                    {!! $tenaga->file_ktp
                        ? '<a href="'.asset('storage/' . $tenaga->file_ktp).'" target="_blank" class="badge bg-success"><i class="fa fa-file me-1"></i> Lihat KTP</a>'
                        : '<span class="badge bg-danger">Belum Diunggah</span>' !!}
                    <span class="mx-3">|</span>
                    File Ijazah:
                    {!! $tenaga->file_ijazah
                        ? '<a href="'.asset('storage/' . $tenaga->file_ijazah).'" target="_blank" class="badge bg-success"><i class="fa fa-file me-1"></i> Lihat Ijazah</a>'
                        : '<span class="badge bg-danger">Belum Diunggah</span>' !!}
                </p>
            </div>

        </div>

    </div>
</div>
