{{-- resources/views/admin/wasit/_form_scripts.blade.php --}}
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
            $('.select2').select2({ theme: "bootstrap-5", width: '100%' });
            $('.select2-cabor').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Cari PB / Cabor --' });
            $('#provinsi_kode, #ktp_provinsi_kode').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Provinsi --' });
            $('#kabupaten_kode, #ktp_kabupaten_kode').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Kab/Kota --' });
            $('#kecamatan_kode, #ktp_kecamatan_kode').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Kecamatan --' });
            $('#desa_kode, #ktp_desa_kode').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Desa --' });
        }
        initSelect2();

        function toggleKtpForm() {
            if ($('#is_ktp_sama').is(':checked')) {
                $('#ktp_block').hide();
                $('#ktp_provinsi_kode, #ktp_kabupaten_kode, #ktp_kecamatan_kode, #ktp_desa_kode, #ktp_alamat_detail').removeAttr('required');
            } else {
                $('#ktp_block').show();
                $('#ktp_provinsi_kode, #ktp_kabupaten_kode, #ktp_kecamatan_kode, #ktp_desa_kode, #ktp_alamat_detail').attr('required', 'required');
            }
        }
        toggleKtpForm(); 
        $(document).on('change', '#is_ktp_sama', toggleKtpForm);

        $(document).on('change', '#provinsi_kode', function() {
            let provID = $(this).val();
            $('#kabupaten_kode').empty().append('<option value="">Memuat...</option>').prop('disabled', true);
            $('#kecamatan_kode').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', true);
            $('#desa_kode').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', true);

            if(provID) {
                $.ajax({
                    url: `/admin/wilayah/kabupaten/${provID}`, type: "GET", dataType: "json",
                    success: function(data) {
                        $('#kabupaten_kode').empty().append('<option value="">-- Pilih Kab/Kota --</option>').prop('disabled', false);
                        $.each(data, function(key, value) { $('#kabupaten_kode').append('<option value="'+ value.kode +'">'+ value.nama +'</option>'); });
                    }
                });
            }
        });

        $(document).on('change', '#kabupaten_kode', function() {
            let kabID = $(this).val();
            $('#kecamatan_kode').empty().append('<option value="">Memuat...</option>').prop('disabled', true);
            $('#desa_kode').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', true);

            if(kabID) {
                $.ajax({
                    url: `/admin/wilayah/kecamatan/${kabID}`, type: "GET", dataType: "json",
                    success: function(data) {
                        $('#kecamatan_kode').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', false);
                        $.each(data, function(key, value) { $('#kecamatan_kode').append('<option value="'+ value.kode +'">'+ value.nama +'</option>'); });
                    }
                });
            }
        });

        $(document).on('change', '#kecamatan_kode', function() {
            let kecID = $(this).val();
            $('#desa_kode').empty().append('<option value="">Memuat...</option>').prop('disabled', true);

            if(kecID) {
                $.ajax({
                    url: `/admin/wilayah/desa/${kecID}`, type: "GET", dataType: "json",
                    success: function(data) {
                        $('#desa_kode').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', false);
                        $.each(data, function(key, value) { $('#desa_kode').append('<option value="'+ value.kode +'">'+ value.nama +'</option>'); });
                    }
                });
            }
        });

        $(document).on('change', '#ktp_provinsi_kode', function() {
            let provID = $(this).val();
            $('#ktp_kabupaten_kode').empty().append('<option value="">Memuat...</option>').prop('disabled', true);
            $('#ktp_kecamatan_kode').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', true);
            $('#ktp_desa_kode').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', true);

            if(provID) {
                $.ajax({
                    url: `/admin/wilayah/kabupaten/${provID}`, type: "GET", dataType: "json",
                    success: function(data) {
                        $('#ktp_kabupaten_kode').empty().append('<option value="">-- Pilih Kab/Kota --</option>').prop('disabled', false);
                        $.each(data, function(key, value) { $('#ktp_kabupaten_kode').append('<option value="'+ value.kode +'">'+ value.nama +'</option>'); });
                    }
                });
            }
        });

        $(document).on('change', '#ktp_kabupaten_kode', function() {
            let kabID = $(this).val();
            $('#ktp_kecamatan_kode').empty().append('<option value="">Memuat...</option>').prop('disabled', true);
            $('#ktp_desa_kode').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', true);

            if(kabID) {
                $.ajax({
                    url: `/admin/wilayah/kecamatan/${kabID}`, type: "GET", dataType: "json",
                    success: function(data) {
                        $('#ktp_kecamatan_kode').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', false);
                        $.each(data, function(key, value) { $('#ktp_kecamatan_kode').append('<option value="'+ value.kode +'">'+ value.nama +'</option>'); });
                    }
                });
            }
        });

        $(document).on('change', '#ktp_kecamatan_kode', function() {
            let kecID = $(this).val();
            $('#ktp_desa_kode').empty().append('<option value="">Memuat...</option>').prop('disabled', true);

            if(kecID) {
                $.ajax({
                    url: `/admin/wilayah/desa/${kecID}`, type: "GET", dataType: "json",
                    success: function(data) {
                        $('#ktp_desa_kode').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', false);
                        $.each(data, function(key, value) { $('#ktp_desa_kode').append('<option value="'+ value.kode +'">'+ value.nama +'</option>'); });
                    }
                });
            }
        });

        @if(isset($wasit))
            // Domisili
            let oldProv = "{{ old('provinsi_kode', $wasit->provinsi_kode ?? '') }}";
            let oldKab = "{{ old('kabupaten_kode', $wasit->kabupaten_kode ?? '') }}";
            let oldKec = "{{ old('kecamatan_kode', $wasit->kecamatan_kode ?? '') }}";
            let oldDesa = "{{ old('desa_kode', $wasit->desa_kode ?? '') }}";

            if (oldProv) {
                $.get(`/admin/wilayah/kabupaten/${oldProv}`, function(data) {
                    $('#kabupaten_kode').empty().append('<option value="">-- Pilih Kab/Kota --</option>').prop('disabled', false);
                    $.each(data, function(key, value) { 
                        let selected = (value.kode == oldKab) ? 'selected' : '';
                        $('#kabupaten_kode').append('<option value="'+ value.kode +'" '+selected+'>'+ value.nama +'</option>'); 
                    });
                    
                    if (oldKab) {
                        $.get(`/admin/wilayah/kecamatan/${oldKab}`, function(data) {
                            $('#kecamatan_kode').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', false);
                            $.each(data, function(key, value) { 
                                let selected = (value.kode == oldKec) ? 'selected' : '';
                                $('#kecamatan_kode').append('<option value="'+ value.kode +'" '+selected+'>'+ value.nama +'</option>'); 
                            });
                            
                            if (oldKec) {
                                $.get(`/admin/wilayah/desa/${oldKec}`, function(data) {
                                    $('#desa_kode').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', false);
                                    $.each(data, function(key, value) { 
                                        let selected = (value.kode == oldDesa) ? 'selected' : '';
                                        $('#desa_kode').append('<option value="'+ value.kode +'" '+selected+'>'+ value.nama +'</option>'); 
                                    });
                                });
                            }
                        });
                    }
                });
            }

            // KTP
            let oldKtpProv = "{{ old('ktp_provinsi_kode', $wasit->ktp_provinsi_kode ?? '') }}";
            let oldKtpKab = "{{ old('ktp_kabupaten_kode', $wasit->ktp_kabupaten_kode ?? '') }}";
            let oldKtpKec = "{{ old('ktp_kecamatan_kode', $wasit->ktp_kecamatan_kode ?? '') }}";
            let oldKtpDesa = "{{ old('ktp_desa_kode', $wasit->ktp_desa_kode ?? '') }}";

            if (oldKtpProv) {
                $.get(`/admin/wilayah/kabupaten/${oldKtpProv}`, function(data) {
                    $('#ktp_kabupaten_kode').empty().append('<option value="">-- Pilih Kab/Kota --</option>').prop('disabled', false);
                    $.each(data, function(key, value) { 
                        let selected = (value.kode == oldKtpKab) ? 'selected' : '';
                        $('#ktp_kabupaten_kode').append('<option value="'+ value.kode +'" '+selected+'>'+ value.nama +'</option>'); 
                    });
                    
                    if (oldKtpKab) {
                        $.get(`/admin/wilayah/kecamatan/${oldKtpKab}`, function(data) {
                            $('#ktp_kecamatan_kode').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', false);
                            $.each(data, function(key, value) { 
                                let selected = (value.kode == oldKtpKec) ? 'selected' : '';
                                $('#ktp_kecamatan_kode').append('<option value="'+ value.kode +'" '+selected+'>'+ value.nama +'</option>'); 
                            });
                            
                            if (oldKtpKec) {
                                $.get(`/admin/wilayah/desa/${oldKtpKec}`, function(data) {
                                    $('#ktp_desa_kode').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', false);
                                    $.each(data, function(key, value) { 
                                        let selected = (value.kode == oldKtpDesa) ? 'selected' : '';
                                        $('#ktp_desa_kode').append('<option value="'+ value.kode +'" '+selected+'>'+ value.nama +'</option>'); 
                                    });
                                });
                            }
                        });
                    }
                });
            }
        @endif

        $('.keolahragaan-item').each(function() {
            let itemWrapper = $(this);
            let caborSelect = itemWrapper.find('.select2-cabor');
            let nomorSelect = itemWrapper.find('.select-nomor');
            let spesialisSelect = itemWrapper.find('.select-spesialis');

            let caborId = caborSelect.val();
            let selectedNomorId = nomorSelect.data('selected');
            let selectedSpesialisId = spesialisSelect.data('selected');

            if(caborId) {
                $.ajax({
                    url: `/admin/ajax/nomor/${caborId}`, type: "GET", dataType: "json",
                    success: function(data) {
                        nomorSelect.empty().append('<option value="">-- Pilih Nomor Cabor --</option>');
                        data.forEach(n => {
                            let isSel = (n.id == selectedNomorId) ? 'selected' : '';
                            nomorSelect.append(`<option value="${n.id}" ${isSel}>${n.no_cabor}</option>`);
                        });

                        if(selectedNomorId) {
                            $.ajax({
                                url: `/admin/ajax/spesialis/${selectedNomorId}`, type: "GET", dataType: "json",
                                success: function(dataSp) {
                                    spesialisSelect.empty().append('<option value="">-- Pilih Spesialisasi --</option>');
                                    dataSp.forEach(s => {
                                        let isSelSp = (s.id == selectedSpesialisId) ? 'selected' : '';
                                        spesialisSelect.append(`<option value="${s.id}" ${isSelSp}>${s.spesialis}</option>`);
                                    });
                                }
                            });
                        }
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

                newItem.querySelectorAll('select, input').forEach(el => {
                    if(el.tagName === 'SELECT') {
                        el.selectedIndex = 0;
                        el.removeAttribute('data-selected'); 
                    } else {
                        el.value = '';
                    }
                });
                
                const nomorSelect = newItem.querySelector('.select-nomor');
                if(nomorSelect) {
                    nomorSelect.innerHTML = '<option value="">-- Pilih Cabor Dulu --</option>';
                }

                const spesialisSelect = newItem.querySelector('.select-spesialis');
                if(spesialisSelect) {
                    spesialisSelect.innerHTML = '<option value="">-- Pilih Nomor Dulu --</option>';
                }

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
                type: "GET", 
                dataType: "json",
                success: function(data) {
                    nomorSelect.html('<option value="">-- Pilih Nomor Cabor --</option>');
                    if(data.length > 0) {
                        data.forEach(n => nomorSelect.append(`<option value="${n.id}">${n.no_cabor}</option>`));
                    } else {
                        nomorSelect.html('<option value="">-- Tidak Ada Nomor --</option>');
                    }
                },
                error: function() {
                    nomorSelect.html('<option value="">-- Gagal Memuat --</option>');
                }
            });
        });

        $(document).on('change', '.select-nomor', function() {
            const itemWrapper = $(this).closest('.keolahragaan-item');
            const nomorId = $(this).val();
            const spesialisSelect = itemWrapper.find('.select-spesialis');

            if(!nomorId) {
                spesialisSelect.html('<option value="">-- Pilih Nomor Dulu --</option>'); 
                return;
            }
            spesialisSelect.html('<option value="">Memuat...</option>');

            $.ajax({
                url: `/admin/ajax/spesialis/${nomorId}`,
                type: "GET", 
                dataType: "json",
                success: function(data) {
                    spesialisSelect.html('<option value="">-- Pilih Spesialisasi --</option>');
                    if(data.length > 0) {
                        data.forEach(s => spesialisSelect.append(`<option value="${s.id}">${s.spesialis}</option>`));
                    } else {
                        spesialisSelect.html('<option value="">-- Tidak Ada Spesialisasi --</option>');
                    }
                },
                error: function() {
                    spesialisSelect.html('<option value="">-- Gagal Memuat --</option>');
                }
            });
        });

    });
</script>
@endpush