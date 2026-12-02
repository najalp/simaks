{{-- resources/views/admin/cabor/_create_identity.blade.php --}}
<div class="card shadow-sm border-0 mb-4" style="border-radius: 8px;">
    <div class="card-body">
        <div class="d-flex align-items-center mb-4">
            <div class="bg-primary-gradient p-2 rounded me-3 shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-medal text-white fa-lg"></i>
            </div>
            <h5 class="card-title fw-bold text-primary mb-0">Identitas Cabor & Akun</h5>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <label class="fw-bold mb-1">Nama Cabang Olahraga <span class="text-danger">*</span></label>
                <input type="text" name="nama_cabor" class="form-control border-2" placeholder="Contoh: KARATE" required value="{{ old('nama_cabor') }}">
            </div>
            
            <div class="col-md-6">
                <label class="fw-bold mb-1">Induk Cabor (Organisasi) <span class="text-danger">*</span></label>
                <select name="pengurus_pbs_id" class="form-select border-2" required>
                    <option value="" selected disabled>-- Pilih Induk Organisasi --</option>
                    @foreach($pengurusPbs as $pb)
                        <option value="{{ $pb->id }}" {{ old('pengurus_pbs_id') == $pb->id ? 'selected' : '' }}>
                            {{ $pb->nama_singkat }} - {{ $pb->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted" style="font-size: 11px;">*Data diambil dari Master Pengurus Provinsi</small>
            </div>

            <div class="col-md-12"><hr class="my-1 border-muted opacity-50"></div>

            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <label class="fw-bold text-dark mb-0">
                        <i class="fas fa-list-ol me-1 text-primary"></i> Nomor Cabor & Spesialisasi
                    </label>
                    <button type="button" class="btn btn-sm btn-outline-primary shadow-sm" onclick="addNomorCabor()">
                        <i class="fas fa-plus me-1"></i> Tambah Nomor
                    </button>
                </div>

                <div id="nomor-container">
                    {{-- Item akan ditambahkan di sini oleh JavaScript --}}
                </div>
                
                <div class="alert alert-light border border-dashed text-center text-muted small py-3" id="empty-nomor-msg">
                    Belum ada Nomor Cabor yang ditambahkan. Klik tombol "Tambah Nomor" di atas.
                </div>
            </div>

            <div class="col-md-12"><hr class="my-1 border-muted opacity-50"></div>
            
            <div class="col-md-12">
                <h6 class="fw-bold text-primary mb-2"><i class="fas fa-lock me-2"></i>Pengaturan Akun Login (Wajib)</h6>
            </div>

            <div class="col-md-12">
                <label class="fw-bold mb-1">Email Resmi (Username) <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="cabor@dispora.com" required value="{{ old('email') }}">
                </div>
                <small class="text-muted fst-italic">*Email ini akan digunakan sebagai username saat login.</small>
            </div>

            <div class="col-md-6">
                <label class="fw-bold mb-1">Password <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-key"></i></span>
                    <input type="password" name="password" id="pass_create" class="form-control" placeholder="Minimal 6 karakter" required minlength="6">
                    <span class="input-group-text bg-white" onclick="togglePassword('pass_create', 'icon_pass')" style="cursor: pointer;">
                        <i class="fas fa-eye text-muted" id="icon_pass"></i>
                    </span>
                </div>
            </div>
            <div class="col-md-6">
                <label class="fw-bold mb-1">Konfirmasi Password <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-check-circle"></i></span>
                    <input type="password" name="password_confirmation" id="conf_create" class="form-control" placeholder="Ulangi password" required minlength="6">
                    <span class="input-group-text bg-white" onclick="togglePassword('conf_create', 'icon_conf')" style="cursor: pointer;">
                        <i class="fas fa-eye text-muted" id="icon_conf"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function addNomorCabor() {
        document.getElementById('empty-nomor-msg').style.display = 'none';

        let uniqueId = Date.now();
        
        let html = `
            <div class="card bg-light border mb-3 shadow-sm" id="nomor-card-${uniqueId}">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="fw-bold text-primary small text-uppercase">Nama Nomor Tanding</label>
                        <button type="button" class="btn btn-xs btn-danger" onclick="removeCard('nomor-card-${uniqueId}')">
                            <i class="fas fa-trash"></i> Hapus Nomor
                        </button>
                    </div>
                    
                    {{-- Input Nama Nomor --}}
                    <input type="text" name="nomors[${uniqueId}][no_cabor]" class="form-control fw-bold border-primary mb-3" 
                           placeholder="Contoh: KUMITE, KATA, 100m Lari" required>

                    {{-- Container Spesialisasi --}}
                    <div class="ps-3 border-start border-3">
                        <label class="small text-muted fw-bold mb-2">Daftar Spesialisasi (Kelas):</label>
                        <div id="spesialis-container-${uniqueId}">
                            {{-- Item Spesialisasi Masuk Sini --}}
                        </div>
                        
                        <button type="button" class="btn btn-xs btn-secondary mt-2" onclick="addSpesialis(${uniqueId})">
                            <i class="fas fa-plus-circle me-1"></i> Tambah Spesialisasi
                        </button>
                    </div>
                </div>
            </div>
        `;

        document.getElementById('nomor-container').insertAdjacentHTML('beforeend', html);
    }

    function addSpesialis(nomorId) {
        let spesialisId = Date.now() + Math.floor(Math.random() * 1000); 

        let html = `
            <div class="input-group input-group-sm mb-2" id="spesialis-item-${spesialisId}">
                <span class="input-group-text bg-white"><i class="fas fa-bullseye text-muted"></i></span>
                <input type="text" name="nomors[${nomorId}][spesialis][]" class="form-control" 
                       placeholder="Contoh: -60kg Putra, Perorangan Putri" required>
                <button class="btn btn-outline-danger" type="button" onclick="removeCard('spesialis-item-${spesialisId}')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;

        document.getElementById(`spesialis-container-${nomorId}`).insertAdjacentHTML('beforeend', html);
    }

    function removeCard(elementId) {
        let element = document.getElementById(elementId);
        if(element) element.remove();

        let container = document.getElementById('nomor-container');
        if (container.children.length === 0) {
            document.getElementById('empty-nomor-msg').style.display = 'block';
        }
    }
</script>