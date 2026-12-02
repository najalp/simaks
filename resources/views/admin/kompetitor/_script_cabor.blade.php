{{-- resources/views/admin/kompetitor/_script_cabor.blade.php --}}
<script>
    var dataCabor = @json($cabors);

    function filterNomor(selectedNomorId = null) {
        const caborId = document.getElementById('caborSelect').value;
        const nomorSelect = document.getElementById('nomorSelect');
        const spesialisSelect = document.getElementById('spesialisSelect');

        nomorSelect.innerHTML = '<option value="">-- Pilih Nomor --</option>';
        if(!selectedNomorId) {
             spesialisSelect.innerHTML = '<option value="">-- Pilih Spesialisasi --</option>';
        }

        if (caborId) {
            const selectedData = dataCabor.find(item => item.id == caborId);
            if (selectedData && selectedData.nomors.length > 0) {
                selectedData.nomors.forEach(nomor => {
                    let option = document.createElement('option');
                    option.value = nomor.id;
                    option.text = nomor.no_cabor;
                    if (selectedNomorId && nomor.id == selectedNomorId) { option.selected = true; }
                    nomorSelect.appendChild(option);
                });
                if(selectedNomorId) {
                    const oldSpesialisId = "{{ isset($kompetitor) ? old('cabor_spesialis_id', $kompetitor->cabor_spesialis_id) : '' }}";
                    filterSpesialis(oldSpesialisId);
                }
            } else {
                let option = document.createElement('option');
                option.text = "Tidak ada nomor tanding";
                nomorSelect.appendChild(option);
            }
        }
    }

    function filterSpesialis(selectedSpesialisId = null) {
        const caborId = document.getElementById('caborSelect').value;
        const nomorId = document.getElementById('nomorSelect').value;
        const spesialisSelect = document.getElementById('spesialisSelect');

        spesialisSelect.innerHTML = '<option value="">-- Pilih Spesialisasi --</option>';
        
        if (caborId && nomorId) {
            const selectedCabor = dataCabor.find(item => item.id == caborId);
            const selectedNomor = selectedCabor.nomors.find(item => item.id == nomorId);

            if (selectedNomor && selectedNomor.spesialis.length > 0) {
                selectedNomor.spesialis.forEach(spes => {
                    let option = document.createElement('option');
                    option.value = spes.id;
                    option.text = spes.spesialis;
                    if (selectedSpesialisId && spes.id == selectedSpesialisId) { option.selected = true; }
                    spesialisSelect.appendChild(option);
                });
            } else {
                let option = document.createElement('option');
                option.text = "Tidak ada spesialisasi";
                spesialisSelect.appendChild(option);
            }
        }
    }

    function previewImage(input, previewId) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) { document.getElementById(previewId).src = e.target.result; }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>