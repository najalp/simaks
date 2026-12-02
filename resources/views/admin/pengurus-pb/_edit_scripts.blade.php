{{-- resources/views/admin/pengurus-pb/_edit_scripts.blade.php --}}
<style>
    .form-control:focus, .form-select:focus {
        border-color: #ffad46; 
        box-shadow: 0 0 0 0.2rem rgba(255, 173, 70, 0.25);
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

        const savedProv = "{{ $pengurusPb->province_id ?? '' }}";
        const savedReg  = "{{ $pengurusPb->regency_id ?? '' }}";
        const savedDist = "{{ $pengurusPb->district_id ?? '' }}";
        const savedVill = "{{ $pengurusPb->village_id ?? '' }}";

        function loadWilayah(url, targetSelector, placeholder, selectedValue = null, nextCallback = null) {
            let $target = $(targetSelector);
            
            $target.empty().append('<option value="">Memuat...</option>').prop('disabled', true);

            $.ajax({
                url: url,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    $target.empty().append('<option value="">'+ placeholder +'</option>');
                    
                    $.each(data, function(key, value) {
                        let isSelected = (value.kode == selectedValue) ? 'selected' : '';
                        $target.append('<option value="'+ value.kode +'" '+ isSelected +'>'+ value.nama +'</option>');
                    });

                    $target.prop('disabled', false);

                    if (nextCallback) nextCallback();
                }
            });
        }

        if(savedProv) {
            let urlKab = "{{ route('admin.wilayah.kabupaten', 'ID_PROV') }}".replace('ID_PROV', savedProv);
            
            loadWilayah(urlKab, '#regency_id', '-- Pilih Kab/Kota --', savedReg, function() {
                if(savedReg) {
                    let urlKec = "{{ route('admin.wilayah.kecamatan', 'ID_KAB') }}".replace('ID_KAB', savedReg);
                    
                    loadWilayah(urlKec, '#district_id', '-- Pilih Kecamatan --', savedDist, function() {
                        if(savedDist) {
                            let urlDesa = "{{ route('admin.wilayah.desa', 'ID_KEC') }}".replace('ID_KEC', savedDist);
                            loadWilayah(urlDesa, '#village_id', '-- Pilih Desa --', savedVill);
                        }
                    });
                }
            });
        }

        
        $('#province_id').change(function() {
            let id = $(this).val();
            $('#regency_id').empty().append('<option value="">-- Pilih Kab/Kota --</option>').prop('disabled', true);
            $('#district_id').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', true);
            $('#village_id').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', true);

            if(id) {
                let url = "{{ route('admin.wilayah.kabupaten', 'ID') }}".replace('ID', id);
                loadWilayah(url, '#regency_id', '-- Pilih Kab/Kota --');
            }
        });

        $('#regency_id').change(function() {
            let id = $(this).val();
            $('#district_id').empty().append('<option value="">-- Pilih Kecamatan --</option>').prop('disabled', true);
            $('#village_id').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', true);

            if(id) {
                let url = "{{ route('admin.wilayah.kecamatan', 'ID') }}".replace('ID', id);
                loadWilayah(url, '#district_id', '-- Pilih Kecamatan --');
            }
        });

        $('#district_id').change(function() {
            let id = $(this).val();
            $('#village_id').empty().append('<option value="">-- Pilih Desa --</option>').prop('disabled', true);

            if(id) {
                let url = "{{ route('admin.wilayah.desa', 'ID') }}".replace('ID', id);
                loadWilayah(url, '#village_id', '-- Pilih Desa --');
            }
        });

    });
</script>
@endpush