{{-- resources/views/admin/atlet/partials/form_user.blade.php --}}
@php
    $isEdit = isset($atlet) && $atlet->user;
    $existingKode = $isEdit ? $atlet->user->kode_atlet : null;
    $get = fn($k) => old($k, $isEdit ? ($atlet->user->$k ?? null) : null);
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold">
        Akun Login Atlet
    </div>

    <div class="card-body">
        <div class="mb-3">
            <label class="form-label fw-bold">Kode Atlet (Preview)</label>

            <input type="text"
                   id="kodeAtletPreview"
                   class="form-control"
                   data-existing="{{ $existingKode ?? '' }}"
                   value="{{ $existingKode ?? ($kodePreview ?? 'Belum tersedia — pilih Cabor & Tanggal Lahir') }}"
                   readonly>

            <small class="text-muted d-block">
                Digunakan sebagai <strong>username login</strong> (bukan email).
            </small>
        </div>

        <hr>

        <div class="mb-3">
            <label class="form-label">Email Kontak <span class="text-danger">*</span></label>
            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ $get('email') }}"
                   required>
            <small class="text-muted">Email hanya untuk kontak, notifikasi — login memakai Kode Atlet.</small>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Password</label>

                <div class="input-group">
                    <input type="password"
                        name="password"
                        id="passwordField"
                        class="form-control"
                        placeholder="{{ $isEdit ? 'Kosongkan jika tidak ingin mengubah' : 'Opsional — auto ddmmyy jika dikosongkan' }}">

                    <button type="button"
                            class="btn btn-outline-secondary togglePassword"
                            data-target="passwordField">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>

                <small class="text-muted d-block mt-1">
                    Sistem otomatis mengatur password = tanggal lahir (<code>ddmmyy</code>).
                    @if($isEdit)
                        <br>Kosongkan untuk mempertahankan password lama.
                    @endif
                </small>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Konfirmasi Password</label>

                <div class="input-group">
                    <input type="password"
                        name="password_confirmation"
                        id="confirmPasswordField"
                        class="form-control">

                    <button type="button"
                            class="btn btn-outline-secondary togglePassword"
                            data-target="confirmPasswordField">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
            </div>

        </div>

    </div>
</div>

@push('scripts')
<script>
(function () {

    document.querySelectorAll('.togglePassword').forEach(btn => {
        btn.addEventListener('click', function () {

            const input = document.getElementById(this.dataset.target);
            const icon = this.querySelector("i");

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash"); 
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye"); 
            }
        });
    });

    const kodeInput = document.getElementById('kodeAtletPreview');
    const isEdit = {{ $isEdit ? 'true' : 'false' }};

    if (isEdit) {
        kodeInput.value = kodeInput.dataset.existing || kodeInput.value;
        return;
    }

    const caborSelect = document.getElementById('caborSelect');
    const tglInput = document.querySelector('input[name="tanggal_lahir"]');

    function generateKodePreview() {
        if (!caborSelect.value || !tglInput.value) {
            kodeInput.value = "Belum tersedia — pilih Cabor & Tanggal Lahir";
            return;
        }

        const [yyyy, mm, dd] = tglInput.value.split("-");
        const yy = yyyy.slice(-2);

        const prefix = "630";
        const cabor2 = String(caborSelect.value).padStart(2, '0');
        kodeInput.value = prefix + cabor2 + dd + mm + yy + "ID_ATLET";
    }

    caborSelect?.addEventListener('change', generateKodePreview);
    tglInput?.addEventListener('input', generateKodePreview);
    generateKodePreview();

})();
</script>
@endpush
