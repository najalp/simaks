{{-- resources/views/admin/pelatih/_form_scripts.blade.php --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

<style>
    .select2-container--bootstrap-5 .select2-selection {
        border-radius: 6px;
        border: 1px solid #ced4da; 
        height: calc(2.25rem + 2px);
        padding: 0.375rem 0.75rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: #1572e8;
        box-shadow: 0 0 0 0.2rem rgba(21, 114, 232, 0.25);
    }
</style>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#preview-foto').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }

    $(document).ready(function() {
        
        function initSelect2() {
            $('.select2-cabor').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Cabor --' });
            $('#province_id, #ktp_province_id').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Provinsi --' });
            $('#regency_id, #ktp_regency_id').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Kab/Kota --' });
            $('#district_id, #ktp_district_id').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Kecamatan --' });
            $('#village_id, #ktp_village_id').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Desa --' });
        }
        initSelect2();

        function toggleKtpForm() {
            if ($('#sama_dengan_domisili').is(':checked')) {
                $('#form_alamat_ktp').hide();
            } else {
                $('#form_alamat_ktp').show();
            }
        }
        toggleKtpForm(); 
        $(document).on('change', '#sama_dengan_domisili', toggleKtpForm);

        $(document).on('change', '#province_id', function() {
            let provID = $(this).val();
            $('#regency_id').empty().append('<option value="">Memuat...</option>').prop('disabled', true);
            $('#district_id').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', true);
            $('#village_id').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', true);

            if(provID) {
                let url = "{{ route('admin.wilayah.kabupaten', ':id') }}".replace(':id', provID);
                $.ajax({
                    url: url, type: "GET", dataType: "json",
                    success: function(data) {
                        $('#regency_id').empty().append('<option value="">-- Pilih Kab/Kota --</option>').prop('disabled', false);
                        $.each(data, function(key, value) { $('#regency_id').append('<option value="'+ value.kode +'">'+ value.nama +'</option>'); });
                    }
                });
            }
        });

        $(document).on('change', '#regency_id', function() {
            let kabID = $(this).val();
            $('#district_id').empty().append('<option value="">Memuat...</option>').prop('disabled', true);
            $('#village_id').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', true);

            if(kabID) {
                let url = "{{ route('admin.wilayah.kecamatan', ':id') }}".replace(':id', kabID);
                $.ajax({
                    url: url, type: "GET", dataType: "json",
                    success: function(data) {
                        $('#district_id').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', false);
                        $.each(data, function(key, value) { $('#district_id').append('<option value="'+ value.kode +'">'+ value.nama +'</option>'); });
                    }
                });
            }
        });

        $(document).on('change', '#district_id', function() {
            let kecID = $(this).val();
            $('#village_id').empty().append('<option value="">Memuat...</option>').prop('disabled', true);

            if(kecID) {
                let url = "{{ route('admin.wilayah.desa', ':id') }}".replace(':id', kecID);
                $.ajax({
                    url: url, type: "GET", dataType: "json",
                    success: function(data) {
                        $('#village_id').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', false);
                        $.each(data, function(key, value) { $('#village_id').append('<option value="'+ value.kode +'">'+ value.nama +'</option>'); });
                    }
                });
            }
        });

        $(document).on('change', '#ktp_province_id', function() {
            let provID = $(this).val();
            $('#ktp_regency_id').empty().append('<option value="">Memuat...</option>').prop('disabled', true);
            $('#ktp_district_id').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', true);
            $('#ktp_village_id').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', true);

            if(provID) {
                let url = "{{ route('admin.wilayah.kabupaten', ':id') }}".replace(':id', provID);
                $.ajax({
                    url: url, type: "GET", dataType: "json",
                    success: function(data) {
                        $('#ktp_regency_id').empty().append('<option value="">-- Pilih Kab/Kota --</option>').prop('disabled', false);
                        $.each(data, function(key, value) { $('#ktp_regency_id').append('<option value="'+ value.kode +'">'+ value.nama +'</option>'); });
                    }
                });
            }
        });

        $(document).on('change', '#ktp_regency_id', function() {
            let kabID = $(this).val();
            $('#ktp_district_id').empty().append('<option value="">Memuat...</option>').prop('disabled', true);
            $('#ktp_village_id').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', true);

            if(kabID) {
                let url = "{{ route('admin.wilayah.kecamatan', ':id') }}".replace(':id', kabID);
                $.ajax({
                    url: url, type: "GET", dataType: "json",
                    success: function(data) {
                        $('#ktp_district_id').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', false);
                        $.each(data, function(key, value) { $('#ktp_district_id').append('<option value="'+ value.kode +'">'+ value.nama +'</option>'); });
                    }
                });
            }
        });

        $(document).on('change', '#ktp_district_id', function() {
            let kecID = $(this).val();
            $('#ktp_village_id').empty().append('<option value="">Memuat...</option>').prop('disabled', true);

            if(kecID) {
                let url = "{{ route('admin.wilayah.desa', ':id') }}".replace(':id', kecID);
                $.ajax({
                    url: url, type: "GET", dataType: "json",
                    success: function(data) {
                        $('#ktp_village_id').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', false);
                        $.each(data, function(key, value) { $('#ktp_village_id').append('<option value="'+ value.kode +'">'+ value.nama +'</option>'); });
                    }
                });
            }
        });

        if (document.getElementById('btn-add-cabor')) {
            $(document).on('click', '#btn-add-cabor', function () {
                const container = document.getElementById('keolahragaan-container');
                const items = document.querySelectorAll('.keolahragaan-item');
                if (items.length === 0) return;

                $('.select2-cabor').select2('destroy'); 
                const newItem = items[0].cloneNode(true);

                newItem.querySelectorAll('select, input').forEach(el => el.value = '');
                
                const nomorSelect = newItem.querySelector('.select-nomor');
                if(nomorSelect) nomorSelect.innerHTML = '<option value="">-- Pilih Cabor Dulu --</option>';

                const spesialisSelect = newItem.querySelector('.select-spesialis');
                if(spesialisSelect) spesialisSelect.innerHTML = '<option value="">-- Pilih Nomor Dulu --</option>';

                let btnRemove = newItem.querySelector('.btn-remove-item');
                if (!btnRemove) {
                    btnRemove = document.createElement('button');
                    btnRemove.type = 'button';
                    btnRemove.className = 'btn btn-sm btn-danger position-absolute top-0 end-0 mt-2 me-2 btn-remove-item';
                    btnRemove.innerHTML = '<i class="fas fa-times"></i>';
                    newItem.appendChild(btnRemove);
                }

                container.appendChild(newItem);
                initSelect2(); 
            });
        }

        $(document).on('click', '.btn-remove-item', function () {
            $(this).closest('.keolahragaan-item').remove();
        });

        $(document).on('change', '.select2-cabor', function() {
            const itemWrapper = $(this).closest('.keolahragaan-item');
            const caborId = $(this).val();
            const nomorSelect = itemWrapper.find('.select-nomor');
            const spesialisSelect = itemWrapper.find('.select-spesialis');

            if(!caborId) return;
            nomorSelect.html('<option value="">Memuat...</option>');
            spesialisSelect.html('<option value="">-- Pilih Nomor Dulu --</option>');

            $.ajax({
                url: `/admin/ajax/nomor/${caborId}`,
                type: "GET", dataType: "json",
                success: function(data) {
                    nomorSelect.html('<option value="">-- Pilih Nomor Cabor --</option>');
                    data.forEach(n => nomorSelect.append(`<option value="${n.id}">${n.no_cabor}</option>`));
                }
            });
        });

        $(document).on('change', '.select-nomor', function() {
            const itemWrapper = $(this).closest('.keolahragaan-item');
            const nomorId = $(this).val();
            const spesialisSelect = itemWrapper.find('.select-spesialis');

            if(!nomorId) {
                spesialisSelect.html('<option value="">-- Pilih Nomor Dulu --</option>'); return;
            }
            spesialisSelect.html('<option value="">Memuat...</option>');

            $.ajax({
                url: `/admin/ajax/spesialis/${nomorId}`,
                type: "GET", dataType: "json",
                success: function(data) {
                    spesialisSelect.html('<option value="">-- Pilih Spesialisasi --</option>');
                    data.forEach(s => spesialisSelect.append(`<option value="${s.id}">${s.spesialis}</option>`));
                }
            });
        });

    });
</script>
@endpush