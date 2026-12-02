{{-- resources/views/admin/laporan/atlet/_tabel.blade.php --}}

<style>
    .bg-group-personal { background-color: #f8f9fa !important; }
    .bg-group-kontak { background-color: #fff3cd !important; } 
    .bg-group-ktp { background-color: #cff4fc !important; } 
    .bg-group-keluarga { background-color: #e2e3e5 !important; } 
    .bg-group-keolahragaan { background-color: #d1e7dd !important; } 
    .bg-group-bpjs { background-color: #f8d7da !important; } 
    
    .table-hover tbody tr:hover td.bg-group-personal { background-color: #e9ecef !important; }
    .table-hover tbody tr:hover td.bg-group-kontak { background-color: #ffe69c !important; }
    .table-hover tbody tr:hover td.bg-group-ktp { background-color: #b6effb !important; }
    .table-hover tbody tr:hover td.bg-group-keluarga { background-color: #d3d6d8 !important; }
    .table-hover tbody tr:hover td.bg-group-keolahragaan { background-color: #badbcc !important; }
    .table-hover tbody tr:hover td.bg-group-bpjs { background-color: #f5c2c7 !important; }

    .filter-wilayah-row .form-select-sm {
        font-size: 11px !important;
        border: 1px solid #ebedf2 !important;
    }
</style>

<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <form action="{{ route('admin.laporan.atlet') }}" method="GET" id="form-filter-laporan" class="m-0">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                
                <div class="d-flex align-items-center flex-grow-1" style="min-width: 200px;">
                    <h4 class="card-title fw-bold text-dark mb-0 text-nowrap">
                        <i class="fas fa-list me-2 text-primary"></i>Laporan Profil Atlet
                    </h4>
                </div>
                
                <div class="d-flex align-items-center flex-wrap gap-2 justify-content-end">
                    
                    <div class="input-group input-group-sm shadow-sm" style="width: 220px;">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fa fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0 bg-light" 
                               placeholder="Cari Nama/NIK/ID..." 
                               value="{{ request('search') }}">
                    </div>

                    <div class="mx-1 border-start h-100" style="min-height: 25px;"></div>

                    <button type="button" class="btn btn-primary btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" data-bs-toggle="modal" data-bs-target="#importModal" title="Import Data Excel">
                        <i class="fas fa-file-import me-1"></i> Import
                    </button>

                    <button type="button" class="btn btn-success btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExport('excel')" title="Export ke Excel">
                        <i class="fas fa-file-excel"></i>
                    </button>
                    <button type="button" class="btn btn-danger btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExport('pdf')" title="Export ke PDF">
                        <i class="fas fa-file-pdf"></i>
                    </button>

                    @if(request()->hasAny(['search', 'cabor_id', 'gender', 'provinsi_kode', 'kabupaten_kode', 'kecamatan_kode', 'desa_kode']))
                        <a href="{{ route('admin.laporan.atlet') }}" class="btn btn-outline-danger btn-sm shadow-sm" title="Reset Filter"><i class="fa fa-times"></i></a>
                    @endif
                </div>
            </div>

            <div class="row g-2 filter-wilayah-row p-2 bg-light rounded shadow-sm mx-0">
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">Cabang Olahraga</label>
                    <select name="cabor_id" class="form-select form-select-sm border-0 shadow-none" onchange="this.form.submit()">
                        <option value="">Semua Cabor</option>
                        @foreach($cabors as $cb)
                            <option value="{{ $cb->id }}" {{ request('cabor_id') == $cb->id ? 'selected' : '' }}>{{ $cb->nama_cabor }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <label class="small fw-bold text-muted mb-1">Gender</label>
                    <select name="gender" class="form-select form-select-sm border-0 shadow-none" onchange="this.form.submit()">
                        <option value="">Semua</option>
                        <option value="putra" {{ request('gender') == 'putra' ? 'selected' : '' }}>Putra</option>
                        <option value="putri" {{ request('gender') == 'putri' ? 'selected' : '' }}>Putri</option>
                    </select>
                </div>
                <div class="col-md-2 text-center border-start border-white">
                    <label class="small fw-bold text-muted mb-1">Provinsi Domisili</label>
                    <select name="provinsi_kode" id="filter_prov" class="form-select form-select-sm border-0 shadow-none">
                        <option value="">Semua Provinsi</option>
                        @foreach($provinces as $prov)
                            <option value="{{ $prov->kode }}" {{ request('provinsi_kode') == $prov->kode ? 'selected' : '' }}>{{ $prov->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">Kabupaten/Kota</label>
                    <select name="kabupaten_kode" id="filter_kab" class="form-select form-select-sm border-0 shadow-none" {{ !request('provinsi_kode') ? 'disabled' : '' }}>
                        <option value="">Semua Kab/Kota</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">Kecamatan</label>
                    <select name="kecamatan_kode" id="filter_kec" class="form-select form-select-sm border-0 shadow-none" {{ !request('kabupaten_kode') ? 'disabled' : '' }}>
                        <option value="">Semua Kecamatan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">Desa/Kelurahan</label>
                    <select name="desa_kode" id="filter_desa" class="form-select form-select-sm border-0 shadow-none" {{ !request('kecamatan_kode') ? 'disabled' : '' }}>
                        <option value="">Semua Desa</option>
                    </select>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">Filter</button>
                </div>
            </div>
        </div>
    </form>
    
    <div class="card-body px-3 pb-3">
        <div class="table-responsive" style="border: 1px solid #ebedf2; border-radius: 5px;">
            <table class="table table-bordered table-hover align-middle mb-0 text-nowrap" style="font-size: 12px;">
                <thead class="text-center fw-bold text-dark align-middle">
                    <tr>
                        <th rowspan="2" class="border-end bg-white">No</th>
                        <th rowspan="2" class="border-end bg-white text-primary">Aksi</th>
                        <th colspan="10" class="border-bottom bg-group-personal">1. INFORMASI PERSONAL</th>
                        <th colspan="3" class="border-bottom bg-group-kontak text-dark">2. KONTAK & DOMISILI</th>
                        <th colspan="3" class="border-bottom bg-group-ktp text-dark">ALAMAT ASAL / KTP</th>
                        <th colspan="4" class="border-bottom bg-group-keluarga text-dark">3. DATA KELUARGA & PENDIDIKAN</th>
                        <th colspan="4" class="border-bottom bg-group-keolahragaan text-dark">4. KEOLAHRAGAAN & PEMBINAAN</th>
                        <th colspan="2" class="border-bottom bg-group-bpjs text-dark">5. BPJS</th>
                    </tr>
                    <tr>
                        <th class="bg-group-personal">Nama Lengkap</th>
                        <th class="bg-group-personal">Kode Atlet</th>
                        <th class="bg-group-personal">NIK</th>
                        <th class="bg-group-personal">Gender</th>
                        <th class="bg-group-personal">Agama</th>
                        <th class="bg-group-personal">Tempat Lahir</th>
                        <th class="bg-group-personal">Tanggal Lahir</th>
                        <th class="bg-group-personal">Usia</th>
                        <th class="bg-group-personal">Tinggi (cm)</th>
                        <th class="bg-group-personal">Berat (kg)</th>
                        <th class="bg-group-kontak">Email</th>
                        <th class="bg-group-kontak">No. HP</th>
                        <th class="bg-group-kontak">Alamat Domisili</th>
                        <th class="bg-group-ktp">Status KTP</th>
                        <th class="bg-group-ktp">Alamat Sesuai KTP</th>
                        <th class="bg-group-ktp">Kab/Kota Asal</th>
                        <th class="bg-group-keluarga">Nama Ayah</th>
                        <th class="bg-group-keluarga">Nama Ibu</th>
                        <th class="bg-group-keluarga">Asal Sekolah</th>
                        <th class="bg-group-keluarga">NISN</th>
                        <th class="bg-group-keolahragaan">Cabang Olahraga</th>
                        <th class="bg-group-keolahragaan">Nomor Tanding</th>
                        <th class="bg-group-keolahragaan">Kategori</th>
                        <th class="bg-group-keolahragaan">Asal Pembinaan</th>
                        <th class="bg-group-bpjs">Kesehatan</th>
                        <th class="bg-group-bpjs">Ketenagakerjaan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($atlets as $index => $atlet)
                        @php
                            $isKtpSama = ($atlet->provinsi_kode == $atlet->ktp_provinsi_kode && $atlet->kabupaten_kode == $atlet->ktp_kabupaten_kode && $atlet->kecamatan_kode == $atlet->ktp_kecamatan_kode && $atlet->desa_kode == $atlet->ktp_desa_kode && $atlet->alamat_detail == $atlet->ktp_alamat_detail) || empty($atlet->ktp_provinsi_kode);
                        @endphp
                        <tr>
                            <td class="text-center border-end fw-bold text-muted bg-white">{{ ($atlets->currentPage()-1)*$atlets->perPage()+$loop->iteration }}</td>
                            <td class="text-center border-end bg-white">
                                <a href="{{ route('admin.atlet.show', $atlet->id) }}" class="btn btn-sm btn-info text-white shadow-sm py-1 px-2" data-bs-toggle="tooltip" title="Lihat Profil"><i class="fa fa-eye"></i></a>
                            </td>
                            <td class="fw-bold bg-group-personal">{{ $atlet->nama_lengkap }}</td>
                            <td class="text-center bg-group-personal">{{ $atlet->kode_atlet ?? '-' }}</td>
                            <td class="text-center bg-group-personal">{{ $atlet->nik ?? '-' }}</td>
                            <td class="text-center bg-group-personal">{{ ucfirst($atlet->gender) }}</td>
                            <td class="text-center bg-group-personal">{{ $atlet->agama ?? '-' }}</td>
                            <td class="bg-group-personal">{{ $atlet->tempat_lahir ?? '-' }}</td>
                            <td class="text-center bg-group-personal">{{ $atlet->tanggal_lahir ? date('d/m/Y', strtotime($atlet->tanggal_lahir)) : '-' }}</td>
                            <td class="text-center bg-group-personal">{{ $atlet->tanggal_lahir ? \Carbon\Carbon::parse($atlet->tanggal_lahir)->age . ' Thn' : '-' }}</td>
                            <td class="text-center bg-group-personal">{{ $atlet->tinggi_badan ?? '-' }}</td>
                            <td class="text-center bg-group-personal">{{ $atlet->berat_badan ?? '-' }}</td>
                            <td class="bg-group-kontak">{{ $atlet->user->email ?? '-' }}</td>
                            <td class="bg-group-kontak">{{ $atlet->no_hp ?? '-' }}</td>
                            <td class="bg-group-kontak">
                                {{ $atlet->alamat_detail ?? '-' }}<br>
                                <small class="text-muted">{{ $atlet->desa->nama ?? '' }}, {{ $atlet->kecamatan->nama ?? '' }}, {{ $atlet->kabupaten->nama ?? '' }}</small>
                            </td>
                            <td class="text-center bg-group-ktp">
                                @if($isKtpSama) <span class="badge bg-white text-secondary border">Sama</span> @else <span class="badge bg-warning text-dark">Beda</span> @endif
                            </td>
                            <td class="bg-group-ktp text-wrap" style="min-width: 200px;">@if($isKtpSama) <span class="text-muted fst-italic">Sesuai domisili</span> @else {{ $atlet->ktp_alamat_detail ?? '-' }} @endif</td>
                            <td class="bg-group-ktp">@if($isKtpSama) <span class="text-muted fst-italic">Sesuai domisili</span> @else {{ $atlet->ktpKabupaten->nama ?? '-' }} @endif</td>
                            <td class="bg-group-keluarga">{{ $atlet->nama_ayah ?? '-' }}</td>
                            <td class="bg-group-keluarga">{{ $atlet->nama_ibu ?? '-' }}</td>
                            <td class="bg-group-keluarga">{{ $atlet->asal_sekolah ?? '-' }}</td>
                            <td class="text-center bg-group-keluarga">{{ $atlet->nisn ?? '-' }}</td>
                            <td class="bg-group-keolahragaan">{{ $atlet->cabors->pluck('nama_cabor')->implode(', ') ?: '-' }}</td>
                            <td class="bg-group-keolahragaan">{{ $atlet->nomors->pluck('no_cabor')->implode(', ') ?: '-' }}</td>
                            <td class="text-center bg-group-keolahragaan">{{ $atlet->kategori->nama_kategori ?? '-' }}</td>
                            <td class="text-center bg-group-keolahragaan">{{ $atlet->asal_pembinaan ?? '-' }}</td>
                            <td class="text-center bg-group-bpjs">{{ $atlet->bpjs_kesehatan ?? '-' }}</td>
                            <td class="text-center bg-group-bpjs">{{ $atlet->bpjs_ketenagakerjaan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="28" class="text-center p-5 text-muted bg-white">Belum ada data atlet yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3 d-flex justify-content-between align-items-center">
            <div class="small text-muted">Menampilkan {{ $atlets->firstItem() ?? 0 }} - {{ $atlets->lastItem() ?? 0 }} dari {{ $atlets->total() }} baris</div>
            <div>{{ $atlets->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>

<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.atlet.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-dark" id="importModalLabel">
                        <i class="fas fa-file-import me-2 text-primary"></i>Import Data Atlet
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    
                    <div class="alert alert-info border-0 shadow-sm small">
                        <i class="fas fa-info-circle me-1"></i> Pastikan urutan dan nama kolom pada file Excel yang Anda upload sama persis dengan template yang disediakan.
                    </div>
                    
                    <div class="mb-4 p-3 bg-light rounded border">
                        <label class="form-label fw-bold text-dark mb-1">1. Unduh Template</label>
                        <p class="small text-muted mb-2">Gunakan file ini sebagai format dasar pengisian data.</p>
                        <a href="{{ route('admin.atlet.template') }}" class="btn btn-success btn-sm shadow-sm">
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

<script>
    function doExport(type) {
        const form = document.getElementById('form-filter-laporan');
        const formData = new FormData(form);
        const params = new URLSearchParams(formData);
        
        params.append('export', type);
        
        window.location.href = "{{ route('admin.laporan.atlet') }}?" + params.toString();
    }
</script>