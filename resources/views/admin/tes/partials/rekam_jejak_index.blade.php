{{-- resources/views/admin/tes/partials/rekam_jejak_index.blade.php --}}

<div>

    <ul class="nav nav-tabs mb-3" id="rekamTabs" role="tablist">

        <li class="nav-item" role="presentation">
            <button class="nav-link {{ request('pane','kategori') === 'kategori' ? 'active' : '' }}"
                id="tab-kategori"
                data-bs-toggle="tab"
                data-bs-target="#pane-kategori"
                type="button"
                role="tab">
                Kategori Kejuaraan
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link {{ request('pane') === 'jenis' || request('kejuaraan_id') ? 'active' : '' }}"
                id="tab-jenis"
                data-bs-toggle="tab"
                data-bs-target="#pane-jenis"
                type="button"
                role="tab">
                Jenis Kejuaraan
            </button>
        </li>

    </ul>


    <div class="tab-content">

        <div class="tab-pane fade {{ request('pane','kategori') === 'kategori' ? 'show active' : '' }}"
            id="pane-kategori" role="tabpanel">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Data Kategori Kejuaraan</h6>

                <button class="btn btn-primary btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambahKejuaraan">
                    <i class="fa fa-plus"></i> Tambah
                </button>
            </div>

            <div class="card">
                <div class="card-body p-0">

                    <table class="table table-bordered mb-0">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="60">No</th>
                                <th>Kategori Kejuaraan</th>
                                <th width="140">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($kejuaraans as $k)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $k->nama_kejuaraan }}</td>
                                    <td class="text-center">

                                        <button class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditKejuaraan"
                                            data-id="{{ $k->id }}"
                                            data-nama="{{ $k->nama_kejuaraan }}">
                                            <i class="fa fa-edit"></i>
                                        </button>

                                        <form action="{{ route('admin.rekam-kejuaraan.destroy', $k->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            data-confirm-delete
                                            data-item-name="{{ $k->nama_kejuaraan }}">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-danger btn-sm">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted">Belum ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>

                </div>
            </div>

        </div>


        <div class="tab-pane fade {{ request('pane') === 'jenis' || request('kejuaraan_id') ? 'show active' : '' }}"
            id="pane-jenis" role="tabpanel">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Data Jenis Kejuaraan</h6>
                <div class="d-flex align-items-center gap-2">
                    <form id="formFilterJenis" method="GET" action="{{ route('admin.tes.index') }}">
                        <input type="hidden" name="tab" value="rekam">
                        <input type="hidden" name="pane" value="jenis">

                        <select name="kejuaraan_id"
                            class="form-select form-select-sm"
                            onchange="document.getElementById('formFilterJenis').submit()">

                            <option value="">-- Semua Kategori --</option>

                            @foreach ($kejuaraans as $k)
                                <option value="{{ $k->id }}"
                                    {{ isset($currentKejuaraan) && $currentKejuaraan->id == $k->id ? 'selected':'' }}>
                                    {{ $k->nama_kejuaraan }}
                                </option>
                            @endforeach

                        </select>
                    </form>

                    <button class="btn btn-primary btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambahJenis">
                        <i class="fa fa-plus"></i> Tambah Jenis
                    </button>

                </div>
            </div>


            <div class="card">
                <div class="card-body p-0">

                    <table class="table table-bordered mb-0">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="60">No</th>
                                <th>Kategori Kejuaraan</th>
                                <th>Jenis Kejuaraan</th>
                                <th width="140">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($jenis as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $item->kejuaraan->nama_kejuaraan }}</td>
                                    <td>{{ $item->nama_jenis }}</td>

                                    <td class="text-center">

                                        <button class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditJenis"
                                            data-id="{{ $item->id }}"
                                            data-nama="{{ $item->nama_jenis }}"
                                            data-kejuaraan="{{ $item->rekam_jejak_kejuaraan_id }}">
                                            <i class="fa fa-edit"></i>
                                        </button>

                                        <form action="{{ route('admin.rekam-jenis.destroy', $item->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            data-confirm-delete
                                            data-item-name="{{ $item->nama_jenis }}">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-danger btn-sm">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>

                                    </td>

                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-3 text-muted">Belum ada data.</td></tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>
            </div>

        </div>

    </div>
</div>


<div class="modal fade" id="modalTambahKejuaraan" tabindex="-1">
    <div class="modal-dialog">

        <form action="{{ route('admin.rekam-kejuaraan.store', ['pane'=>'kategori']) }}"
            method="POST"
            class="modal-content">
            @csrf

            <div class="modal-header">
                <h5 class="modal-title">Tambah Kategori Kejuaraan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="nama_kejuaraan" class="form-control" required>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary">Simpan</button>
            </div>

        </form>

    </div>
</div>



<div class="modal fade" id="modalEditKejuaraan" tabindex="-1">
    <div class="modal-dialog">

        <form id="formEditKejuaraan" method="POST" class="modal-content">
            @csrf
            @method('PATCH')

            <div class="modal-header">
                <h5 class="modal-title">Edit Kategori Kejuaraan</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <label class="form-label">Nama Kategori</label>
                <input type="text" class="form-control" id="edit_nama_kejuaraan" name="nama_kejuaraan" required>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary">Simpan</button>
            </div>

        </form>

    </div>
</div>


<div class="modal fade" id="modalTambahJenis" tabindex="-1">
    <div class="modal-dialog">

        <form action="{{ route('admin.rekam-jenis.store', ['pane'=>'jenis']) }}"
            method="POST"
            class="modal-content">
            @csrf

            <div class="modal-header">
                <h5 class="modal-title">Tambah Jenis Kejuaraan</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <label class="form-label">Kategori Kejuaraan</label>
                <select name="rekam_jejak_kejuaraan_id" class="form-control" required>
                    @foreach($kejuaraans as $k)
                        <option value="{{ $k->id }}"
                            {{ isset($currentKejuaraan) && $currentKejuaraan->id == $k->id ? 'selected':'' }}>
                            {{ $k->nama_kejuaraan }}
                        </option>
                    @endforeach
                </select>

                <label class="form-label mt-3">Nama Jenis</label>
                <input type="text" name="nama_jenis" class="form-control" required>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary">Simpan</button>
            </div>

        </form>

    </div>
</div>

<div class="modal fade" id="modalEditJenis" tabindex="-1">
    <div class="modal-dialog">

        <form id="formEditJenis" method="POST" class="modal-content">
            @csrf
            @method('PATCH')

            <div class="modal-header">
                <h5 class="modal-title">Edit Jenis Kejuaraan</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <label class="form-label">Kategori Kejuaraan</label>

                <select name="rekam_jejak_kejuaraan_id"
                    id="edit_rekam_kejuaraan_id"
                    class="form-control"
                    required>
                    @foreach($kejuaraans as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kejuaraan }}</option>
                    @endforeach
                </select>

                <label class="form-label mt-3">Nama Jenis</label>
                <input type="text" id="edit_nama_jenis" name="nama_jenis" class="form-control" required>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary">Simpan</button>
            </div>

        </form>

    </div>
</div>


<script>

    document.addEventListener("click", function(e) {

        const btn = e.target.closest("[data-id][data-nama]");

        if (!btn || btn.getAttribute("data-kejuaraan")) return;

        const id   = btn.getAttribute("data-id");
        const nama = btn.getAttribute("data-nama");

        document.getElementById("formEditKejuaraan").action =
            "{{ url('/admin/rekam-kejuaraan') }}/" + id;

        document.getElementById("edit_nama_kejuaraan").value = nama;
    });

    document.addEventListener("click", function(e){

        const btn = e.target.closest("[data-id][data-nama][data-kejuaraan]");

        if (!btn) return;

        const id        = btn.getAttribute("data-id");
        const nama      = btn.getAttribute("data-nama");
        const kategori  = btn.getAttribute("data-kejuaraan");

        document.getElementById("formEditJenis").action =
            "{{ url('/admin/rekam-jenis') }}/" + id;

        document.getElementById("edit_nama_jenis").value = nama;
        document.getElementById("edit_rekam_kejuaraan_id").value = kategori;

    });

    (function(){
        if ("{{ request('kejuaraan_id') }}") {
            const trigger = document.querySelector("#tab-jenis");
            if (trigger) new bootstrap.Tab(trigger).show();
        }
    })();

</script>
