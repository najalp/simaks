{{-- resources/views/admin/atlet/show/show_prestasi.blade.php --}}

<div class="card shadow-sm border-0">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fa fa-trophy text-warning me-2"></i> Prestasi Atlet</h5>

        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addPrestasiModal">
            <i class="fa fa-plus"></i> Tambah
        </button>
    </div>

    <div class="card-body">

        @if($statPrestasi && $statPrestasi->count())
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">
                        <i class="fa fa-chart-bar me-2"></i>
                        Statistik Prestasi Atlet
                    </h5>

                    <canvas id="prestasiChart" height="120"></canvas>
                </div>
            </div>
            @endif

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="50">No</th>
                        <th>Kategori</th>
                        <th>Jenis</th>
                        <th>Event</th>
                        <th>Tahun</th>
                        <th>Tempat</th>
                        <th>Cabor</th>
                        <th>Prestasi</th>
                        <th>Catatan</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($atlet->prestasis as $p)
                    <tr class="text-center">

                        <td>{{ $loop->iteration }}</td>

                        {{-- Kategori & Jenis (relasi baru pada model harus ada: kategoriKejuaraan() dan jenisKejuaraan()) --}}
                        <td class="text-start">{{ $p->kategoriKejuaraan?->nama_kejuaraan ?? '-' }}</td>
                        <td class="text-start">{{ $p->jenisKejuaraan?->nama_jenis ?? '-' }}</td>

                        <td class="text-start">{{ $p->event }}</td>
                        <td>{{ $p->tahun }}</td>
                        <td class="text-start">{{ $p->tempat }}</td>

                        <td class="text-start">
                            {{ $p->cabor?->nama_cabor ?? '' }}
                            @if($p->nomorCabor) - {{ $p->nomorCabor?->no_cabor }} @endif
                            @if($p->spesialisCabor) - {{ $p->spesialisCabor?->spesialis }} @endif
                        </td>

                        <td>{{ $p->prestasi }}</td>
                        <td class="text-start">{{ $p->catatan ?? '-' }}</td>

                        <td>
                            <div class="btn-group">

                                <button class="btn btn-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editPrestasiModal-{{ $p->id }}">
                                    <i class="fa fa-edit"></i>
                                </button>

                                <form action="{{ route('admin.atlet.prestasi.destroy', $p->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      data-confirm-delete
                                      data-item-name="{{ $p->event }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted py-3">
                            <i class="fa fa-info-circle me-1"></i> Belum ada prestasi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
</div>

@if($statPrestasi && $statPrestasi->count())
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('prestasiChart').getContext('2d');

    const labels = [
        @foreach($statPrestasi as $s)
            "{{ $s->prestasi }}",
        @endforeach
    ];

    const data = [
        @foreach($statPrestasi as $s)
            {{ $s->total }},
        @endforeach
    ];

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Prestasi',
                data: data,
                borderWidth: 2,
                backgroundColor: [
                    'rgba(255, 193, 7, 0.6)',
                    'rgba(13, 110, 253, 0.6)',
                    'rgba(220, 53, 69, 0.6)',
                    'rgba(40, 167, 69, 0.6)',
                ],
                borderColor: [
                    'rgba(255, 193, 7, 1)',
                    'rgba(13, 110, 253, 1)',
                    'rgba(220, 53, 69, 1)',
                    'rgba(40, 167, 69, 1)',
                ],
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
});
</script>
@endif


{{--   INCLUDE PARTIAL MODALS   --}}
@include('admin.atlet.partials.prestasi_create_modal')

@foreach($atlet->prestasis as $p)
    @include('admin.atlet.partials.prestasi_edit_modal', ['p' => $p])
@endforeach


@push('scripts')
<script>
const KEJUARAAN = @json($rekamKejuaraan);
const CABORS = @json($cabors);
const CSRF = '{{ csrf_token() }}';

function loadJenis(katId, targetSelect, selectedJenis = null) {
    if (!targetSelect) return;
    targetSelect.innerHTML = `<option value="">-- Pilih Jenis --</option>`;
    if (!katId) return;

    const kategori = KEJUARAAN.find(k => k.id == katId);
    if (!kategori) return;

    kategori.jenis?.forEach(j => {
        targetSelect.innerHTML += `<option value="${j.id}" ${selectedJenis == j.id ? 'selected':''}>${j.nama_jenis}</option>`;
    });

    targetSelect.innerHTML += `<option value="__tambah_baru">+ Tambah Jenis Baru</option>`;
}

function loadNomor(caborId, targetSelect, selectedNomor = null) {
    if (!targetSelect) return;
    targetSelect.innerHTML = `<option value="">-- Pilih Nomor --</option>`;
    if (!caborId) return;

    const cabor = CABORS.find(c => c.id == caborId);
    if (!cabor || !cabor.nomors) return;

    cabor.nomors.forEach(n => {
        targetSelect.innerHTML += `<option value="${n.id}" ${selectedNomor == n.id ? 'selected':''}>${n.no_cabor}</option>`;
    });
}

function loadSpesialis(nomorId, targetSelect, selectedSpes = null) {
    if (!targetSelect) return;
    targetSelect.innerHTML = `<option value="">-- Pilih Spesialis --</option>`;
    if (!nomorId) return;

    let nomor = null;
    CABORS.forEach(c => {
        const found = c.nomors?.find(n => n.id == nomorId);
        if (found) nomor = found;
    });

    if (!nomor || !nomor.spesialis) return;

    nomor.spesialis.forEach(s => {
        targetSelect.innerHTML += `<option value="${s.id}" ${selectedSpes == s.id ? 'selected':''}>${s.spesialis}</option>`;
    });
}

async function ajaxTambahJenis(kategoriId, namaJenis) {
    const url = "{{ url('/admin/rekam-jenis') }}";
    const form = new FormData();
    form.append('rekam_jejak_kejuaraan_id', kategoriId);
    form.append('nama_jenis', namaJenis);
    form.append('_token', CSRF);

    form.append('ajax', 1);

    try {
        const res = await fetch(url, {
            method: 'POST',
            body: form,
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (!res.ok) {
            const txt = await res.text();
            throw new Error('Server error: ' + res.status + ' ' + txt);
        }

        const data = await res.json(); // expect { id, nama_jenis }
        if (!data?.id) throw new Error('Invalid response from server');

        return data;
    } catch (err) {
        console.error('ajaxTambahJenis error:', err);
        throw err;
    }
}

(function initAddForm() {
    const katAdd = document.getElementById('kategori_add');
    const jenisAdd = document.getElementById('jenis_add');
    const btnShowManualAdd = document.getElementById('btnShowManualAdd');
    const manualGroupAdd = document.getElementById('jenis_manual_group_add');
    const jenisManualInput = document.getElementById('jenis_manual_add');
    const btnTambahJenisAdd = document.getElementById('btnTambahJenisAdd');
    const btnCancelManualAdd = document.getElementById('btnCancelManualAdd');

    if (!katAdd || !jenisAdd) return;

    katAdd.addEventListener('change', () => {
        loadJenis(katAdd.value, jenisAdd);
        manualGroupAdd.classList.add('d-none');
        jenisAdd.value = '';
    });

    jenisAdd.addEventListener('change', () => {
        if (jenisAdd.value === '__tambah_baru') {
            manualGroupAdd.classList.remove('d-none');
        } else {
            manualGroupAdd.classList.add('d-none');
        }
    });

    btnShowManualAdd?.addEventListener('click', () => {
        if (!katAdd.value) {
            alert('Pilih Kategori terlebih dahulu.');
            return;
        }
        manualGroupAdd.classList.remove('d-none');
        jenisManualInput.focus();
    });

    btnCancelManualAdd?.addEventListener('click', () => {
        manualGroupAdd.classList.add('d-none');
        jenisManualInput.value = '';
        // reload jenis to reset sentinel
        loadJenis(katAdd.value, jenisAdd);
    });

    btnTambahJenisAdd?.addEventListener('click', async () => {
        const nama = jenisManualInput.value?.trim();
        const katId = katAdd.value;
        if (!katId) { alert('Pilih kategori dulu'); return; }
        if (!nama) { alert('Masukkan nama jenis'); jenisManualInput.focus(); return; }

        btnTambahJenisAdd.disabled = true;
        btnTambahJenisAdd.innerText = 'Menyimpan...';

        try {
            const created = await ajaxTambahJenis(katId, nama);
            const kategori = KEJUARAAN.find(k => k.id == katId);
            if (kategori) {
                kategori.jenis = kategori.jenis || [];
                kategori.jenis.push({ id: created.id, nama_jenis: created.nama_jenis });
            }

            loadJenis(katId, jenisAdd, created.id);
            manualGroupAdd.classList.add('d-none');
            jenisManualInput.value = '';
        } catch (err) {
            alert('Gagal menambah jenis. Cek console untuk detail.');
        } finally {
            btnTambahJenisAdd.disabled = false;
            btnTambahJenisAdd.innerText = 'Tambah';
        }
    });
})();

(function initEditForms() {
    document.querySelectorAll('.kategori-edit').forEach(katSelect => {
        const id = katSelect.dataset.id;
        const jenisSelect = document.getElementById(`jenis_edit_${id}`);
        const manualGroup = document.getElementById(`jenis_manual_group_edit_${id}`);
        const btnShow = document.querySelector(`.btnShowManualEdit[data-id="${id}"]`);

        katSelect.addEventListener('change', () => {
            loadJenis(katSelect.value, jenisSelect);
            if (manualGroup) manualGroup.classList.add('d-none');
        });

        jenisSelect?.addEventListener('change', () => {
            if (jenisSelect.value === '__tambah_baru' && manualGroup) {
                manualGroup.classList.remove('d-none');
            } else if (manualGroup) {
                manualGroup.classList.add('d-none');
            }
        });

        btnShow?.addEventListener('click', () => {
            if (!katSelect.value) { alert('Pilih Kategori terlebih dahulu'); return; }
            if (manualGroup) manualGroup.classList.remove('d-none');
        });
    });

    document.querySelectorAll('.btnTambahJenisEdit').forEach(btn => {
        btn.addEventListener('click', async function() {
            const id = this.dataset.id;
            const katSelect = document.getElementById(`kategori_edit_${id}`);
            const namaInput = document.getElementById(`jenis_manual_edit_${id}`);
            const jenisSelect = document.getElementById(`jenis_edit_${id}`);
            const manualGroup = document.getElementById(`jenis_manual_group_edit_${id}`);

            const nama = namaInput.value?.trim();
            if (!katSelect.value) { alert('Pilih kategori terlebih dahulu'); return; }
            if (!nama) { alert('Masukkan nama jenis'); namaInput.focus(); return; }

            this.disabled = true;
            this.innerText = 'Menyimpan...';

            try {
                const created = await ajaxTambahJenis(katSelect.value, nama);

                const kategori = KEJUARAAN.find(k => k.id == katSelect.value);
                if (kategori) {
                    kategori.jenis = kategori.jenis || [];
                    kategori.jenis.push({ id: created.id, nama_jenis: created.nama_jenis });
                }

                loadJenis(katSelect.value, jenisSelect, created.id);
                // hide manual
                manualGroup.classList.add('d-none');
                namaInput.value = '';
            } catch (err) {
                alert('Gagal menambah jenis. Periksa console.');
            } finally {
                this.disabled = false;
                this.innerText = 'Tambah';
            }
        });
    });

    document.querySelectorAll('.btnCancelManualEdit').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const manualGroup = document.getElementById(`jenis_manual_group_edit_${id}`);
            const jenisSelect = document.getElementById(`jenis_edit_${id}`);
            if (manualGroup) manualGroup.classList.add('d-none');
            // reload jenis for current category to reset sentinel
            const kat = document.getElementById(`kategori_edit_${id}`);
            loadJenis(kat.value, jenisSelect);
        });
    });

    @foreach($atlet->prestasis as $p)
    (function() {
        const id = {{ $p->id }};
        const modalId = '#editPrestasiModal-{{ $p->id }}';
        const katSelect = document.getElementById('kategori_edit_{{ $p->id }}');
        const jenisSelect = document.getElementById('jenis_edit_{{ $p->id }}');
        const manualGroup = document.getElementById('jenis_manual_group_edit_{{ $p->id }}');

        $(modalId).on('shown.bs.modal', function() {

            loadJenis(katSelect.value, jenisSelect, '{{ $p->rekam_jejak_kejuaraan_jenis_id }}');

            const exists = Array.from(jenisSelect.options).some(opt => opt.value == '{{ $p->rekam_jejak_kejuaraan_jenis_id }}');
            if (!exists) {
                jenisSelect.value = '__tambah_baru';
                if (manualGroup) manualGroup.classList.remove('d-none');
            }

            loadNomor('{{ $p->cabor_id }}', document.getElementById('cabor_nomor_id_edit_{{ $p->id }}'), '{{ $p->cabor_nomor_id }}');
            loadSpesialis('{{ $p->cabor_nomor_id }}', document.getElementById('cabor_spesialis_id_edit_{{ $p->id }}'), '{{ $p->cabor_spesialis_id }}');
        });

        document.getElementById('cabor_id_edit_{{ $p->id }}')?.addEventListener('change', function() {
            loadNomor(this.value, document.getElementById('cabor_nomor_id_edit_{{ $p->id }}'));
            document.getElementById('cabor_spesialis_id_edit_{{ $p->id }}').innerHTML = '<option value="">-- Pilih Spesialis --</option>';
        });

        document.getElementById('cabor_nomor_id_edit_{{ $p->id }}')?.addEventListener('change', function() {
            loadSpesialis(this.value, document.getElementById('cabor_spesialis_id_edit_{{ $p->id }}'));
        });

    })();
    @endforeach

})();

(function initAddCaborChain() {
    document.getElementById('cabor_id_add')?.addEventListener('change', function() {
        loadNomor(this.value, document.getElementById('cabor_nomor_id_add'));
        document.getElementById('cabor_spesialis_id_add').innerHTML = '<option value="">-- Pilih Spesialis --</option>';
    });

    document.getElementById('cabor_nomor_id_add')?.addEventListener('change', function() {
        loadSpesialis(this.value, document.getElementById('cabor_spesialis_id_add'));
    });
})();

</script>
@endpush
