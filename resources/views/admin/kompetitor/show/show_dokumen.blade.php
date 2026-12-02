{{-- resources/views/admin/kompetitor/show/show_dokumen.blade.php --}}

@php
    $jenisDokumenList = [
        "KTP / KIA",
        "Akte Kelahiran",
        "Kartu Keluarga",
        "Rapor Terakhir",
        "Ijazah Terakhir",
        "NISN/NISM/EMIS",
        "Surat Keterangan Sekolah bersifat Individual",
        "Surat Keterangan Sehat",
        "Pas Foto Berwarna Terbaru",
        "Surat Pernyataan Komitmen dan Kebenaran Data / Dokumen Olahragawan",
        "Kartu BPJS Kesehatan",
        "Kartu BPJS Ketenagakerjaan",
        "SK Deputi Bidang Peningkatan Prestasi Olahraga",
        "Surat Keterangan Atlet di Luar Daerah Asal",
    ];
@endphp

<div class="card shadow-sm border-0">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fa fa-file me-2 text-primary"></i> Dokumen Kompetitor
        </h5>

        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addDocumentModal">
            <i class="fa fa-plus"></i> Tambah Dokumen
        </button>
    </div>

    <div class="card-body">

        @if($kompetitor->dokumen->count() == 0)
            <p class="text-muted text-center mb-0">Belum ada dokumen.</p>
        @else

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="60">No</th>
                        <th>Jenis Dokumen</th>
                        <th width="130">File</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($kompetitor->dokumen as $doc)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $doc->jenis }}</td>

                        <td class="text-center">
                            <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="btn btn-info btn-sm">
                                <i class="fa fa-download"></i> Lihat
                            </a>
                        </td>

                        <td class="text-center">
                            <button class="btn btn-warning btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editDocModal-{{ $doc->id }}">
                                <i class="fa fa-edit"></i>
                            </button>

                            <form action="{{ route('admin.kompetitor.dokumen.destroy', $doc->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  data-confirm-delete
                                  data-item-name="{{ $doc->jenis }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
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
@foreach($kompetitor->dokumen as $doc)
<div class="modal fade" id="editDocModal-{{ $doc->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <form action="{{ route('admin.kompetitor.dokumen.update', $doc->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Edit Dokumen</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Jenis Dokumen</label>
                        <select name="jenis" class="form-control jenisSelectEdit" data-id="{{ $doc->id }}">
                            @foreach($jenisDokumenList as $jenis)
                                <option value="{{ $jenis }}" {{ $doc->jenis === $jenis ? 'selected' : '' }}>
                                    {{ $jenis }}
                                </option>
                            @endforeach
                            <option value="Lainnya" {{ !in_array($doc->jenis, $jenisDokumenList) ? 'selected' : '' }}>
                                Dokumen Lainnya
                            </option>
                        </select>
                    </div>

                    <div class="mb-3 {{ !in_array($doc->jenis, $jenisDokumenList) ? '' : 'd-none' }}"
                        id="jenisLainnya-{{ $doc->id }}">
                        <label class="form-label">Nama Dokumen</label>
                        <input type="text"
                               name="jenis_lainnya"
                               class="form-control"
                               value="{{ !in_array($doc->jenis, $jenisDokumenList) ? $doc->jenis : '' }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ganti File (opsional)</label>
                        <input type="file" name="file" class="form-control" accept="image/*,.pdf">
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary"><i class="fa fa-save"></i> Update</button>
                </div>

            </form>

        </div>
    </div>
</div>
@endforeach

{{-- MODAL TAMBAH DOKUMEN --}}
<div class="modal fade" id="addDocumentModal">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <form action="{{ route('admin.kompetitor.dokumen.store', $kompetitor->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Dokumen</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Jenis Dokumen</label>
                        <select name="jenis" class="form-control jenisSelectAdd">
                            <option value="">-- Pilih Jenis Dokumen --</option>

                            @foreach($jenisDokumenList as $jenis)
                                <option value="{{ $jenis }}">{{ $jenis }}</option>
                            @endforeach

                            <option value="Lainnya">Dokumen Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-3 d-none" id="jenisLainnyaAdd">
                        <label class="form-label">Nama Dokumen</label>
                        <input type="text"
                               name="jenis_lainnya"
                               class="form-control"
                               placeholder="Contoh: Sertifikat Khusus">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Upload File</label>
                        <input type="file" name="file" class="form-control" accept="image/*,.pdf" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                </div>

            </form>

        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const selectAdd = document.querySelector('.jenisSelectAdd');
    const inputAdd  = document.getElementById('jenisLainnyaAdd');

    if (selectAdd) {
        selectAdd.addEventListener('change', function () {
            if (this.value === 'Lainnya') {
                inputAdd.classList.remove('d-none');
            } else {
                inputAdd.classList.add('d-none');
                inputAdd.querySelector('input').value = "";
            }
        });
    }

    document.querySelectorAll('.jenisSelectEdit').forEach(select => {
        select.addEventListener('change', function () {
            const id = this.dataset.id;
            const target = document.getElementById('jenisLainnya-' + id);

            if (this.value === 'Lainnya') {
                target.classList.remove('d-none');
            } else {
                target.classList.add('d-none');
                target.querySelector('input').value = "";
            }
        });
    });

});
</script>
@endpush
