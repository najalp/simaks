{{-- resources/views/admin/wasit/show/show_dokumen.blade.php --}}

@php
    $tipeList = ['sertifikat', 'lisensi', 'profesi', 'lainnya'];
@endphp

<div class="card shadow-sm border-0">

    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fa fa-folder-open me-2 text-primary"></i> Dokumen & Sertifikasi Wasit
        </h5>

        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addDocumentModal">
            <i class="fa fa-plus"></i> Tambah Dokumen
        </button>
    </div>

    <div class="card-body">

        @if($wasit->dokumen->isEmpty())
            <p class="text-muted text-center mb-0 py-4">Belum ada dokumen yang diunggah.</p>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th width="50">No</th>
                            <th>Tipe & Nama Dokumen</th>
                            <th>Detail (Level/Penyelenggara)</th>
                            <th>Masa Berlaku</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($wasit->dokumen as $dok)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>

                            <td>
                                <span class="badge bg-info text-dark mb-1">{{ ucfirst($dok->tipe_dokumen) }}</span><br>
                                <strong>{{ $dok->nama_dokumen }}</strong>
                                @if($dok->nomor_dokumen)
                                    <br><small class="text-muted">No: {{ $dok->nomor_dokumen }}</small>
                                @endif
                            </td>

                            <td>
                                @if($dok->level)
                                    Level: {{ $dok->level }}<br>
                                @endif
                                <small class="text-muted">
                                    <i class="fa fa-building"></i> {{ $dok->penyelenggara }}
                                </small>
                            </td>

                            <td class="text-center">
                                @if($dok->tanggal_berakhir)
                                    {{ \Carbon\Carbon::parse($dok->tanggal_berakhir)->format('d M Y') }}
                                @else
                                    <span class="badge bg-success">Seumur Hidup</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <div class="btn-group">

                                    <a href="{{ asset('storage/' . $dok->file_path) }}"
                                       target="_blank"
                                       class="btn btn-info btn-sm text-white"
                                       title="Lihat File">
                                        <i class="fa fa-eye"></i>
                                    </a>

                                    <button type="button"
                                            class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editDocModal-{{ $dok->id }}"
                                            title="Edit">
                                        <i class="fa fa-edit"></i>
                                    </button>

                                    <form action="{{ route('admin.wasit.dokumen.destroy', [$wasit->id, $dok->id]) }}"
                                          method="POST"
                                          class="d-inline"
                                          data-confirm-delete="true"
                                          data-item-name="{{ $dok->nama_dokumen }}">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                title="Hapus">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        @endif

    </div>
</div>

{{-- MODAL EDIT DOKUMEN --}}
@foreach($wasit->dokumen as $dok)
<div class="modal fade" id="editDocModal-{{ $dok->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <form action="{{ route('admin.wasit.dokumen.update', [$wasit->id, $dok->id]) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Dokumen Wasit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Tipe Dokumen</label>
                            <select name="tipe_dokumen" class="form-select">
                                @foreach($tipeList as $tipe)
                                <option value="{{ $tipe }}"
                                        {{ $dok->tipe_dokumen === $tipe ? 'selected' : '' }}>
                                    {{ ucfirst($tipe) }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama Dokumen</label>
                            <input type="text"
                                   name="nama_dokumen"
                                   class="form-control"
                                   value="{{ $dok->nama_dokumen }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Penyelenggara</label>
                            <input type="text"
                                   name="penyelenggara"
                                   class="form-control"
                                   value="{{ $dok->penyelenggara }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Level (Opsional)</label>
                            <input type="text"
                                   name="level"
                                   class="form-control"
                                   value="{{ $dok->level }}">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Nomor Dokumen</label>
                            <input type="text"
                                   name="nomor_dokumen"
                                   class="form-control"
                                   value="{{ $dok->nomor_dokumen }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tanggal Terbit</label>
                            <input type="date"
                                   name="tanggal_terbit"
                                   class="form-control"
                                   value="{{ $dok->tanggal_terbit?->format('Y-m-d') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">TMT</label>
                            <input type="date"
                                   name="tmt"
                                   class="form-control"
                                   value="{{ $dok->tmt?->format('Y-m-d') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Berlaku Sampai</label>
                            <input type="date"
                                   name="tanggal_berakhir"
                                   class="form-control"
                                   value="{{ $dok->tanggal_berakhir?->format('Y-m-d') }}">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Update File (Opsional)</label>
                            <input type="file"
                                   name="file_path"
                                   class="form-control"
                                   accept=".pdf,.jpg,.jpeg,.png">
                            <small class="text-info">Biarkan kosong jika tidak mengganti file.</small>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>
                </div>

            </form>

        </div>
    </div>
</div>
@endforeach

{{-- MODAL TAMBAH DOKUMEN --}}
<div class="modal fade" id="addDocumentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <form action="{{ route('admin.wasit.dokumen.store', $wasit->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Dokumen Baru</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Tipe Dokumen</label>
                            <select name="tipe_dokumen" class="form-select" required>
                                <option value="" disabled selected>-- Pilih Tipe --</option>
                                @foreach($tipeList as $tipe)
                                <option value="{{ $tipe }}">{{ ucfirst($tipe) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama Dokumen</label>
                            <input type="text"
                                   name="nama_dokumen"
                                   class="form-control"
                                   placeholder="Nama dokumen"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Penyelenggara</label>
                            <input type="text"
                                   name="penyelenggara"
                                   class="form-control"
                                   placeholder="Contoh: PSSI / Kemenpora"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Level (Opsional)</label>
                            <input type="text"
                                   name="level"
                                   class="form-control"
                                   placeholder="Misal: Nasional">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Nomor Dokumen</label>
                            <input type="text"
                                   name="nomor_dokumen"
                                   class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tanggal Terbit</label>
                            <input type="date"
                                   name="tanggal_terbit"
                                   class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">TMT</label>
                            <input type="date"
                                   name="tmt"
                                   class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Berlaku Sampai</label>
                            <input type="date"
                                   name="tanggal_berakhir"
                                   class="form-control">
                            <small class="text-muted">Kosongkan jika seumur hidup.</small>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Upload File</label>
                            <input type="file"
                                   name="file_path"
                                   class="form-control"
                                   accept=".pdf,.jpg,.jpeg,.png"
                                   required>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                </div>

            </form>
        </div>
    </div>
</div>
