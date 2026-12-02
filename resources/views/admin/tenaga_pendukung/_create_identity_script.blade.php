{{-- resources/views/admin/tenaga_pendukung/_create_identity_script.blade.php --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    
    function initSelect2() {
        $('.select2-cabor').select2({
            placeholder: "-- Cari PB / Cabor --",
            allowClear: true,
            width: '100%'
        });
    }
    initSelect2();

    const chkAllCabor = $('#is_all_cabor');
    const overlayCabor = $('#cabor-overlay');
    const btnAddCabor = $('#btn-add-cabor');

    chkAllCabor.change(function() {
        if ($(this).is(':checked')) {
            overlayCabor.fadeIn();
            btnAddCabor.hide();
            $('.select2-cabor').val(null).trigger('change').prop('required', false);
            $('.select-nomor').html('<option value="">-- Pilih Cabor Dulu --</option>');
            $('.select-spesialis').html('<option value="">-- Pilih Nomor Dulu --</option>');
        } else {
            overlayCabor.fadeOut();
            btnAddCabor.show();
            $('.select2-cabor').prop('required', true);
        }
    });

    const isKtpSamaCheckbox = document.getElementById('sama_dengan_domisili');
    const formAlamatKtp = document.getElementById('form_alamat_ktp');
    
    function toggleKtpForm() {
        if (isKtpSamaCheckbox.checked) {
            formAlamatKtp.style.display = 'none';
        } else {
            formAlamatKtp.style.display = 'block';
        }
    }

    if (isKtpSamaCheckbox) {
        toggleKtpForm();
        isKtpSamaCheckbox.addEventListener('change', toggleKtpForm);
    }

    const container = document.getElementById('keolahragaan-container');

    if (document.getElementById('btn-add-cabor')) {
        document.getElementById('btn-add-cabor').addEventListener('click', function () {
            const items = document.querySelectorAll('.keolahragaan-item');
            if (items.length === 0) return;

            $('.select2-cabor').select2('destroy');

            const firstItem = items[0];
            const newItem = firstItem.cloneNode(true);

            newItem.querySelectorAll('select').forEach(function(select) {
                select.value = '';
            });

            const nomorSelect = newItem.querySelector('.select-nomor');
            if(nomorSelect) nomorSelect.innerHTML = '<option value="">-- Pilih Cabor Dulu --</option>';

            const spesialisSelect = newItem.querySelector('.select-spesialis');
            if(spesialisSelect) spesialisSelect.innerHTML = '<option value="">-- Pilih Nomor Dulu --</option>';

            let btnRemove = newItem.querySelector('.btn-remove-item');
            if (!btnRemove) {
                btnRemove = document.createElement('button');
                btnRemove.type = 'button';
                btnRemove.className = 'btn btn-sm btn-danger position-absolute top-0 end-0 mt-2 me-2 btn-remove-item';
                btnRemove.title = 'Hapus Baris Ini';
                btnRemove.innerHTML = '<i class="fas fa-times"></i>';
                newItem.appendChild(btnRemove);
            }

            container.appendChild(newItem);
            
            initSelect2();
            
            attachRemoveEvent(btnRemove);
            attachChangeEvent(newItem);
        });
    }

    function attachRemoveEvent(button) {
        button.addEventListener('click', function () {
            this.closest('.keolahragaan-item').remove();
        });
    }

    function attachChangeEvent(itemWrapper) {
        const $caborSelect = $(itemWrapper).find('.select2-cabor');
        const nomorSelect = itemWrapper.querySelector('.select-nomor');
        const spesialisSelect = itemWrapper.querySelector('.select-spesialis');

        if ($caborSelect.length && nomorSelect) {
            $caborSelect.on('change', function() {
                const caborId = $(this).val();
                if(!caborId) return;

                nomorSelect.innerHTML = '<option value="">Memuat...</option>';
                if(spesialisSelect) spesialisSelect.innerHTML = '<option value="">-- Pilih Nomor Dulu --</option>';

                fetch(`/admin/ajax/nomor/${caborId}`)
                    .then(response => response.json())
                    .then(data => {
                        nomorSelect.innerHTML = '<option value="">-- Semua Nomor / Tidak Spesifik --</option>';
                        data.forEach(nomor => {
                            nomorSelect.innerHTML += `<option value="${nomor.id}">${nomor.no_cabor}</option>`;
                        });
                    })
                    .catch(error => {
                        nomorSelect.innerHTML = '<option value="">Gagal memuat</option>';
                    });
            });
        }

        if (nomorSelect && spesialisSelect) {
            nomorSelect.addEventListener('change', function() {
                const nomorId = this.value;
                if (!nomorId) {
                    spesialisSelect.innerHTML = '<option value="">-- Pilih Nomor Dulu --</option>';
                    return;
                }
                
                spesialisSelect.innerHTML = '<option value="">Memuat...</option>';

                fetch(`/admin/ajax/spesialis/${nomorId}`)
                    .then(response => response.json())
                    .then(data => {
                        spesialisSelect.innerHTML = '<option value="">-- Semua Spesialisasi / Tidak Spesifik --</option>';
                        data.forEach(sp => {
                            spesialisSelect.innerHTML += `<option value="${sp.id}">${sp.spesialis}</option>`;
                        });
                    })
                    .catch(error => {
                        spesialisSelect.innerHTML = '<option value="">Gagal memuat</option>';
                    });
            });
        }
    }

    document.querySelectorAll('.keolahragaan-item').forEach(item => {
        attachChangeEvent(item);
    });

    if(typeof attachWilayahEvents === 'function') {
        attachWilayahEvents('province_id', 'regency_id', 'district_id', 'village_id');
        attachWilayahEvents('ktp_province_id', 'ktp_regency_id', 'ktp_district_id', 'ktp_village_id');
    }
});

function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace("fa-eye", "fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.replace("fa-eye-slash", "fa-eye");
    }
}
</script>