{{-- resources/views/admin/laporan/wasit/_table.blade.php --}}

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
    <form action="{{ route('admin.laporan.wasit') }}" method="GET" id="form-filter-laporan" class="m-0">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-2">
                
                <div class="d-flex align-items-center flex-grow-1" style="min-width: 200px;">
                    <h4 class="card-title fw-bold text-dark mb-0 text-nowrap">
                        <i class="fas fa-list me-2 text-primary"></i>Laporan Profil Wasit & Juri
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

                    <button type="button" class="btn btn-primary btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" data-bs-toggle="modal" data-bs-target="#importModalWasit" title="Import Data Excel">
                        <i class="fas fa-file-import me-1"></i> Import
                    </button>

                    <button type="button" class="btn btn-success btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExport('excel')" title="Export ke Excel">
                        <i class="fas fa-file-excel"></i>
                    </button>
                    <button type="button" class="btn btn-danger btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExport('pdf')" title="Export ke PDF">
                        <i class="fas fa-file-pdf"></i>
                    </button>

                    @if(request()->hasAny(['search', 'gender', 'provinsi_kode', 'kabupaten_kode', 'kecamatan_kode', 'desa_kode', 'cabor_id']))
                        <a href="{{ route('admin.laporan.wasit') }}" class="btn btn-outline-danger btn-sm shadow-sm" title="Reset Filter"><i class="fa fa-times"></i></a>
                    @endif
                </div>
            </div>

            <div class="row g-2 filter-row p-2 bg-light rounded shadow-sm mx-0 mb-2">
                <div class="col-md-6">
                    <label class="small fw-bold text-muted mb-1">Cabang Olahraga Binaan</label>
                    <select name="cabor_id" id="filter_cabor" class="form-select form-select-sm border-0 shadow-none" onchange="this.form.submit()">
                        <option value="">Semua Cabor</option>
                        @if(isset($cabors))
                            @foreach($cabors as $cb)
                                <option value="{{ $cb->id }}" {{ request('cabor_id') == $cb->id ? 'selected' : '' }}>{{ $cb->nama_cabor }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-md-6 border-start border-white">
                    <label class="small fw-bold text-muted mb-1">Gender</label>
                    <select name="gender" class="form-select form-select-sm border-0 shadow-none" onchange="this.form.submit()">
                        <option value="">Semua Gender</option>
                        <option value="putra" {{ request('gender') == 'putra' ? 'selected' : '' }}>Putra</option>
                        <option value="putri" {{ request('gender') == 'putri' ? 'selected' : '' }}>Putri</option>
                    </select>
                </div>
            </div>

            <div class="row g-2 filter-row p-2 bg-light rounded shadow-sm mx-0">
                <div class="col-md-3">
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
                <div class="col-md-3 border-start border-white">
                    <label class="small fw-bold text-muted mb-1">Kab/Kota Domisili</label>
                    <select name="kabupaten_kode" id="filter_kab" class="form-select form-select-sm border-0 shadow-none" {{ !request('provinsi_kode') ? 'disabled' : '' }}>
                        <option value="">Semua Kab/Kota</option>
                    </select>
                </div>
                <div class="col-md-2 border-start border-white">
                    <label class="small fw-bold text-muted mb-1">Kec. Domisili</label>
                    <select name="kecamatan_kode" id="filter_kec" class="form-select form-select-sm border-0 shadow-none" {{ !request('kabupaten_kode') ? 'disabled' : '' }}>
                        <option value="">Semua Kecamatan</option>
                    </select>
                </div>
                <div class="col-md-2 border-start border-white">
                    <label class="small fw-bold text-muted mb-1">Desa/Kel. Domisili</label>
                    <select name="desa_kode" id="filter_desa" class="form-select form-select-sm border-0 shadow-none" {{ !request('kecamatan_kode') ? 'disabled' : '' }}>
                        <option value="">Semua Desa</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">Filter Tabel</button>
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
                        <th colspan="3" class="border-bottom bg-group-profesi text-dark">3. DATA PROFESI & CABOR BINAAN</th>
                        <th colspan="1" class="border-bottom bg-group-dokumen text-dark">4. PENDIDIKAN</th>
                    </tr>
                    <tr>
                        <th class="bg-group-personal">Nama Lengkap</th>
                        <th class="bg-group-personal">Kode Wasit</th>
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
                        <th class="bg-group-profesi" style="min-width: 150px;">Lisensi & Level</th>
                        <th class="bg-group-profesi" style="min-width: 160px;">Cabang Olahraga</th>
                        <th class="bg-group-profesi" style="min-width: 200px;">Nomor & Spesialisasi</th>
                        <th class="bg-group-dokumen">Pendidikan Terakhir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($wasits as $wasit)
                        @php
                            $isKtpSama = ($wasit->provinsi_kode == $wasit->ktp_provinsi_kode && 
                                          $wasit->kabupaten_kode == $wasit->ktp_kabupaten_kode && 
                                          $wasit->kecamatan_kode == $wasit->ktp_kecamatan_kode && 
                                          $wasit->desa_kode == $wasit->ktp_desa_kode && 
                                          $wasit->alamat_detail == $wasit->ktp_alamat_detail) || empty($wasit->ktp_provinsi_kode);
                            
                            $mergedCabors = collect();
                            if ($wasit->cabors) { foreach ($wasit->cabors as $c) { $mergedCabors->push($c); } }
                            if ($wasit->nomors) { 
                                foreach ($wasit->nomors as $n) { 
                                    if ($n->cabor) { $mergedCabors->push($n->cabor); } 
                                } 
                            }
                            if ($wasit->spesialisasis) {
                                foreach ($wasit->spesialisasis as $sp) {
                                    if ($sp->nomor && $sp->nomor->cabor) { $mergedCabors->push($sp->nomor->cabor); }
                                }
                            }
                            
                            $uniqueCabors = $mergedCabors->unique('id');
                            $hasCabor = $uniqueCabors->count() > 0;
                            
                            $totalRows = $hasCabor ? $uniqueCabors->count() : 1;
                            $isFirstRow = true;

                            $firstPivot = $wasit->cabors && $wasit->cabors->first() ? $wasit->cabors->first()->pivot : null;
                            $mID = $firstPivot ? $firstPivot->master_lisensi_id : null;
                            $lisensiSpesifik = $firstPivot ? $firstPivot->nama_lisensi_spesifik : null;
                            $masterLisensi = $mID ? \App\Models\MasterLisensiWasit::find($mID) : null;
                        @endphp

                        @if(!$hasCabor)
                            <tr>
                                <td class="text-center border-end fw-bold text-muted bg-white">{{ ($wasits->currentPage()-1)*$wasits->perPage()+$loop->iteration }}</td>
                                <td class="text-center border-end bg-white">
                                    <a href="{{ route('admin.wasit.show', $wasit->id) }}" class="btn btn-sm btn-info text-white shadow-sm py-1 px-2" data-bs-toggle="tooltip" title="Lihat Profil"><i class="fa fa-eye"></i></a>
                                </td>
                                
                                <td class="fw-bold bg-group-personal text-primary">{{ $wasit->nama_lengkap }}</td>
                                <td class="text-center bg-group-personal fw-bold">{{ $wasit->kode_wasit ?? '-' }}</td>
                                <td class="text-center bg-group-personal">{{ $wasit->nik ?? '-' }}</td>
                                <td class="text-center bg-group-personal">{{ ucfirst($wasit->gender) }}</td>
                                <td class="text-center bg-group-personal">{{ $wasit->agama ?? '-' }}</td>
                                <td class="bg-group-personal">{{ $wasit->tempat_lahir ?? '-' }}</td>
                                <td class="text-center bg-group-personal">{{ $wasit->tanggal_lahir ? date('d/m/Y', strtotime($wasit->tanggal_lahir)) : '-' }}</td>
                                <td class="text-center bg-group-personal">{{ $wasit->tanggal_lahir ? \Carbon\Carbon::parse($wasit->tanggal_lahir)->age . ' Thn' : '-' }}</td>
                                <td class="text-center bg-group-personal">
                                    @if($wasit->user) <span class="badge bg-success-gradient" style="font-size: 9.5px;"><i class="fas fa-check-circle me-1"></i>Aktif</span> @else <span class="badge bg-danger-gradient" style="font-size: 9.5px;"><i class="fas fa-times-circle me-1"></i>Tanpa Akun</span> @endif
                                </td>

                                <td class="bg-group-kontak">{{ $wasit->user->email ?? $wasit->email ?? '-' }}</td>
                                <td class="text-center bg-group-kontak">{{ $wasit->no_hp ?? '-' }}</td>
                                <td class="bg-group-kontak">
                                    {{ $wasit->alamat_detail ?? '-' }}<br>
                                    <small class="text-muted">{{ $wasit->desa->nama ?? '' }}, {{ $wasit->kecamatan->nama ?? '' }}, {{ $wasit->kabupaten->nama ?? '' }}</small>
                                </td>

                                <td class="text-center bg-group-ktp">
                                    @if($isKtpSama) <span class="badge bg-white text-secondary border">Sama</span> @else <span class="badge bg-warning text-dark">Beda</span> @endif
                                </td>
                                <td class="bg-group-ktp text-wrap" style="min-width: 200px;">@if($isKtpSama) <span class="text-muted fst-italic">Sesuai domisili</span> @else {{ $wasit->ktp_alamat_detail ?? '-' }} @endif</td>
                                <td class="bg-group-ktp">@if($isKtpSama) <span class="text-muted fst-italic">Sesuai domisili</span> @else {{ $wasit->ktpKabupaten->nama ?? '-' }} @endif</td>

                                <td class="bg-group-profesi align-middle text-center">
                                    @if($masterLisensi || $lisensiSpesifik)
                                        @if($masterLisensi) <div class="fw-bold">{{ $masterLisensi->jenjang_level }}</div> @endif
                                        @if($lisensiSpesifik) <div class="text-muted" style="font-size:10px;">{{ $lisensiSpesifik }}</div> @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                
                                <td class="bg-group-profesi text-center align-middle" colspan="2">
                                    <span class="text-muted fst-italic">Belum ada cabang olahraga binaan</span>
                                </td>

                                <td class="text-center bg-group-dokumen">{{ $wasit->pendidikan_terakhir ?? '-' }}</td>
                            </tr>
                        @else
                            @foreach($uniqueCabors as $cabor)
                                <tr>
                                    @if($isFirstRow)
                                        <td class="text-center border-end fw-bold text-muted bg-white align-middle" rowspan="{{ $totalRows }}">{{ ($wasits->currentPage()-1)*$wasits->perPage()+$loop->parent->iteration }}</td>
                                        <td class="text-center border-end bg-white align-middle" rowspan="{{ $totalRows }}">
                                            <a href="{{ route('admin.wasit.show', $wasit->id) }}" class="btn btn-sm btn-info text-white shadow-sm py-1 px-2" data-bs-toggle="tooltip" title="Lihat Profil"><i class="fa fa-eye"></i></a>
                                        </td>
                                        
                                        <td class="fw-bold bg-group-personal text-primary align-middle" rowspan="{{ $totalRows }}">{{ $wasit->nama_lengkap }}</td>
                                        <td class="text-center bg-group-personal fw-bold align-middle" rowspan="{{ $totalRows }}">{{ $wasit->kode_wasit ?? '-' }}</td>
                                        <td class="text-center bg-group-personal align-middle" rowspan="{{ $totalRows }}">{{ $wasit->nik ?? '-' }}</td>
                                        <td class="text-center bg-group-personal align-middle" rowspan="{{ $totalRows }}">{{ ucfirst($wasit->gender) }}</td>
                                        <td class="text-center bg-group-personal align-middle" rowspan="{{ $totalRows }}">{{ $wasit->agama ?? '-' }}</td>
                                        <td class="bg-group-personal align-middle" rowspan="{{ $totalRows }}">{{ $wasit->tempat_lahir ?? '-' }}</td>
                                        <td class="text-center bg-group-personal align-middle" rowspan="{{ $totalRows }}">{{ $wasit->tanggal_lahir ? date('d/m/Y', strtotime($wasit->tanggal_lahir)) : '-' }}</td>
                                        <td class="text-center bg-group-personal align-middle" rowspan="{{ $totalRows }}">{{ $wasit->tanggal_lahir ? \Carbon\Carbon::parse($wasit->tanggal_lahir)->age . ' Thn' : '-' }}</td>
                                        <td class="text-center bg-group-personal align-middle" rowspan="{{ $totalRows }}">
                                            @if($wasit->user) <span class="badge bg-success-gradient" style="font-size: 9.5px;"><i class="fas fa-check-circle me-1"></i>Aktif</span> @else <span class="badge bg-danger-gradient" style="font-size: 9.5px;"><i class="fas fa-times-circle me-1"></i>Tanpa Akun</span> @endif
                                        </td>

                                        <td class="bg-group-kontak align-middle" rowspan="{{ $totalRows }}">{{ $wasit->user->email ?? $wasit->email ?? '-' }}</td>
                                        <td class="text-center bg-group-kontak align-middle" rowspan="{{ $totalRows }}">{{ $wasit->no_hp ?? '-' }}</td>
                                        <td class="bg-group-kontak align-middle" rowspan="{{ $totalRows }}">
                                            {{ $wasit->alamat_detail ?? '-' }}<br>
                                            <small class="text-muted">{{ $wasit->desa->nama ?? '' }}, {{ $wasit->kecamatan->nama ?? '' }}, {{ $wasit->kabupaten->nama ?? '' }}</small>
                                        </td>

                                        <td class="text-center bg-group-ktp align-middle" rowspan="{{ $totalRows }}">
                                            @if($isKtpSama) <span class="badge bg-white text-secondary border">Sama</span> @else <span class="badge bg-warning text-dark">Beda</span> @endif
                                        </td>
                                        <td class="bg-group-ktp text-wrap align-middle" style="min-width: 200px;" rowspan="{{ $totalRows }}">@if($isKtpSama) <span class="text-muted fst-italic">Sesuai domisili</span> @else {{ $wasit->ktp_alamat_detail ?? '-' }} @endif</td>
                                        <td class="bg-group-ktp align-middle" rowspan="{{ $totalRows }}">@if($isKtpSama) <span class="text-muted fst-italic">Sesuai domisili</span> @else {{ $wasit->ktpKabupaten->nama ?? '-' }} @endif</td>

                                        <td class="bg-group-profesi align-middle text-center" rowspan="{{ $totalRows }}">
                                            @if($masterLisensi || $lisensiSpesifik)
                                                @if($masterLisensi) <div class="fw-bold">{{ $masterLisensi->jenjang_level }}</div> @endif
                                                @if($lisensiSpesifik) <div class="text-muted" style="font-size:10px;">{{ $lisensiSpesifik }}</div> @endif
                                            @else
                                                -
                                            @endif
                                        </td>
                                    @endif

                                    <td class="bg-group-profesi align-middle text-center">
                                        <span class="badge bg-primary px-2 py-1">[{{ $cabor->pengurusPb->nama_singkat ?? '-' }}] {{ $cabor->nama_cabor }}</span>
                                    </td>

                                    <td class="bg-group-profesi align-top">
                                        @php
                                            $mergedNomors = collect();
                                            if($wasit->nomors) {
                                                foreach($wasit->nomors->where('cabor_id', $cabor->id) as $n) { $mergedNomors->push($n); }
                                            }
                                            if($wasit->spesialisasis) {
                                                foreach($wasit->spesialisasis as $sp) {
                                                    if($sp->nomor && $sp->nomor->cabor_id == $cabor->id) { $mergedNomors->push($sp->nomor); }
                                                }
                                            }
                                            $uniqueNomors = $mergedNomors->unique('id');
                                        @endphp
                                        
                                        @if($uniqueNomors->count() > 0)
                                            <ul class="list-custom-web">
                                                @foreach($uniqueNomors as $nomor)
                                                    <li>
                                                        <div class="fw-bold text-dark"><i class="fas fa-running text-secondary me-1"></i>{{ $nomor->no_cabor }}</div>
                                                        @php
                                                            $relatedSpesialis = $wasit->spesialisasis ? $wasit->spesialisasis->where('cabor_nomor_id', $nomor->id)->unique('id') : collect();
                                                        @endphp
                                                        @if($relatedSpesialis->count() > 0)
                                                            <div class="ps-2" style="font-size: 11px;">
                                                                @foreach($relatedSpesialis as $sp)
                                                                    <div class="text-muted"><i class="fas fa-angle-right me-1"></i>{{ $sp->spesialis }}</div>
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <div class="text-muted fst-italic mt-1 text-center">-</div>
                                        @endif
                                    </td>

                                    @if($isFirstRow)
                                        <td class="text-center bg-group-dokumen align-middle" rowspan="{{ $totalRows }}">{{ $wasit->pendidikan_terakhir ?? '-' }}</td>
                                    @endif
                                    
                                </tr>
                                @php $isFirstRow = false; @endphp
                            @endforeach
                        @endif

                    @empty
                        <tr><td colspan="21" class="text-center p-5 text-muted bg-white">Belum ada data wasit & juri yang sesuai filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3 d-flex justify-content-between align-items-center">
            <div class="small text-muted">Menampilkan {{ $wasits->firstItem() ?? 0 }} - {{ $wasits->lastItem() ?? 0 }} dari {{ $wasits->total() }} baris</div>
            <div>{{ $wasits->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>

<div class="modal fade" id="importModalWasit" tabindex="-1" aria-labelledby="importModalLabelWasit" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.laporan.wasit.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-dark" id="importModalLabelWasit">
                        <i class="fas fa-file-import me-2 text-primary"></i>Import Data Wasit
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    
                    <div class="alert alert-info border-0 shadow-sm small">
                        <i class="fas fa-info-circle me-1"></i> Pastikan urutan dan nama kolom pada file Excel yang Anda upload sama persis dengan template.
                    </div>
                    
                    <div class="mb-4 p-3 bg-light rounded border">
                        <label class="form-label fw-bold text-dark mb-1">1. Unduh Template</label>
                        <p class="small text-muted mb-2">Gunakan file ini sebagai format dasar pengisian data.</p>
                        <a href="{{ route('admin.laporan.wasit.template') }}" class="btn btn-success btn-sm shadow-sm">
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
        
        window.location.href = "{{ route('admin.laporan.wasit') }}?" + params.toString();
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
                $.get('/admin/wilayah/kabupaten/' + prov, function(data) {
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
                $.get('/admin/wilayah/kecamatan/' + kab, function(data) {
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
                $.get('/admin/wilayah/desa/' + kec, function(data) {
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