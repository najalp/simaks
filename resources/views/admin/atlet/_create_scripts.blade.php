{{-- resources/views/admin/atlet/_create_scripts.blade.php --}}

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
    .select2-container--bootstrap-5 .select2-selection {
        border-radius: 6px;
        border: 2px solid #dee2e6;
        height: calc(2.25rem + 4px);
        padding: 0.375rem 0.75rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: #1572e8;
        box-shadow: 0 0 0 0.2rem rgba(21, 114, 232, 0.25);
    }
    .bg-secondary-gradient { background: linear-gradient(-45deg, #6c757d, #889097); }
    .bg-success-gradient { background: linear-gradient(-45deg, #31ce36, #4daf50); }
</style>

@push('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) { $('#preview-foto').attr('src', e.target.result); }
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

    const dataCabor = @json($cabors);

    $(document).ready(function() {
        
        function populateNomor(row, caborId, selectedId = '') {
            let selectNomor = row.find('.select-nomor');
            let selectSpesialis = row.find('.select-spesialis');
            
            selectNomor.empty().append('<option value="">-- Pilih Nomor --</option>').prop('disabled', true);
            selectSpesialis.empty().append('<option value="">-- Tunggu Nomor --</option>').prop('disabled', true);

            if (caborId) {
                const cabor = dataCabor.find(item => item.id == caborId);
                if (cabor && cabor.nomors && cabor.nomors.length > 0) {
                    selectNomor.prop('disabled', false);
                    cabor.nomors.forEach(nomor => {
                        let isSelected = (selectedId == nomor.id) ? 'selected' : '';
                        selectNomor.append(`<option value="${nomor.id}" ${isSelected}>${nomor.no_cabor}</option>`);
                    });
                } else {
                    selectNomor.append('<option value="">Tidak ada nomor</option>');
                }
            }
        }

        function populateSpesialis(row, caborId, nomorId, selectedId = '') {
            let selectSpesialis = row.find('.select-spesialis');
            selectSpesialis.empty().append('<option value="">-- Pilih Spesialisasi --</option>').prop('disabled', true);

            if (caborId && nomorId) {
                const cabor = dataCabor.find(item => item.id == caborId);
                if(cabor) {
                    const nomor = cabor.nomors.find(item => item.id == nomorId);
                    if (nomor && nomor.spesialis && nomor.spesialis.length > 0) {
                        selectSpesialis.prop('disabled', false);
                        nomor.spesialis.forEach(spes => {
                            let isSelected = (selectedId == spes.id) ? 'selected' : '';
                            selectSpesialis.append(`<option value="${spes.id}" ${isSelected}>${spes.spesialis}</option>`);
                        });
                    } else {
                        selectSpesialis.append('<option value="">Tidak ada spesialisasi</option>');
                    }
                }
            }
        }

        function populatePelatih(row, caborId, selectedId = '') {
            let selectPelatih = row.find('.select-pelatih');
            selectPelatih.empty().append('<option value="">Memuat...</option>').prop('disabled', true);

            if (caborId) {
                let urlAjax = "{{ route('admin.ajax.pelatih.cabor', ':id') }}".replace(':id', caborId);

                $.ajax({
                    url: urlAjax,
                    type: "GET", 
                    dataType: "json",
                    success: function(data) {
                        selectPelatih.empty().append('<option value="">-- Pilih Pelatih --</option>');
                        if (data.length > 0) {
                            
                            if(!selectPelatih.hasClass('is-readonly-mode')) {
                                selectPelatih.prop('disabled', false);
                            }
                            
                            data.forEach(pelatih => {
                                let isSelected = (selectedId == pelatih.id) ? 'selected' : '';
                                selectPelatih.append(`<option value="${pelatih.id}" ${isSelected}>${pelatih.nama_lengkap}</option>`);
                            });
                        } else {
                            selectPelatih.append('<option value="">Tidak ada pelatih</option>');
                        }
                    },
                    error: function() {
                        selectPelatih.empty().append('<option value="">Gagal memuat pelatih</option>');
                    }
                });
            } else {
                selectPelatih.empty().append('<option value="">-- Tunggu Cabor --</option>');
            }
        }

        $(document).on('change', '.select-cabor', function() {
            let row = $(this).closest('.keolahragaan-item');
            let caborId = $(this).val();
            populateNomor(row, caborId);
            populatePelatih(row, caborId);
        });

        $(document).on('change', '.select-nomor', function() {
            let row = $(this).closest('.keolahragaan-item');
            let caborId = row.find('.select-cabor').val();
            let nomorId = $(this).val();
            populateSpesialis(row, caborId, nomorId);
        });

        $('#btn-add-keolahragaan').click(function() {
            let firstRow = $('.keolahragaan-item').first();
            let newRow = firstRow.clone();

            newRow.find('select').val('');
            newRow.find('.select-nomor').empty().append('<option value="">-- Tunggu Cabor --</option>').prop('disabled', true);
            newRow.find('.select-spesialis').empty().append('<option value="">-- Tunggu Nomor --</option>').prop('disabled', true);
            newRow.find('.select-pelatih').empty().append('<option value="">-- Tunggu Cabor --</option>').prop('disabled', true);
            newRow.find('.btn-remove-item').show();

            $('#keolahragaan-container').append(newRow);
        });

        $(document).on('click', '.btn-remove-item', function() {
            if ($('.keolahragaan-item').length > 1) {
                $(this).closest('.keolahragaan-item').remove();
            }
        });

        const oldCaborIds = @json(old('cabor_id', []));
        const oldNomorIds = @json(old('cabor_nomor_id', []));
        const oldSpesialisIds = @json(old('cabor_spesialis_id', []));
        const oldPelatihIds = @json(old('pelatih_id', []));

        if (oldCaborIds && oldCaborIds.length > 0) {
            $('#keolahragaan-container').empty();
            
            oldCaborIds.forEach((caborId, index) => {
                let nomorId = oldNomorIds[index] || '';
                let spesialisId = oldSpesialisIds[index] || '';
                let pelatihId = oldPelatihIds[index] || '';
                
                let isReadonlyAttr = "{{ isset($readonly) && $readonly ? 'disabled is-readonly-mode' : '' }}";

                let rowHtml = `
                <div class="keolahragaan-item bg-light p-3 rounded border-2 mb-3 position-relative">
                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 mt-2 me-2 btn-remove-item" ${index === 0 ? 'style="display:none;"' : ''} title="Hapus Baris Ini">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="fw-bold mb-1" style="font-size: 13px;">Cabor <span class="text-danger">*</span></label>
                            <select name="cabor_id[]" class="form-select border-primary fw-bold select-cabor" required ${isReadonlyAttr}>
                                <option value="" disabled>-- Pilih Cabor --</option>
                                @foreach($cabors as $cb)
                                    <option value="{{ $cb->id }}" ${caborId == '{{ $cb->id }}' ? 'selected' : ''}>{{ $cb->nama_cabor }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold mb-1" style="font-size: 13px;">Nomor Tanding</label>
                            <select name="cabor_nomor_id[]" class="form-select border-2 select-nomor" ${isReadonlyAttr}></select>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold mb-1" style="font-size: 13px;">Spesialisasi</label>
                            <select name="cabor_spesialis_id[]" class="form-select border-2 select-spesialis" ${isReadonlyAttr}></select>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold mb-1" style="font-size: 13px;">Pelatih <span class="text-muted fw-normal">(Opsional)</span></label>
                            <select name="pelatih_id[]" class="form-select border-2 select-pelatih ${isReadonlyAttr}" ${isReadonlyAttr}></select>
                        </div>
                    </div>
                </div>`;
                
                $('#keolahragaan-container').append(rowHtml);
                let currentRow = $('.keolahragaan-item').last();

                populateNomor(currentRow, caborId, nomorId);
                setTimeout(() => populateSpesialis(currentRow, caborId, nomorId, spesialisId), 200);
                populatePelatih(currentRow, caborId, pelatihId);
            });
        } 
        else {
            $('.select-cabor').each(function() {
                if($(this).val()) {
                    let row = $(this).closest('.keolahragaan-item');
                    let caborId = $(this).val();
                    populatePelatih(row, caborId);
                }
            });
        }

        function toggleKtpForm() {
            if ($('#sama_dengan_domisili').is(':checked')) {
                $('#form_alamat_ktp').slideUp();
                $('#form_alamat_ktp select, #form_alamat_ktp textarea').prop('required', false);
            } else {
                $('#form_alamat_ktp').slideDown();
                $('#form_alamat_ktp select, #form_alamat_ktp textarea').prop('required', true);
            }
        }
        
        toggleKtpForm(); 
        $('#sama_dengan_domisili').change(function() { toggleKtpForm(); });
        $('#province_id').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Provinsi --' });
        $('#regency_id').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Kab/Kota --' });
        $('#district_id').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Kecamatan --' });
        $('#village_id').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Desa --' });

        $('#province_id').change(function() {
            let provID = $(this).val();
            if(provID) {
                $('#regency_id').empty().append('<option value="">Memuat...</option>').prop('disabled', true);
                $('#district_id').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', true);
                $('#village_id').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', true);

                $.ajax({
                    url: "{{ route('admin.wilayah.kabupaten', ':id') }}".replace(':id', provID),
                    type: "GET", dataType: "json",
                    success: function(data) {
                        $('#regency_id').empty().append('<option value="">-- Pilih Kab/Kota --</option>').prop('disabled', false);
                        $.each(data, function(key, value) {
                            $('#regency_id').append('<option value="'+ value.kode +'">'+ value.nama +'</option>');
                        });
                    }
                });
            } else {
                $('#regency_id').prop('disabled', true);
            }
        });

        $('#regency_id').change(function() {
            let kabID = $(this).val();
            if(kabID) {
                $('#district_id').empty().append('<option value="">Memuat...</option>').prop('disabled', true);
                $('#village_id').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', true);

                $.ajax({
                    url: "{{ route('admin.wilayah.kecamatan', ':id') }}".replace(':id', kabID),
                    type: "GET", dataType: "json",
                    success: function(data) {
                        $('#district_id').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', false);
                        $.each(data, function(key, value) {
                            $('#district_id').append('<option value="'+ value.kode +'">'+ value.nama +'</option>');
                        });
                    }
                });
            } else {
                $('#district_id').prop('disabled', true);
            }
        });

        $('#district_id').change(function() {
            let kecID = $(this).val();
            if(kecID) {
                $('#village_id').empty().append('<option value="">Memuat...</option>').prop('disabled', true);
                $.ajax({
                    url: "{{ route('admin.wilayah.desa', ':id') }}".replace(':id', kecID),
                    type: "GET", dataType: "json",
                    success: function(data) {
                        $('#village_id').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', false);
                        $.each(data, function(key, value) {
                            $('#village_id').append('<option value="'+ value.kode +'">'+ value.nama +'</option>');
                        });
                    }
                });
            } else {
                $('#village_id').prop('disabled', true);
            }
        });

        $('#ktp_province_id').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Provinsi KTP --' });
        $('#ktp_regency_id').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Kab/Kota KTP --' });
        $('#ktp_district_id').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Kecamatan KTP --' });
        $('#ktp_village_id').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Desa KTP --' });

        $('#ktp_province_id').change(function() {
            let provID = $(this).val();
            if(provID) {
                $('#ktp_regency_id').empty().append('<option value="">Memuat...</option>').prop('disabled', true);
                $('#ktp_district_id').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', true);
                $('#ktp_village_id').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', true);

                $.ajax({
                    url: "{{ route('admin.wilayah.kabupaten', ':id') }}".replace(':id', provID),
                    type: "GET", dataType: "json",
                    success: function(data) {
                        $('#ktp_regency_id').empty().append('<option value="">-- Pilih Kab/Kota --</option>').prop('disabled', false);
                        $.each(data, function(key, value) {
                            $('#ktp_regency_id').append('<option value="'+ value.kode +'">'+ value.nama +'</option>');
                        });
                    }
                });
            } else {
                $('#ktp_regency_id').prop('disabled', true);
            }
        });

        $('#ktp_regency_id').change(function() {
            let kabID = $(this).val();
            if(kabID) {
                $('#ktp_district_id').empty().append('<option value="">Memuat...</option>').prop('disabled', true);
                $('#ktp_village_id').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', true);

                $.ajax({
                    url: "{{ route('admin.wilayah.kecamatan', ':id') }}".replace(':id', kabID),
                    type: "GET", dataType: "json",
                    success: function(data) {
                        $('#ktp_district_id').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', false);
                        $.each(data, function(key, value) {
                            $('#ktp_district_id').append('<option value="'+ value.kode +'">'+ value.nama +'</option>');
                        });
                    }
                });
            } else {
                $('#ktp_district_id').prop('disabled', true);
            }
        });

        $('#ktp_district_id').change(function() {
            let kecID = $(this).val();
            if(kecID) {
                $('#ktp_village_id').empty().append('<option value="">Memuat...</option>').prop('disabled', true);
                $.ajax({
                    url: "{{ route('admin.wilayah.desa', ':id') }}".replace(':id', kecID),
                    type: "GET", dataType: "json",
                    success: function(data) {
                        $('#ktp_village_id').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', false);
                        $.each(data, function(key, value) {
                            $('#ktp_village_id').append('<option value="'+ value.kode +'">'+ value.nama +'</option>');
                        });
                    }
                });
            } else {
                $('#ktp_village_id').prop('disabled', true);
            }
        });

    });
</script>
@endpush