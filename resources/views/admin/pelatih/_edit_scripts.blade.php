{{-- resources/views/admin/pelatih/_edit_scripts.blade.php --}}

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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
    .bg-primary-gradient { background: linear-gradient(-45deg, #1572e8, #48abf7); }
    .bg-warning-gradient { background: linear-gradient(-45deg, #ffc107, #ffdb6e); }
</style>

@push('scripts')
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
        // Init Select2
        $('#caborSelect').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Cabor --' });
        $('#province_id').select2({ theme: "bootstrap-5", width: '100%' });
        $('#regency_id').select2({ theme: "bootstrap-5", width: '100%' });
        $('#district_id').select2({ theme: "bootstrap-5", width: '100%' });
        $('#village_id').select2({ theme: "bootstrap-5", width: '100%' });

        const oldKab = "{{ $pelatih->kabupaten_kode }}";
        const oldKec = "{{ $pelatih->kecamatan_kode }}";
        const oldDes = "{{ $pelatih->desa_kode }}";

        function loadWilayah(type, parentId, selectedId, targetSelector) {
            if(!parentId) return;
            
            let url = "{{ route('admin.wilayah.kabupaten', ':id') }}"; 
            
            if(type === 'kecamatan') url = "{{ route('admin.wilayah.kecamatan', ':id') }}";
            if(type === 'desa') url = "{{ route('admin.wilayah.desa', ':id') }}";
            
            url = url.replace(':id', parentId);

            $.ajax({
                url: url,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    let dropdown = $(targetSelector);
                    dropdown.empty();
                    dropdown.append('<option value="">-- Pilih --</option>');
                    
                    $.each(data, function(key, value) {
                        let isSelected = (value.kode == selectedId) ? 'selected' : '';
                        dropdown.append('<option value="'+ value.kode +'" '+ isSelected +'>'+ value.nama +'</option>');
                    });
                    
                    dropdown.prop('disabled', false);
                    dropdown.trigger('change.select2'); 
                }
            });
        }

        let initialProv = $('#province_id').val();
        if(initialProv) {
            loadWilayah('kabupaten', initialProv, oldKab, '#regency_id');
        }

        if(oldKab) {
            loadWilayah('kecamatan', oldKab, oldKec, '#district_id');
        }

        if(oldKec) {
            loadWilayah('desa', oldKec, oldDes, '#village_id');
        }


        $('#province_id').change(function() {
            let id = $(this).val();
            loadWilayah('kabupaten', id, null, '#regency_id');
            $('#district_id').empty().prop('disabled', true);
            $('#village_id').empty().prop('disabled', true);
        });

        $('#regency_id').change(function() {
            let id = $(this).val();
            if(id && id != oldKab) { 
                loadWilayah('kecamatan', id, null, '#district_id');
                $('#village_id').empty().prop('disabled', true);
            } else if (id && id == oldKab && $('#district_id').children('option').length <= 1) {
                 
            }
        });

        $('#district_id').change(function() {
            let id = $(this).val();
            if(id && id != oldKec) {
                loadWilayah('desa', id, null, '#village_id');
            }
        });

    });
</script>
@endpush