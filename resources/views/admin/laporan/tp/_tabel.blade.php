{{-- resources/views/admin/laporan/tp/_tabel.blade.php --}}

<style>
    .bg-group-personal { background-color: #f8f9fa !important; }
    .bg-group-kontak { background-color: #fff3cd !important; } 
    .bg-group-ktp { background-color: #cff4fc !important; } 
    .bg-group-profesi { background-color: #d1e7dd !important; } 
    .bg-group-dokumen { background-color: #e2e3e5 !important; } 
    
    .table-hover tbody tr:hover td.bg-group-personal { background-color: #e9ecef !important; }
    .table-hover tbody tr:hover td.bg-group-kontak { background-color: #ffe69c !important; }
    .table-hover tbody tr:hover td.bg-group-ktp { background-color: #b6effb !important; }
    .table-hover tbody tr:hover td.bg-group-profesi { background-color: #badbcc !important; }
    .table-hover tbody tr:hover td.bg-group-dokumen { background-color: #d3d6d8 !important; }

    .filter-row .form-select-sm {
        font-size: 11px !important;
        border: 1px solid #ebedf2 !important;
    }
    
    .filter-row label.small {
        font-size: 9.5px !important;
        letter-spacing: 0.3px;
        text-transform: uppercase;
    }

    .list-custom-web { 
        margin: 0; 
        padding-left: 15px; 
        list-style-type: square; 
    }
    .list-custom-web li { 
        margin-bottom: 3px; 
    }
</style>

<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <form action="{{ route('admin.laporan.tp') }}" method="GET" id="form-filter-laporan" class="m-0">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-2">
                
                <div class="d-flex align-items-center flex-grow-1" style="min-width: 200px;">
                    <h4 class="card-title fw-bold text-dark mb-0 text-nowrap">
                        <i class="fas fa-list me-2 text-primary"></i>Laporan Profil Tenaga Pendukung
                    </h4>
                </div>
                
                <div class="d-flex align-items-center flex-wrap gap-2 justify-content-end">
                    
                    <div class="input-group input-group-sm shadow-sm" style="width: 220px;">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fa fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0 bg-light" 
                               placeholder="Cari Nama/NIK/Kode..." 
                               value="{{ request('search') }}">
                    </div>

                    <div class="mx-1 border-start h-100" style="min-height: 25px;"></div>

                    <button type="button" class="btn btn-primary btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" data-bs-toggle="modal" data-bs-target="#importModalTp" title="Import Data Excel">
                        <i class="fas fa-file-import me-1"></i> Import
                    </button>

                    <button type="button" class="btn btn-success btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExport('excel')" title="Export ke Excel">
                        <i class="fas fa-file-excel"></i>
                    </button>
                    <button type="button" class="btn btn-danger btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExport('pdf')" title="Export ke PDF">
                        <i class="fas fa-file-pdf"></i>
                    </button>

                    @if(request()->hasAny(['search', 'peran', 'gender', 'provinsi_kode', 'kabupaten_kode', 'kecamatan_kode', 'desa_kode', 'pengurus_pbs_id', 'cabor_id', 'nomor_id', 'spesialis_id']))
                        <a href="{{ route('admin.laporan.tp') }}" class="btn btn-outline-danger btn-sm shadow-sm" title="Reset Filter"><i class="fa fa-times"></i></a>
                    @endif
                </div>
            </div>

            <div class="row g-2 filter-row p-2 bg-light rounded shadow-sm mx-0 mb-2">
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">Peran / Posisi</label>
                    <select name="peran" class="form-select form-select-sm border-0 shadow-none" onchange="this.form.submit()">
                        <option value="">Semua Peran</option>
                        @if(isset($masterPerans))
                            @foreach($masterPerans as $peranMaster)
                                <option value="{{ $peranMaster->nama_peran }}" {{ request('peran') == $peranMaster->nama_peran ? 'selected' : '' }}>
                                    {{ $peranMaster->nama_peran }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">Gender</label>
                    <select name="gender" class="form-select form-select-sm border-0 shadow-none" onchange="this.form.submit()">
                        <option value="">Semua</option>
                        <option value="putra" {{ request('gender') == 'putra' ? 'selected' : '' }}>Putra</option>
                        <option value="putri" {{ request('gender') == 'putri' ? 'selected' : '' }}>Putri</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">Prov. Domisili</label>
                    <select name="provinsi_kode" id="filter_prov" class="form-select form-select-sm border-0 shadow-none">
                        <option value="">Semua Provinsi</option>
                        @if(isset($provinces))
                            @foreach($provinces as $prov)
                                <option value="{{ $prov->kode }}" {{ request('provinsi_kode') == $prov->kode ? 'selected' : '' }}>{{ $prov->nama }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">Kab/Kota Domisili</label>
                    <select name="kabupaten_kode" id="filter_kab" class="form-select form-select-sm border-0 shadow-none" {{ !request('provinsi_kode') ? 'disabled' : '' }}>
                        <option value="">Semua Kab/Kota</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">Kec. Domisili</label>
                    <select name="kecamatan_kode" id="filter_kec" class="form-select form-select-sm border-0 shadow-none" {{ !request('kabupaten_kode') ? 'disabled' : '' }}>
                        <option value="">Semua Kecamatan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">Desa/Kel. Domisili</label>
                    <select name="desa_kode" id="filter_desa" class="form-select form-select-sm border-0 shadow-none" {{ !request('kecamatan_kode') ? 'disabled' : '' }}>
                        <option value="">Semua Desa</option>
                    </select>
                </div>
            </div>

            <div class="row g-2 filter-row p-2 bg-light rounded shadow-sm mx-0">
                <div class="col-md-3">
                    <label class="small fw-bold text-muted mb-1">Pengurus Besar (PB)</label>
                    <select name="pengurus_pbs_id" id="filter_pb" class="form-select form-select-sm border-0 shadow-none" onchange="this.form.submit()">
                        <option value="">Semua Pengurus Besar</option>
                        @if(isset($pengurusPbs))
                            @foreach($pengurusPbs as $pb)
                                <option value="{{ $pb->id }}" {{ request('pengurus_pbs_id') == $pb->id ? 'selected' : '' }}>{{ $pb->nama_singkat }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-md-3 border-start border-white">
                    <label class="small fw-bold text-muted mb-1">Cabor Binaan</label>
                    <select name="cabor_id" id="filter_cabor" class="form-select form-select-sm border-0 shadow-none" onchange="this.form.submit()" {{ !request('pengurus_pbs_id') ? 'disabled' : '' }}>
                        <option value="">Semua Cabor</option>
                        @if(isset($caborsFilter))
                            @foreach($caborsFilter as $cb)
                                <option value="{{ $cb->id }}" {{ request('cabor_id') == $cb->id ? 'selected' : '' }}>{{ $cb->nama_cabor }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">Nomor Cabor</label>
                    <select name="nomor_id" id="filter_nomor" class="form-select form-select-sm border-0 shadow-none" onchange="this.form.submit()" {{ !request('cabor_id') ? 'disabled' : '' }}>
                        <option value="">Semua Nomor</option>
                        @if(isset($nomorsFilter))
                            @foreach($nomorsFilter as $nm)
                                <option value="{{ $nm->id }}" {{ request('nomor_id') == $nm->id ? 'selected' : '' }}>{{ $nm->no_cabor }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold text-muted mb-1">Spesialisasi</label>
                    <select name="spesialis_id" id="filter_spesialis" class="form-select form-select-sm border-0 shadow-none" {{ !request('nomor_id') ? 'disabled' : '' }}>
                        <option value="">Semua Spesialisasi</option>
                        @if(isset($spesialisFilter))
                            @foreach($spesialisFilter as $sp)
                                <option value="{{ $sp->id }}" {{ request('spesialis_id') == $sp->id ? 'selected' : '' }}>{{ $sp->spesialis }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">Filter</button>
                </div>
            </div>

        </div>
    </form>
    
    <div class="card-body px-3 pb-3 mt-2" style="overflow: hidden;">
        <div class="table-responsive pb-2" style="border: 1px solid #ebedf2; border-radius: 5px; min-height: 350px;">
            <table class="table table-bordered table-hover align-middle mb-0 text-nowrap" style="font-size: 12px;">
                <thead class="text-center fw-bold text-dark align-middle">
                    <tr>
                        <th rowspan="2" class="border-end bg-white">No</th>
                        <th rowspan="2" class="border-end bg-white text-primary">Aksi</th>
                        <th colspan="9" class="border-bottom bg-group-personal">1. INFORMASI PERSONAL</th>
                        <th colspan="3" class="border-bottom bg-group-kontak text-dark">2. KONTAK & DOMISILI</th>
                        <th colspan="3" class="border-bottom bg-group-ktp text-dark">ALAMAT ASAL / KTP</th>
                        <th colspan="4" class="border-bottom bg-group-profesi text-dark">3. DATA PROFESI & CABOR BINAAN</th>
                        <th colspan="2" class="border-bottom bg-group-dokumen text-dark">4. PENDIDIKAN & SERTIFIKASI</th>
                    </tr>
                    <tr>
                        <th class="bg-group-personal">Nama Lengkap</th>
                        <th class="bg-group-personal">Kode Pendukung</th>
                        <th class="bg-group-personal">NIK</th>
                        <th class="bg-group-personal">Gender</th>
                        <th class="bg-group-personal">Agama</th>
                        <th class="bg-group-personal">Tempat Lahir</th>
                        <th class="bg-group-personal">Tanggal Lahir</th>
                        <th class="bg-group-personal">Usia</th>
                        <th class="bg-group-personal">Status Akun</th>

                        <th class="bg-group-kontak">Email</th>
                        <th class="bg-group-kontak">No. HP / WA</th>
                        <th class="bg-group-kontak">Alamat Domisili</th>

                        <th class="bg-group-ktp">Status KTP</th>
                        <th class="bg-group-ktp">Alamat Sesuai KTP</th>
                        <th class="bg-group-ktp">Kab/Kota Asal</th>

                        <th class="bg-group-profesi" style="min-width: 130px;">Peran / Profesi</th>
                        <th class="bg-group-profesi" style="min-width: 120px;">Pengurus Besar</th>
                        <th class="bg-group-profesi" style="min-width: 140px;">Cabang Olahraga</th>
                        <th class="bg-group-profesi" style="min-width: 200px;">Nomor & Spesialisasi</th>

                        <th class="bg-group-dokumen">Pendidikan Terakhir</th>
                        <th class="bg-group-dokumen">Sertifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tenagaPendukungs as $item)
                        @php
                            $isKtpSama = ($item->provinsi_kode == $item->ktp_provinsi_kode && 
                                          $item->kabupaten_kode == $item->ktp_kabupaten_kode && 
                                          $item->kecamatan_kode == $item->ktp_kecamatan_kode && 
                                          $item->desa_kode == $item->ktp_desa_kode && 
                                          $item->alamat_detail == $item->ktp_alamat_detail) || empty($item->ktp_provinsi_kode);
                            
                            $hasCabor = $item->cabors && $item->cabors->count() > 0;
                            $totalRows = $hasCabor ? $item->cabors->count() : 1;
                            $isFirstTpRow = true;
                        @endphp

                        @if(!$hasCabor)
                            <tr>
                                <td class="text-center border-end fw-bold text-muted bg-white">{{ ($tenagaPendukungs->currentPage()-1)*$tenagaPendukungs->perPage()+$loop->iteration }}</td>
                                <td class="text-center border-end bg-white">
                                    <a href="{{ route('admin.tenaga-pendukung.show', $item->id) }}" class="btn btn-sm btn-info text-white shadow-sm py-1 px-2" data-bs-toggle="tooltip" title="Lihat Profil"><i class="fa fa-eye"></i></a>
                                </td>
                                
                                <td class="fw-bold bg-group-personal text-primary">{{ $item->nama_lengkap }}</td>
                                <td class="text-center bg-group-personal fw-bold">{{ $item->kode_pendukung ?? '-' }}</td>
                                <td class="text-center bg-group-personal">{{ $item->nik ?? '-' }}</td>
                                <td class="text-center bg-group-personal">{{ ucfirst($item->gender) }}</td>
                                <td class="text-center bg-group-personal">{{ $item->agama ?? '-' }}</td>
                                <td class="bg-group-personal">{{ $item->tempat_lahir ?? '-' }}</td>
                                <td class="text-center bg-group-personal">{{ $item->tanggal_lahir ? date('d/m/Y', strtotime($item->tanggal_lahir)) : '-' }}</td>
                                <td class="text-center bg-group-personal">{{ $item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->age . ' Thn' : '-' }}</td>
                                <td class="text-center bg-group-personal">
                                    @if($item->status == 'aktif') <span class="badge bg-success">Aktif</span> @else <span class="badge bg-danger">Nonaktif</span> @endif
                                </td>

                                <td class="bg-group-kontak">{{ $item->user->email ?? '-' }}</td>
                                <td class="text-center bg-group-kontak">{{ $item->nomor_hp ?? '-' }}</td>
                                <td class="bg-group-kontak">
                                    {{ $item->alamat_detail ?? '-' }}<br>
                                    <small class="text-muted">{{ $item->desa->nama ?? '' }}, {{ $item->kecamatan->nama ?? '' }}, {{ $item->kabupaten->nama ?? '' }}</small>
                                </td>

                                <td class="text-center bg-group-ktp">
                                    @if($isKtpSama) <span class="badge bg-white text-secondary border">Sama</span> @else <span class="badge bg-warning text-dark">Beda</span> @endif
                                </td>
                                <td class="bg-group-ktp text-wrap" style="min-width: 200px;">@if($isKtpSama) <span class="text-muted fst-italic">Sesuai domisili</span> @else {{ $item->ktp_alamat_detail ?? '-' }} @endif</td>
                                <td class="bg-group-ktp">@if($isKtpSama) <span class="text-muted fst-italic">Sesuai domisili</span> @else {{ $item->ktpKabupaten->nama ?? '-' }} @endif</td>

                                <td class="fw-bold bg-group-profesi align-middle text-center">{{ $item->peran }}</td>
                                
                                <td class="bg-group-profesi text-center align-middle" colspan="3">
                                    <span class="badge bg-success-gradient"><i class="fas fa-globe me-1"></i> Berlaku Umum (Semua PB & Cabor)</span>
                                </td>

                                <td class="text-center bg-group-dokumen">{{ $item->pendidikan_terakhir ?? '-' }}</td>
                                <td class="bg-group-dokumen text-wrap" style="max-width: 150px;">{{ $item->sertifikasi ?? '-' }}</td>
                            </tr>
                        @else
                            @php
                                $groupedByPB = $item->cabors->groupBy('pengurus_pbs_id');
                            @endphp

                            @foreach($groupedByPB as $pbId => $caborsInPb)
                                @php $caborLoopIndex = 0; @endphp
                                
                                @foreach($caborsInPb as $cabor)
                                    <tr>
                                        @if($isFirstTpRow)
                                            <td class="text-center border-end fw-bold text-muted bg-white align-middle" rowspan="{{ $totalRows }}">{{ ($tenagaPendukungs->currentPage()-1)*$tenagaPendukungs->perPage()+$loop->parent->parent->iteration }}</td>
                                            <td class="text-center border-end bg-white align-middle" rowspan="{{ $totalRows }}">
                                                <a href="{{ route('admin.tenaga-pendukung.show', $item->id) }}" class="btn btn-sm btn-info text-white shadow-sm py-1 px-2" data-bs-toggle="tooltip" title="Lihat Profil"><i class="fa fa-eye"></i></a>
                                            </td>
                                            
                                            <td class="fw-bold bg-group-personal text-primary align-middle" rowspan="{{ $totalRows }}">{{ $item->nama_lengkap }}</td>
                                            <td class="text-center bg-group-personal fw-bold align-middle" rowspan="{{ $totalRows }}">{{ $item->kode_pendukung ?? '-' }}</td>
                                            <td class="text-center bg-group-personal align-middle" rowspan="{{ $totalRows }}">{{ $item->nik ?? '-' }}</td>
                                            <td class="text-center bg-group-personal align-middle" rowspan="{{ $totalRows }}">{{ ucfirst($item->gender) }}</td>
                                            <td class="text-center bg-group-personal align-middle" rowspan="{{ $totalRows }}">{{ $item->agama ?? '-' }}</td>
                                            <td class="bg-group-personal align-middle" rowspan="{{ $totalRows }}">{{ $item->tempat_lahir ?? '-' }}</td>
                                            <td class="text-center bg-group-personal align-middle" rowspan="{{ $totalRows }}">{{ $item->tanggal_lahir ? date('d/m/Y', strtotime($item->tanggal_lahir)) : '-' }}</td>
                                            <td class="text-center bg-group-personal align-middle" rowspan="{{ $totalRows }}">{{ $item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->age . ' Thn' : '-' }}</td>
                                            <td class="text-center bg-group-personal align-middle" rowspan="{{ $totalRows }}">
                                                @if($item->status == 'aktif') <span class="badge bg-success">Aktif</span> @else <span class="badge bg-danger">Nonaktif</span> @endif
                                            </td>

                                            <td class="bg-group-kontak align-middle" rowspan="{{ $totalRows }}">{{ $item->user->email ?? '-' }}</td>
                                            <td class="text-center bg-group-kontak align-middle" rowspan="{{ $totalRows }}">{{ $item->nomor_hp ?? '-' }}</td>
                                            <td class="bg-group-kontak align-middle" rowspan="{{ $totalRows }}">
                                                {{ $item->alamat_detail ?? '-' }}<br>
                                                <small class="text-muted">{{ $item->desa->nama ?? '' }}, {{ $item->kecamatan->nama ?? '' }}, {{ $item->kabupaten->nama ?? '' }}</small>
                                            </td>

                                            <td class="text-center bg-group-ktp align-middle" rowspan="{{ $totalRows }}">
                                                @if($isKtpSama) <span class="badge bg-white text-secondary border">Sama</span> @else <span class="badge bg-warning text-dark">Beda</span> @endif
                                            </td>
                                            <td class="bg-group-ktp text-wrap align-middle" style="min-width: 200px;" rowspan="{{ $totalRows }}">@if($isKtpSama) <span class="text-muted fst-italic">Sesuai domisili</span> @else {{ $item->ktp_alamat_detail ?? '-' }} @endif</td>
                                            <td class="bg-group-ktp align-middle" rowspan="{{ $totalRows }}">@if($isKtpSama) <span class="text-muted fst-italic">Sesuai domisili</span> @else {{ $item->ktpKabupaten->nama ?? '-' }} @endif</td>

                                            <td class="fw-bold bg-group-profesi text-center align-middle" rowspan="{{ $totalRows }}">{{ $item->peran }}</td>
                                        @endif

                                        @if($caborLoopIndex == 0)
                                            <td class="bg-group-profesi fw-bold text-center align-middle" rowspan="{{ $caborsInPb->count() }}">
                                                {{ $cabor->pengurusPb->nama_singkat ?? 'Tanpa PB' }}
                                            </td>
                                        @endif

                                        <td class="bg-group-profesi align-middle text-center">
                                            <span class="badge bg-primary px-2 py-1">{{ $cabor->nama_cabor }}</span>
                                        </td>

                                        <td class="bg-group-profesi align-top">
                                            @php
                                                $relatedNomors = $item->nomors ? $item->nomors->where('cabor_id', $cabor->id) : collect();
                                            @endphp
                                            @if($relatedNomors->count() > 0)
                                                <ul class="list-custom-web">
                                                    @foreach($relatedNomors as $nomor)
                                                        <li>
                                                            <div class="fw-bold text-dark"><i class="fas fa-running text-secondary me-1"></i>{{ $nomor->no_cabor }}</div>
                                                            @php
                                                                $relatedSpesialis = $item->spesialisasis ? $item->spesialisasis->where('cabor_nomor_id', $nomor->id) : collect();
                                                            @endphp
                                                            @if($relatedSpesialis->count() > 0)
                                                                <div class="ps-2" style="font-size: 11px;">
                                                                    @foreach($relatedSpesialis as $spesialis)
                                                                        <div class="text-muted"><i class="fas fa-angle-right me-1"></i>{{ $spesialis->spesialis }}</div>
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <div class="text-center text-muted fst-italic mt-1">Semua Nomor</div>
                                            @endif
                                        </td>

                                        @if($isFirstTpRow)
                                            <td class="text-center bg-group-dokumen align-middle" rowspan="{{ $totalRows }}">{{ $item->pendidikan_terakhir ?? '-' }}</td>
                                            <td class="bg-group-dokumen text-wrap align-middle" style="max-width: 150px;" rowspan="{{ $totalRows }}">{{ $item->sertifikasi ?? '-' }}</td>
                                        @endif
                                        
                                    </tr>
                                    @php 
                                        $isFirstTpRow = false; 
                                        $caborLoopIndex++;
                                    @endphp
                                @endforeach
                            @endforeach
                        @endif

                    @empty
                        <tr><td colspan="21" class="text-center p-5 text-muted bg-white">Belum ada data tenaga pendukung yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3 d-flex justify-content-between align-items-center">
            <div class="small text-muted">Menampilkan {{ $tenagaPendukungs->firstItem() ?? 0 }} - {{ $tenagaPendukungs->lastItem() ?? 0 }} dari {{ $tenagaPendukungs->total() }} baris</div>
            <div>{{ $tenagaPendukungs->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>

<div class="modal fade" id="importModalTp" tabindex="-1" aria-labelledby="importModalLabelTp" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.laporan.tp.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-dark" id="importModalLabelTp">
                        <i class="fas fa-file-import me-2 text-primary"></i>Import Data Tenaga Pendukung
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    
                    <div class="alert alert-info border-0 shadow-sm small">
                        <i class="fas fa-info-circle me-1"></i> Pastikan urutan dan nama kolom pada file Excel yang Anda upload sama persis dengan template. Sistem otomatis melakukan <b>Update</b> jika NIK atau Kode TP sudah ada.
                    </div>
                    
                    <div class="mb-4 p-3 bg-light rounded border">
                        <label class="form-label fw-bold text-dark mb-1">1. Unduh Template</label>
                        <p class="small text-muted mb-2">Gunakan file ini sebagai format dasar pengisian data.</p>
                        <a href="{{ route('admin.laporan.tp.template') }}" class="btn btn-success btn-sm shadow-sm">
                            <i class="fas fa-download me-1"></i> Download Template Excel
                        </a>
                    </div>
                    
                    <div class="mb-2">
                        <label for="file_excel" class="form-label fw-bold text-dark mb-1">2. Upload File Excel <span class="text-danger">*</span></label>
                        <p class="small text-muted mb-2">Pilih file berformat .xlsx atau .xls yang sudah diisi.</p>
                        <input class="form-control border-2" type="file" id="file_excel" name="file_excel" accept=".xlsx, .xls, .csv" required>
                    </div>

                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-bold shadow-sm">
                        <i class="fas fa-upload me-1"></i> Upload & Import Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function doExport(type) {
        const form = document.getElementById('form-filter-laporan');
        const formData = new FormData(form);
        const params = new URLSearchParams(formData);
        
        params.append('export', type);
        
        window.location.href = "{{ route('admin.laporan.tp') }}?" + params.toString();
    }

    $(document).ready(function() {
        let oldKab = "{{ request('kabupaten_kode') }}";
        let oldKec = "{{ request('kecamatan_kode') }}";
        let oldDesa = "{{ request('desa_kode') }}";

        $('#filter_prov').change(function() {
            let prov = $(this).val();
            $('#filter_kab').html('<option value="">Semua Kab/Kota</option>').prop('disabled', !prov);
            $('#filter_kec').html('<option value="">Semua Kecamatan</option>').prop('disabled', true);
            $('#filter_desa').html('<option value="">Semua Desa</option>').prop('disabled', true);

            if (prov) {
                $.get('/admin/kabupaten/' + prov, function(data) {
                    $.each(data, function(i, item) {
                        let selected = (oldKab == item.kode) ? 'selected' : '';
                        $('#filter_kab').append('<option value="' + item.kode + '" ' + selected + '>' + item.nama + '</option>');
                    });
                    if (oldKab) { $('#filter_kab').trigger('change'); oldKab = ''; }
                });
            }
        }).trigger('change');

        $('#filter_kab').change(function() {
            let kab = $(this).val();
            $('#filter_kec').html('<option value="">Semua Kecamatan</option>').prop('disabled', !kab);
            $('#filter_desa').html('<option value="">Semua Desa</option>').prop('disabled', true);

            if (kab) {
                $.get('/admin/kecamatan/' + kab, function(data) {
                    $.each(data, function(i, item) {
                        let selected = (oldKec == item.kode) ? 'selected' : '';
                        $('#filter_kec').append('<option value="' + item.kode + '" ' + selected + '>' + item.nama + '</option>');
                    });
                    if (oldKec) { $('#filter_kec').trigger('change'); oldKec = ''; }
                });
            }
        });

        $('#filter_kec').change(function() {
            let kec = $(this).val();
            $('#filter_desa').html('<option value="">Semua Desa</option>').prop('disabled', !kec);

            if (kec) {
                $.get('/admin/desa/' + kec, function(data) {
                    $.each(data, function(i, item) {
                        let selected = (oldDesa == item.kode) ? 'selected' : '';
                        $('#filter_desa').append('<option value="' + item.kode + '" ' + selected + '>' + item.nama + '</option>');
                    });
                    oldDesa = '';
                });
            }
        });
    });
</script>