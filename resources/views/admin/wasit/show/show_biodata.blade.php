{{-- resources/views/admin/wasit/show/show_biodata.blade.php --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-light fw-bold">Detail Data Pribadi Wasit</div>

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

            {!! $field('Nama Lengkap', $wasit->nama_lengkap) !!}
            {!! $field('Jenis Kelamin', ucfirst($wasit->gender)) !!}

            {!! $field('Tempat Lahir', $wasit->tempat_lahir) !!}
            {!! $field('Tanggal Lahir', $wasit->tanggal_lahir?->translatedFormat('d F Y')) !!}
            {!! $field('Agama', $wasit->agama) !!}

            {!! $field('Nomor HP', $wasit->nomor_hp) !!}
            {!! $field('Email Kontak', $wasit->email) !!}

            {!! $field('Lisensi', $wasit->lisensi) !!}
            {!! $field('Tingkat / Level', $wasit->tingkat) !!}
            {!! $field('Pengalaman (Tahun)', $wasit->pengalaman_tahun) !!}

            <div class="col-md-12 mt-3">
                <h6 class="fw-bold">Dokumen Identitas Fisik</h6>
                <p>
                    File KTP:
                    {!! $wasit->file_ktp
                        ? '<a href="'.asset('storage/' . $wasit->file_ktp).'" target="_blank" class="badge bg-success">
                           <i class="fa fa-file-pdf me-1"></i> Lihat KTP
                           </a>'
                        : '<span class="badge bg-danger">Belum Diunggah</span>' !!}

                    <span class="mx-3">|</span>

                    File Ijazah:
                    {!! $wasit->file_ijazah
                        ? '<a href="'.asset('storage/' . $wasit->file_ijazah).'" target="_blank" class="badge bg-success">
                           <i class="fa fa-file-pdf me-1"></i> Lihat Ijazah
                           </a>'
                        : '<span class="badge bg-danger">Belum Diunggah</span>' !!}
                </p>
            </div>

        </div>
    </div>
</div>
