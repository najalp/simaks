{{-- resources/views/admin/wasit/_create_scripts.blade.php --}}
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
    .bg-secondary-gradient { background: linear-gradient(-45deg, #6c757d, #889097); }
    .bg-primary-gradient { background: linear-gradient(-45deg, #1572e8, #48abf7); }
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

    $(document).ready(function() {
        $('#caborSelect').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Cabor --' });
        $('#province_id').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Provinsi --' });
        $('#regency_id').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Kab/Kota --' });
        $('#district_id').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Kecamatan --' });
        $('#village_id').select2({ theme: "bootstrap-5", width: '100%', placeholder: '-- Pilih Desa --' });

        $.get("{{ route('admin.wilayah.provinsi') }}", function(data) {
            $.each(data, function(key, value) {
                $('#province_id').append('<option value="'+ value.kode +'">'+ value.nama +'</option>');
            });
        });

        $('#province_id').change(function() {
            let provID = $(this).val();
            if(provID) {
                $('#regency_id').empty().append('<option value="">Memuat...</option>').prop('disabled', true);
                $('#district_id').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', true);
                $('#village_id').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', true);

                let url = "{{ route('admin.wilayah.kabupaten', ':id') }}";
                url = url.replace(':id', provID);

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

                let url = "{{ route('admin.wilayah.kecamatan', ':id') }}";
                url = url.replace(':id', kabID);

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

                let url = "{{ route('admin.wilayah.desa', ':id') }}";
                url = url.replace(':id', kecID);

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