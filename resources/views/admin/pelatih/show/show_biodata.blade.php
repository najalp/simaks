{{-- resources/views/admin/pelatih/show/show_biodata.blade.php --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-light fw-bold">Detail Data Pribadi</div>
    <div class="card-body">

        <div class="row">

            @php
                // Helper function untuk menampilkan field data
                $field = fn($title, $value, $col = 4) => "
                    <div class='col-md-{$col} mb-3'>
                        <strong>{$title}</strong>
                        <p>".($value ?: '-')."</p>
                    </div>
                ";
            @endphp

            {!! $field('Nama Lengkap', $pelatih->nama_lengkap) !!}
            {!! $field('Jenis Kelamin', ucfirst($pelatih->gender)) !!}
            {!! $field('NIK', $pelatih->nik) !!}

            {!! $field('Tempat Lahir', $pelatih->tempat_lahir) !!}
            {!! $field('Tanggal Lahir', $pelatih->tanggal_lahir->translatedFormat('d F Y')) !!}
            {!! $field('Agama', $pelatih->agama) !!}

            {!! $field('Nomor HP', $pelatih->nomor_hp) !!}
            {!! $field('Email Kontak', $pelatih->email) !!}
            {!! $field('Pendidikan Terakhir', $pelatih->pendidikan_terakhir) !!}
            
            {{-- Dokumen Wajib --}}
            <div class='col-md-12 mt-3'>
                <h6 class="fw-bold">Dokumen Identitas Fisik</h6>
                <p>
                    File KTP: {!! $pelatih->file_ktp ? '<a href="'.asset('storage/' . $pelatih->file_ktp).'" target="_blank" class="badge bg-success"><i class="fa fa-file-pdf me-1"></i> Lihat KTP</a>' : '<span class="badge bg-danger">Belum Diunggah</span>' !!}
                    <span class="mx-3">|</span>
                    File Ijazah: {!! $pelatih->file_ijazah ? '<a href="'.asset('storage/' . $pelatih->file_ijazah).'" target="_blank" class="badge bg-success"><i class="fa fa-file-pdf me-1"></i> Lihat Ijazah</a>' : '<span class="badge bg-danger">Belum Diunggah</span>' !!}
                </p>
            </div>
            
        </div>

    </div>
</div>