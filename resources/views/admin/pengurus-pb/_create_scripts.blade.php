{{-- resources/views/admin/pengurus-pb/_create_scripts.blade.php --}}
<style>
    .form-control:focus, .form-select:focus {
        border-color: #1572e8;
        box-shadow: 0 0 0 0.2rem rgba(21, 114, 232, 0.25);
    }
    .input-group-text {
        background-color: #f5f5f5;
        border: 1px solid #ced4da;
    }
    .bg-secondary-gradient { background: linear-gradient(-45deg, #6c757d, #889097); }
    .bg-success-gradient { background: linear-gradient(-45deg, #31ce36, #4daf50); }
    
    .select2-container--bootstrap-5 .select2-selection {
        border-radius: 6px;
        border: 1px solid #ced4da;
        height: calc(2.25rem + 2px);
        padding: 0.375rem 0.75rem;
    }
</style>

@push('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) { $('#preview-logo').attr('src', e.target.result); }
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
        $('.select2').select2({ theme: "bootstrap-5", width: '100%' });

        $('#province_id').change(function() {
            let provID = $(this).val();
            if(provID) {
                $('#regency_id').empty().append('<option value="">Memuat...</option>').prop('disabled', true);
                $('#district_id').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', true);
                $('#village_id').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', true);

                let url = "{{ route('admin.wilayah.kabupaten', 'ID_PROVINSI') }}";
                url = url.replace('ID_PROVINSI', provID);

                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: "json",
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

                let url = "{{ route('admin.wilayah.kecamatan', 'ID_KABUPATEN') }}";
                url = url.replace('ID_KABUPATEN', kabID);

                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: "json",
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

                let url = "{{ route('admin.wilayah.desa', 'ID_KECAMATAN') }}";
                url = url.replace('ID_KECAMATAN', kecID);

                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: "json",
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
    });
</script>
@endpush